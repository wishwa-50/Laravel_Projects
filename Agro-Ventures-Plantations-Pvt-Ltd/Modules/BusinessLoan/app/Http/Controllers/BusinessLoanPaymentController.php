<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\SendSmsTrait;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\CashRegister;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanPaymentRequest;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanOverPayment;
use Modules\BusinessLoan\app\Models\BusinessLoanPaidCapitalInterest;
use Modules\BusinessLoan\app\Models\BusinessLoanPayment;
use Modules\BusinessLoan\app\Models\BusinessLoanPaymentTransactionSummery;
use Modules\BusinessLoan\app\Traits\BusinessLoanPaymnetCalaculation;
use Modules\BusinessLoan\app\Traits\BusinessLoanRepayment;
use Yajra\DataTables\DataTables;

class BusinessLoanPaymentController extends Controller
{
    use BusinessLoanPaymnetCalaculation, BusinessLoanRepayment, SendSmsTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:business_loan-cashier-re_payment-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:business_loan-cashier-re_payment-create', ['only' => ['store']]);
    }
    public function index(Request $request)
    {
        try {
            $currentDate = Carbon::today()->format('Y-m-d');
            if ($request->ajax()) {
                $data = BusinessLoanPayment::with('facility.customer')
                    ->whereNotIn('transaction_category', ['credit_note'])
                    ->when(!auth()->user()->hasRole('super_admin'), function ($query) {
                        $query->whereHas('facility.customer', function ($q) {
                            $q->whereIn('branch_id', [auth()->user()->branch_id]);
                        });
                    })
                    ->when(!empty($request->branch_id) && $request->branch_id !== 'all', function ($query) use ($request) {
                        $query->whereHas('facility.customer', function ($q) use ($request) {
                            $q->where('branch_id', $request->branch_id);
                        });
                    })
                    ->orderBy('business_loan_payments.id', 'desc');

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('status', function ($data) {
                        return $data->status == "confirm" ? '<span class="badge bg-success">Confirm</span>' : '<span class="badge bg-warning">' . $data->status . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('business_loan-cashier-re_payment-view')) {
                            $buttons .= '<button class="btn btn-info btn-sm"><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->addColumn('created_at', function ($data) {
                        return $data->updated_at ?? $data->created_at;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            $active_banks = BankAccount::pluck('bank')->toArray();;
            $banks = Bank::whereIn('id', $active_banks)->get();
            return view('businessloan::RePaymentSheet.index', compact('branchs', 'banks'));
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('businessloan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BusinessLoanPaymentRequest $request)
    {

        DB::beginTransaction();
        try {
            $input = $request->all();
            $facility = BusinessLoanFacilityDetails::where('facility_code', $request->facility_code)->first();
            $input['facility_id'] = $facility->id;
            $input['recipt_no'] = $this->getReceiptNumber();
            $input['created_by'] = auth()->user()->id;
            $input['created_ip'] = $request->ip();
            // $input['transaction_category'] =
            if ($facility->repayment_type == "weekly") {
                $input['transaction_category'] = "weekly_installment";
            } elseif ($facility->repayment_type == "monthly") {
                $input['transaction_category'] = "monthly_installment";
            } elseif ($facility->repayment_type == "by_weekly") {
                $input['transaction_category'] = "by_weekly_installment";
            } elseif ($facility->repayment_type == "daily") {
                $input['transaction_category'] = 'daily_installment';
            }
            $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', '1')->latest('id')->first();
            $input['cash_register_id'] = $cash_register ? $cash_register->id : null;
            $paymnet = BusinessLoanPayment::create($input);
            DB::commit();
            if ($paymnet) {
                $this->business_loan_repayment($paymnet, $facility);
                $this->sendIndividualPaymentNotification($paymnet->paid_amount, $facility->id);
                return response()->json(['message' => 'Re-payment Created Successfully', 'status' => true], 200);
            }
            DB::commit();
            return response()->json(['message' => 'Re-payment Created Successfully', 'status' => true], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }

    public function paymenttransaction($paymentData, $facility, $transaction_summery, $paymnet, $payment_type)
    {
        DB::beginTransaction();
        try {
            $transaction_sumary_data = [];
            $transaction_remaining_balance = 0;
            $over_blance = 0;
            if ($facility) {
                if ($facility->repayment_type == "weekly") {
                    $input['transaction_category'] = "weekly_installment";
                    $transaction_category = "weekly_installment";
                } elseif ($facility->repayment_type == "monthly") {
                    $input['transaction_category'] = "monthly_installment";
                    $transaction_category = "monthly_installment";
                } elseif ($facility->repayment_type == "by_weekly") {
                    $transaction_category = "by_weekly_installment";
                } elseif ($facility->repayment_type == "daily") {
                    $transaction_category = "daily_installment";
                }
            }
            $installment_status = "pending";
            if ($paymentData['transaction_remaining_balance'] == 0) {
                $installment_status = "completed";
            } elseif ($paymentData['transaction_remaining_balance'] > 0) {
                $installment_status = "completed";
                $transaction_remaining_balance = $paymentData['transaction_remaining_balance'];
            }
            if ($paymentData['interest'] || $paymentData['capital'] || $paymentData['compulsory_saving'] || $paymentData['default']) {
                $input = [
                    'facility_code' => $facility->facility_code,
                    'amount' =>  $paymentData['paid_amount'],
                    'compulsory_saving' => $paymentData['compulsory_saving'],
                    'default_amount' => $paymentData['default'],
                    'interest' => $paymentData['interest'],
                    'capital' => $paymentData['capital'],
                    'credit' =>  $paymentData['paid_amount'],
                    'balance' => $transaction_summery->balance - $paymentData['paid_amount'],
                    'date' => now(),
                    'default_balance' =>  $transaction_summery->default_balance - $paymentData['default'],
                    'compulsory_saving_balance' => $transaction_summery->compulsory_saving_balance - $paymentData['compulsory_saving'],
                    'interest_balance' => $transaction_summery->interest_balance - $paymentData['interest'],
                    'capital_balance' => $transaction_summery->capital_balance - $paymentData['capital'],
                    'transaction_category' => $transaction_category,
                    'installment_status' => $installment_status,
                    'facility_id' => $facility->id,
                    'created_by' => auth()->user()->id,
                    'receipt_no' => $paymnet->recipt_no,
                    'payment_type' => $payment_type,
                ];
                $transaction = BusinessLoanPaymentTransactionSummery::create($input);
                $transaction_sumary_data = $transaction;
                if ($transaction) {
                    if ($transaction->compulsory_saving > 0) {
                        BusinessLoanPaidCapitalInterest::create([
                            'facility_id' => $facility->id,
                            'receipt_no' => $paymnet->receipt_no,
                            'savings' => $transaction->compulsory_saving,
                            'status' => "paid",
                            'facility_id' => $facility->id,
                            'receipt_no' => $paymnet->recipt_no,
                        ]);
                    }
                    if ($transaction->default_amount > 0) {
                        BusinessLoanPaidCapitalInterest::create([
                            'facility_id' => $facility->id,
                            'paid_default' => $transaction->default_amount,
                            'status' => "paid",
                            'receipt_no' => $paymnet->recipt_no,
                        ]);
                    }
                    if ($transaction->interest > 0) {
                        BusinessLoanPaidCapitalInterest::create([
                            'facility_id' => $facility->id,
                            'paid_interest' => round($transaction->interest, 2),
                            'status' => "paid",
                            'receipt_no' => $paymnet->recipt_no,
                        ]);
                    }
                    if ($transaction->capital > 0) {
                        BusinessLoanPaidCapitalInterest::create([
                            'facility_id' => $facility->id,
                            'paid_capital' => round($transaction->capital, 2),
                            'status' => "paid",
                            'receipt_no' => $paymnet->recipt_no,
                        ]);
                    }
                }
            }
            if ($paymentData['transaction_remaining_balance'] > 0) {
                $get_latest = BusinessLoanOverPayment::where('facility_id', $facility->id)->latest('id')->first();
                if ($get_latest) {
                    $over_blance = $get_latest->amount;
                }
                $over_paymnet = BusinessLoanOverPayment::create([
                    'facility_id' => $facility->id,
                    'amount' => $paymentData['transaction_remaining_balance'] + $over_blance,
                    'receipt_no' => $paymnet->recipt_no,
                    'date' => now()
                ]);
                BusinessLoanPaidCapitalInterest::create([
                    'facility_id' => $facility->id,
                    'over_payment' => round($paymentData['transaction_remaining_balance'], 2),
                    'status' => "paid",
                    'receipt_no' => $paymnet->recipt_no,
                ]);
            }
            $total_transaction = ($paymentData['compulsory_saving'] + $paymentData['default'] + $paymentData['interest'] + $paymentData['capital']);
            $arrears_amount = ($facility->arrears_amount - $total_transaction);
            if ($arrears_amount < 0) {
                $arrears_amount = 0;
            }
            $facility->update([
                'capital_balance' => $facility->capital_balance - ($transaction_sumary_data ? $transaction_sumary_data->capital : 0),
                'current_balance' => $facility->current_balance - ($paymentData['paid_amount']),
                'interest_balance' => $facility->interest_balance - ($transaction_sumary_data ? $transaction_sumary_data->interest : 0),
                'arrears_amount' => $arrears_amount,
                'default_arrears' => $facility->default_arrears - $paymentData['default'],
                'grace_period_arrears' => $facility->grace_period_arrears -  $total_transaction,
                'over_payment' => $facility->over_payment + $transaction_remaining_balance,
            ]);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
        }
    }
    public function getReceiptNumber()
    {
        $data = BusinessLoanPayment::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 6, '0', STR_PAD_LEFT);
            $receiptNumber = 'MF/BL/' . $newId;
        } else {
            $receiptNumber = 'MF/BL/000001';
        }
        return $receiptNumber;
    }

    public function get_customer_by_facility_code(Request $request)
    {
        try {
            
            $facility_data = BusinessLoanFacilityDetails::with('customer')->where('facility_code', $request->code)
                ->whereIn('facility_status', ['activated'])
                ->whereIn('approved_status', ['hoo-approve', 'pm-approve'])
                ->first();
            if ($facility_data) {
                return response()->json(['data' => $facility_data]);
            }

            $non_active_facility = BusinessLoanFacilityDetails::with('customer')->where('facility_code', $request->code)
                ->whereNotIn('facility_status', ['activated'])->first();
            if ($non_active_facility) {
                return response()->json(['message' => 'This Facility Not A Active One', 'status' => false], 500);
            }

            $non_approve_facility = BusinessLoanFacilityDetails::with('customer')->where('facility_code', $request->code)
                ->whereIn('facility_status', ['activated'])
                ->whereNotIn('approved_status', ['hoo-approve', 'pm-approve'])
                ->first();
            if ($non_approve_facility) {
                return response()->json(['message' => 'This Facility Not A HOO|PM Approved One', 'status' => false], 500);
            }
            return response()->json(['message' => 'Invalid Facility Code', 'status' => false], 500);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('businessloan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('businessloan::edit');
    }

    /**
     * Update the specified resource in storage.
     */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function sendIndividualPaymentNotification($paymnet, $facility_id)
    {
        try {
            $facility = BusinessLoanFacilityDetails::find($facility_id);
            $number = $facility->customer?->mobile_no ?? "";
            if ($number) {
                $message = "Dear " . $facility->customer->title->title . "." . $facility->customer->name_with_initial . ",thank you for your payment of " . number_format($paymnet, 2) . " on " . date('d-m-Y') . ". Loan Balance " . number_format($facility->current_balance, 2) . ". Contact us at ******* if you have any question.";
                $this->sendSms($number, $message);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
