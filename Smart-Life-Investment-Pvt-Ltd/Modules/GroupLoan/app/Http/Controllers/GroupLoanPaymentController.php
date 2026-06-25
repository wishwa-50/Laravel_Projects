<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\SendSmsTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\CashRegister;
use Modules\Customer\app\Models\Customer;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\GroupLoan\app\Http\Requests\GroupLoanBulkPaymentRequest;
use Modules\GroupLoan\app\Http\Requests\GroupLoanPaymentRequest;
use Modules\GroupLoan\app\Models\GroupLoanCenter;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanOverPayment;
use Modules\GroupLoan\app\Models\GroupLoanPayment;
use Modules\GroupLoan\app\Models\PaidCapitalInterest;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;
use Modules\GroupLoan\app\Traits\AmortizationScheduleTrait;
use Modules\GroupLoan\app\Traits\CalulateDebitRundOverPayment;
use Modules\GroupLoan\app\Traits\DefaultCalculationTrait;
use Modules\GroupLoan\app\Traits\GroupLoanRepaymnetTrait;
use Modules\GroupLoan\app\Traits\PaymnetCalaculation;
use Yajra\DataTables\DataTables;

class GroupLoanPaymentController extends Controller
{
    use AmortizationScheduleTrait, DefaultCalculationTrait, PaymnetCalaculation, FinanceGlTransactionTrait, GroupLoanRepaymnetTrait, SendSmsTrait;

    public function __construct()
    {
        $this->middleware('auth');
        //        $this->middleware('permission:admin-loan-approval_limitation-create', ['only' => ['create', 'store', 'getReceiptNumber','paymnetCalaculation','paymenttransaction']]);
        $this->middleware('permission:cashier-micro_loan-re_payment-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:cashier-micro_loan-re_payment-create', ['only' => ['create', 'store', 'getReceiptNumber', 'paymnetCalaculation', 'paymenttransaction']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $currentDate = Carbon::today()->format('Y-m-d');
            if ($request->ajax()) {
                if (Auth::user()->hasRole('super_admin')) {
                    $data = GroupLoanPayment::with('facility.customer')
                        ->whereNotIn('transaction_category', ['credit_note'])
                        ->latest('id');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = GroupLoanPayment::with('facility.customer')
                        ->whereNotIn('transaction_category', ['credit_note'])
                        ->whereHas('facility.customer', function ($subQuery) use ($branch_customer_ids) {
                            $subQuery->whereIn('id', $branch_customer_ids);
                        })
                        ->latest('id');
                }
                $data->when(!empty($request->branch_id) && $request->branch_id !== 'all', function ($query) use ($request) {
                    $query->whereHas('facility.customer', function ($subQuery) use ($request) {
                        $subQuery->where('branch_id', $request->branch_id);
                    });
                });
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
                        if (auth()->user()->can('cashier-micro_loan-re_payment-view')) {
                            $buttons .= '<button class="btn btn-info btn-sm">Show</button>';
                        }
                        //                        if (auth()->user()->can('edit-user')) {
                        // $buttons .= ' <button class="btn btn-warning btn-sm">Edit</button>';
                        //                        }
                        //                        if (auth()->user()->can('delete-user')) {
                        // $buttons .= ' <button class="btn btn-danger  btn-sm">Delete</button>';
                        //                        }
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
            return view('grouploan::RePaymentSheet.index', compact('branchs', 'banks'));
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupLoanPaymentRequest $request)
    {
        try {
            DB::beginTransaction();
            $input = $request->all();
            $facility = GroupLoanFacilityDetail::where('facility_code', $request->facility_code)->first();
            $input['facility_id'] = $facility->id;
            $input['recipt_no'] = $this->getReceiptNumber();
            $input['created_by'] = auth()->user()->id;
            $input['created_ip'] = $request->ip();
            if ($request->payment_type == 'transfer') {
                $input['cheque_date'] = null;
                $input['cheque_no'] = null;
            }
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
            $paymnet = GroupLoanPayment::create($input);
            if ($paymnet) {
                $group_loan_repayment = $this->group_loan_repayment($paymnet, $facility);
                if ($group_loan_repayment['success']) {
                    $this->sendIndividualPaymentNotification($paymnet->paid_amount, $facility->id);
                    DB::commit();
                    return response()->json(['message' => 'Re-payment Created Successfully', 'status' => true], 200);
                } else {
                    DB::rollBack();
                    return response()->json(['message' => $group_loan_repayment['message'], 'status' => false], 500);
                }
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
                $transaction = PaymentTransactionSummery::create($input);
                $transaction_sumary_data = $transaction;
                if ($transaction) {
                    if ($transaction->compulsory_saving > 0) {
                        PaidCapitalInterest::create([
                            'facility_id' => $facility->id,
                            'receipt_no' => $paymnet->receipt_no,
                            'savings' => $transaction->compulsory_saving,
                            'status' => "paid",
                            'facility_id' => $facility->id,
                            'receipt_no' => $paymnet->recipt_no,
                        ]);
                    }
                    if ($transaction->default_amount > 0) {
                        PaidCapitalInterest::create([
                            'facility_id' => $facility->id,
                            'paid_default' => $transaction->default_amount,
                            'status' => "paid",
                            'receipt_no' => $paymnet->recipt_no,
                        ]);
                    }
                    if ($transaction->interest > 0) {
                        PaidCapitalInterest::create([
                            'facility_id' => $facility->id,
                            'paid_interest' => round($transaction->interest, 2),
                            'status' => "paid",
                            'receipt_no' => $paymnet->recipt_no,
                        ]);
                    }
                    if ($transaction->capital > 0) {
                        PaidCapitalInterest::create([
                            'facility_id' => $facility->id,
                            'paid_capital' => round($transaction->capital, 2),
                            'status' => "paid",
                            'receipt_no' => $paymnet->recipt_no,
                        ]);
                    }
                }
            }
            if ($paymentData['transaction_remaining_balance'] > 0) {
                $get_latest = GroupLoanOverPayment::where('facility_id', $facility->id)->latest('id')->first();
                if ($get_latest) {
                    $over_blance = $get_latest->amount;
                }
                $over_paymnet = GroupLoanOverPayment::create([
                    'facility_id' => $facility->id,
                    'amount' => $paymentData['transaction_remaining_balance'] + $over_blance,
                    'receipt_no' => $paymnet->recipt_no,
                    'date' => now()
                ]);
                PaidCapitalInterest::create([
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
        $data = GroupLoanPayment::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 6, '0', STR_PAD_LEFT);
            $receiptNumber = 'MF/' . $newId;
        } else {
            $receiptNumber = 'MF/000001';
        }
        return $receiptNumber;
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grouploan::create');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('grouploan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('grouploan::edit');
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
            $non_active_facility = GroupLoanFacilityDetail::with('customer')->where('facility_code', $request->code)
                ->whereNotIn('facility_status', ['activated', 'matured'])
                ->first();
            // dd( $non_active_facility);
            if ($non_active_facility) {
                return response()->json(['message' => 'This Facility Not A Active One', 'status' => false], 500);
            }

            $non_approve_facility = GroupLoanFacilityDetail::with('customer')->where('facility_code', $request->code)
                ->whereIn('facility_status', ['activated', 'matured'])
                ->whereNotIn('approved_status', ['hoo-approve', 'pm-approve'])
                ->first();
            $facility_data = GroupLoanFacilityDetail::with('customer')->where('facility_code', $request->code)
                ->whereIn('facility_status', ['activated', 'matured'])
                ->whereIn('approved_status', ['hoo-approve', 'pm-approve'])
                ->first();
            if ($facility_data) {
                return response()->json(['data' => $facility_data]);
            }
            if ($non_approve_facility) {
                return response()->json(['message' => 'This Facility Not A HOO|PM Approved One', 'status' => false], 500);
            }
            return response()->json(['message' => 'Invalid Facility Code', 'status' => false], 500);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function bulkIndex(Request $request)
    {
        try {
            if ($request->ajax()) {
                $bank_aacounts = BankAccount::all();
                if ($request->branch_id) {
                    $query = GroupLoanFacilityDetail::with('customer.family_details.center', 'created_by', 'approvals')
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->whereIn('facility_status', ['activated', 'matured'])
                        ->where('arrears_amount', '>=', '0')
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when($request->filled('center_id'), function ($query) use ($request) {
                            $query->whereHas('customer.family_details', function ($query) use ($request) {
                                $query->where('center_id', $request->center_id)
                                    ->where('status', 'active');
                            });
                        })
                        ->when($request->filled('due_date'), function ($query) use ($request) {
                            $query->whereDate('due_date', $request->due_date);
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    // ->addColumn('facility_status', function ($query) {
                    //     return $query->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning">Matured</span>';
                    // })
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('check_box', function ($data) {
                        $checkBox = '';
                        $checkBox .= '<div class="form-check">';
                        $checkBox .= '<input class="form-check-input fs-15 checkAll" name="selected_payments[]" id="check_box_' . $data->id . '"';
                        $checkBox .= ' type="checkbox" value="' . $data->id . '" >';
                        $checkBox .= '</div>';
                        return $checkBox;
                    })
                    ->addColumn('confirm_cashier_amount', function ($data) {
                        return ' <div class="form-group  col-md-12" style="width: 200px;">
                                    <input type="hidden" name="selectedData[]" id="selectedData" >
                                    <input type="hidden" name="payment_amount[]" id="payment_amount_' . $data->id . '" data-id="' . $data->id . '" >
                                    <input type="hidden" name="select_payment_amount[]" id="select_payment_amount_' . $data->id . '" placeholder="Cashier Amount" data-id="' . $data->id . '" value="' . $data->id . '">
                                    <input type="text" class="form-control confirm_cashier_amount" name="confirm_cashier_amount[]" id="confirm_cashier_amount_' . $data->id . '" placeholder="Cashier Amount" data-id="' . $data->id . '">
                                </div>';
                    })
                    ->addColumn('payment_type', function ($data) {
                        return '<div class="form-group col-md-12" style="width: 200px;">
                                    <select class="form-control js-select2 payment_type" name="payment_type[]"  id="payment_type_' . $data->id . '" data-id="' . $data->id . '">
                                       <option value="">Search Or Choose</option>
                                        <option value="cash">Cash</option>
                                        <option value="cheque">Cheque</option>
                                        <option value="transfer">Fund Transfers</option>
                                    </select>
                                </div>';
                    })
                    ->addColumn('accounts', function ($data) use ($bank_aacounts) {
                        $options = '<option value="">Search Or Choose</option>';
                        foreach ($bank_aacounts as $account) {
                            $options .= '<option value="' . $account->id . '">' . $account->account_name . '/' . $account->account_no . '</option>';
                        }
                        return '<div class="form-group col-md-12" style="width: 200px;">
                                    <select class="form-control js-select2 account_id" name="accounts[]" id="account_' . $data->id . '" data-id="' . $data->id . '">
                                        ' . $options . '
                                    </select>
                                </div>';
                    })
                    ->addColumn('cheque_no', function ($data) {
                        return ' <div class="form-group  col-md-12" style="width: 200px;">
                                    <input type="text" class="form-control cheque_no" name="cheque_no[]" id="cheque_no_' . $data->id . '" placeholder="Cheque No" data-id="' . $data->id . '">
                                </div>';
                    })

                    ->rawColumns(['payment_type', 'accounts', 'check_box', 'cheque_no', 'confirm_cashier_amount'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('grouploan::RePaymentSheet.bulk_payment', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function bulk_payment_store(GroupLoanBulkPaymentRequest $request)
    {
        DB::beginTransaction();
        try {
            $selectedDataJson = $request->input('selectedData')[0];
            $selectedData = json_decode($selectedDataJson, true);
            $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', '1')->latest('id')->first();
            $input['cash_register_id'] = $cash_register ? $cash_register->id : null;
            foreach ($selectedData as $value) {
                $facility = GroupLoanFacilityDetail::find($value['id']);
                $input['paid_amount'] = $value['confirm_cashier_amount'];
                $input['payment_type'] = $value['payment_type'];
                $input['cheque_no'] = $value['cheque_no'] ?: null;
                $bank_account = BankAccount::find($value['account']);
                $input['bank_id'] = $bank_account ? $bank_account->bank : null;
                $input['account_id'] = $bank_account ? $bank_account->id : null;
                if ($value['payment_type'] == "cash") {
                    $input['cheque_no'] = null;
                    $input['bank_id'] = null;
                    $input['account_id'] = null;
                }
                if ($value['payment_type'] == "transfer") {
                    $input['cheque_no'] = null;
                }
                $input['cheque_date'] = now();
                if ($value['confirm_cashier_amount'] > 0) {
                    $transaction_summery = PaymentTransactionSummery::where('facility_code', $facility->facility_code)
                        ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment','by_weekly_installment'])
                        ->where('status', 'confirm')
                        ->latest('id')->first();
                    if ($transaction_summery) {
                        $input['facility_id'] = $facility->id;
                        $input['recipt_no'] = $this->getReceiptNumber();
                        $input['created_by'] = auth()->user()->id;
                        $input['created_ip'] = $request->ip();
                        if ($facility->repayment_type == "weekly") {
                            $input['transaction_category'] = "weekly_installment";
                        } elseif ($facility->repayment_type == "monthly") {
                            $input['transaction_category'] = "monthly_installment";
                        } elseif ($facility->repayment_type == "by_weekly") {
                            $input['transaction_category'] = "by_weekly_installment";
                        } elseif ($facility->repayment_type == "daily") {
                            $input['transaction_category'] = 'daily_installment';
                        }
                        $paymnet = GroupLoanPayment::create($input);
                        $this->sendBulkPaymentNotification($paymnet->paid_amount, $facility->id);
                        if ($paymnet) {
                            $rePayment = $this->group_loan_repayment($paymnet, $facility);
                            if (array_key_exists('success', $rePayment) && !$rePayment['success']) {
                                DB::rollBack();
                                return response()->json(['message' => $rePayment['message'], 'status' => false], 500);
                            }
                        }
                        DB::commit();
                    }
                }
            }
            return response()->json(['message' => 'Re-payment Created Successfully', 'status' => true], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }
    public function getBranchWiseCenter($branch_id)
    {
        try {
            return GroupLoanCenter::where('branch_id', $branch_id)->get();
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_bank_accounts_by_banks(Request $request)
    {
        try {
            $active_banks = BankAccount::pluck('bank')->toArray();;
            return Bank::whereIn('id', $active_banks)->get();
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function sendIndividualPaymentNotification($paymnet, $facility_id)
    {
        try {
            $facility = GroupLoanFacilityDetail::find($facility_id);
            $number = $facility->customer?->mobile_no ?? "";
            if ($number) {
                $message = "Dear " . $facility->customer->title->title . "." . $facility->customer->name_with_initial . ",thank you for your payment of " . number_format($paymnet, 2) . " on " . date('d-m-Y') . ". Loan Balance " . number_format($facility->current_balance, 2) . ". Contact us at ******* if you have any question.";
                $this->sendSms($number, $message);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function sendBulkPaymentNotification($paymnet, $facility_id)
    {
        try {

            $facility = GroupLoanFacilityDetail::find($facility_id);
            $number = $facility->customer?->mobile_no ?? "";
            if ($number) {
                $message = "Dear " . $facility->customer->title->title . "." . $facility->customer->name_with_initial . ",thank you for your payment of " . number_format($paymnet, 2) . " on " . date('d-m-Y') . ". Loan Balance " . number_format($facility->current_balance, 2) . ". Contact us at ******* if you have any question.";
                $this->sendSmsJob($number, $message);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
