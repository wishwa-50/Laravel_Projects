<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\Leasings\app\Http\Requests\LeasingPaymentRequest;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingOverPayment;
use Modules\Leasings\app\Models\LeasingPaidCapitalInterest;
use Modules\Leasings\app\Models\LeasingPayment;
use Modules\Leasings\app\Models\LeasingPaymentTransactionSummery;
use Modules\Leasings\app\Traits\LeasingInstallmentDueBalance;
use Modules\Leasings\app\Traits\LeasingLoanPaymnetCalaculation;
use Modules\Leasings\app\Traits\LeasingLoanRePaymnet;
use Yajra\DataTables\DataTables;

class LeasingPaymentController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:business_loan-cashier-re_payment-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:business_loan-cashier-re_payment-create', ['only' => ['store']]);
    }
    use LeasingLoanPaymnetCalaculation, LeasingInstallmentDueBalance, FinanceGlTransactionTrait, LeasingLoanRePaymnet;
    public function index(Request $request)
    {
        try {
            $currentDate = Carbon::today()->format('Y-m-d');
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingPayment::with('facility.customer')
                        ->whereNotIn('transaction_category', ['credit_note']);
                } else {
                    $data = LeasingPayment::with('facility.customer')
                        ->whereNotIn('transaction_category', ['credit_note'])
                        ->whereHas('facility.customer', function ($data) {
                            $data->whereIn('branch_id', [auth()->user()->branch_id]);
                        });
                }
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
            $banks = Bank::all();
            return view('leasings::RePaymentSheet.index', compact('banks'));
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leasings::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LeasingPaymentRequest $request)
    {

        DB::beginTransaction();
        try {
            $input = $request->all();
            $facility = LeasingFacilityDetail::where('facility_code', $request->facility_code)->first();
            $input['facility_id'] = $facility->id;
            $input['receipt_no'] = $this->getReceiptNumber();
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
            $paymnet = LeasingPayment::create($input);
            DB::commit();
            if ($paymnet) {
              $data=  $this->leasing_loan_Repaymnet($paymnet, $facility);
                return response()->json(['message' => 'Re-payment Created Successfully', 'status' => true], 200);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }

    public function paymenttransaction($paymentData, $facility, $transaction_summery, $paymnet, $payment_type, $cheque_no)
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
                    'receipt_no' => $paymnet->receipt_no,
                    'payment_type' => $payment_type,
                ];
                $transaction = LeasingPaymentTransactionSummery::create($input);
                $transaction_sumary_data = $transaction;
                if ($transaction) {
                    if ($transaction->compulsory_saving > 0) {
                        LeasingPaidCapitalInterest::create([
                            'facility_id' => $facility->id,
                            'receipt_no' => $paymnet->receipt_no,
                            'savings' => $transaction->compulsory_saving,
                            'status' => "paid",
                            'facility_id' => $facility->id,
                            'receipt_no' => $paymnet->receipt_no,
                        ]);
                    }
                    if ($transaction->default_amount > 0) {
                        LeasingPaidCapitalInterest::create([
                            'facility_id' => $facility->id,
                            'paid_default' => $transaction->default_amount,
                            'status' => "paid",
                            'receipt_no' => $paymnet->receipt_no,
                        ]);
                    }
                    if ($transaction->interest > 0) {
                        LeasingPaidCapitalInterest::create([
                            'facility_id' => $facility->id,
                            'paid_interest' => round($transaction->interest, 2),
                            'status' => "paid",
                            'receipt_no' => $paymnet->receipt_no,
                        ]);
                    }
                    if ($transaction->capital > 0) {
                        LeasingPaidCapitalInterest::create([
                            'facility_id' => $facility->id,
                            'paid_capital' => round($transaction->capital, 2),
                            'status' => "paid",
                            'receipt_no' => $paymnet->receipt_no,
                        ]);
                    }
                }
            }
            if ($paymentData['transaction_remaining_balance'] > 0) {
                $get_latest = LeasingOverPayment::where('facility_id', $facility->id)->latest('id')->first();
                if ($get_latest) {
                    $over_blance = $get_latest->amount;
                }
                $over_paymnet = LeasingOverPayment::create([
                    'facility_id' => $facility->id,
                    'amount' => $paymentData['transaction_remaining_balance'] + $over_blance,
                    'receipt_no' => $paymnet->receipt_no,
                    'date' => now()
                ]);
                LeasingPaidCapitalInterest::create([
                    'facility_id' => $facility->id,
                    'over_payment' => round($paymentData['transaction_remaining_balance'], 2),
                    'status' => "paid",
                    'receipt_no' => $paymnet->receipt_no,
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

            $gl_transaction = $this->gl_transaction($facility, $paymentData, $cheque_no);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
        }
    }
    public function getReceiptNumber()
    {
        $data = LeasingPayment::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 6, '0', STR_PAD_LEFT);
            $receiptNumber = 'MF/HP/' . $newId;
        } else {
            $receiptNumber = 'MF/HP/000001';
        }
        return $receiptNumber;
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('leasings::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('leasings::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function get_customer_by_facility_code(Request $request)
    {
        try {
            $facility_data = LeasingFacilityDetail::with('customer', 'insurance_payment')->where('facility_code', $request->code)
                ->whereIn('facility_status', ['activated'])
                ->whereIn('approved_status', ['hoo-approve', 'pm-approve'])
                ->first();

            $today = Carbon::today();

            $latestInsurancePayment = $facility_data->insurance_payment()->latest('expiry_date')->first();
            $insuranceCheck = $latestInsurancePayment && $latestInsurancePayment->expiry_date
                ? Carbon::parse($latestInsurancePayment->expiry_date)->eq($today)
                : (
                    isset($facility_data->customer->vehicle_detail->expiry_date) ? Carbon::parse($facility_data->customer->vehicle_detail->expiry_date)->eq($today) ? true : false : false
                );

            if ($insuranceCheck) {
                return response()->json(['message' => 'This Facility Insurance Has Expired. Please Pay the Insurance First', 'status' => false], 500);
            }

            if ($facility_data) {
                return response()->json(['data' => $facility_data]);
            }

            $non_active_facility = LeasingFacilityDetail::with('customer')->where('facility_code', $request->code)
                ->whereNotIn('facility_status', ['activated'])->first();
            if ($non_active_facility) {
                return response()->json(['message' => 'This Facility Not A Active One', 'status' => false], 500);
            }

            $non_approve_facility = LeasingFacilityDetail::with('customer')->where('facility_code', $request->code)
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
}
