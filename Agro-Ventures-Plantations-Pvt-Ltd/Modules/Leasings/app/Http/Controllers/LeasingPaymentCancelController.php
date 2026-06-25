<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Customer\app\Models\Customer;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\Leasings\app\Http\Requests\LeasingPaidCapitalInterestRequest;
use Modules\Leasings\app\Http\Requests\LeasingPaymentCancelApprovalRequest;
use Modules\Leasings\app\Http\Requests\LeasingPaymentCancelRejectRequest;
use Modules\Leasings\app\Http\Requests\LeasingPaymentCancelRequest;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingOverPayment;
use Modules\Leasings\app\Models\LeasingPaidCapitalInterest;
use Modules\Leasings\app\Models\LeasingPayment;
use Modules\Leasings\app\Models\LeasingPaymentCancel;
use Modules\Leasings\app\Models\LeasingPaymentTransactionSummery;
use Yajra\DataTables\Facades\DataTables;

class LeasingPaymentCancelController extends Controller
{
    use FinanceGlTransactionTrait;
    
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:leasing-cashier-payment_cancel-view|leasing-cashier-payment_cancel-create', ['only' => ['index', 'show']]);
        $this->middleware('permission:leasing-cashier-payment_cancel-create', ['only' => ['create', 'store']]);

        $this->middleware('permission:leasing-approval-payment_cancel_approval-view', ['only' => ['loan_payment_cancel_approval']]);
        $this->middleware('permission:leasing-approval-payment_cancel_approval-cancel', ['only' => ['loan_payment_cancel_approved']]);
        //        $this->middleware('permission:micro_loan-approval-loan_cancellation-reject', ['only' => ['rejectCancel']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingPayment::with('facility.customer')
                        ->whereNotIn('status', ['pending-cancel', 'canceled'])
                        ->latest('id');
                    // ->take(1);
                } else {
                    $data = LeasingPayment::with('facility.customer')
                        ->whereHas('facility.customer', function ($data) {
                            $data->whereIn('branch_id', [auth()->user()->branch_id]);
                        })
                        ->whereNotIn('status', ['pending-cancel', 'canceled'])
                        ->latest('id');
                    // ->take(1);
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
                        if (auth()->user()->can('leasing-cashier-payment_cancel-create')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentCancelModal" class="btn btn-danger btn-sm btn-cancel my-1" data-id=\'' . json_encode($data->id) . '\'>Cancel</button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            return view('leasings::PaymentCancels.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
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
    public function store(LeasingPaymentCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $paymentData = LeasingPayment::find($request->receipt_no_id);
            $input = $request->all();
            $input['request_ip'] = $request->ip();
            $input['facility_id'] = $paymentData->facility_id;
            $input['receipt_amount'] = $paymentData->paid_amount;
            $input['status'] = 'pending';
            $input['request_user_id'] = auth()->user()->id;
            $data = LeasingPaymentCancel::create($input);
            $paymentData->status = 'pending-cancel';
            $paymentData->update();
            DB::commit();
            if ($data) {
                return response()->json(['message' => 'Payment Cancel Requested', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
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


    public function loan_payment_cancel_approval(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingPaymentCancel::with('facility.customer', 'payment', 'request_user')
                        ->whereIn('status', ['pending']);
                } else {
                    $data = LeasingPaymentCancel::with('facility.customer', 'payment', 'request_user')
                        ->whereHas('facility.customer', function ($data) {
                            $data->whereIn('branch_id', [auth()->user()->branch_id]);
                        })->whereIn('status', ['pending']);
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
                        if (auth()->user()->can('leasing-approval-leasing_payment_cancel_approval-cancel')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentCancelModal" class="btn btn-danger btn-sm btn-cancel my-1" data-id=\'' . json_encode($data->id) . '\'>Cancel</button> ';
                        }
                        if (auth()->user()->can('leasing-approval-leasing_payment_cancel_approval-reject')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentRejectModal" class="btn btn-info btn-sm btn-reject my-1" data-id=\'' . json_encode($data->id) . '\'>Reject</button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $banks = Bank::all();
            return view('leasings::PaymentCancelsApproval.index', compact('banks'));
        } catch (\Throwable $th) {
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }

    public function loan_payment_cancel_approved(LeasingPaymentCancelApprovalRequest $request)
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo()+1;
            $input = $request->all();
            $input['approved_ip'] = $request->ip();
            $input['status'] = 'approved';
            $input['approved_user_id'] = auth()->user()->id;
            $input['approved_user_remark'] = $request->request_user_remark;
            $data = LeasingPaymentCancel::find($request->payment_cancel_id);
            $data->update($input);
            $paymentData = LeasingPayment::find($data->receipt_no_id);
            $paymentData->status = 'canceled';
            $paymentData->update();
            $get_canceled_transaction = LeasingPaymentTransactionSummery::where('receipt_no', $paymentData->recipt_no)->first();
            $get_canceled_transaction->status = 'reject';
            $get_canceled_transaction->update();
            $latest_taransaction = LeasingPaymentTransactionSummery::whereIn('transaction_category', ['weekly_installment', 'monthly_installment', 'by_weekly_installment', 'daily_installment', 'payment_cancel'])
                ->whereIn('status', ['confirm', 'reject'])
                ->latest('id')->first();
            $dataSet = [
                'facility_code' => $get_canceled_transaction->facility_code,
                'facility_id' => $paymentData->facility_id,
                'amount' => $paymentData->paid_amount,
                'compulsory_saving' => $get_canceled_transaction->compulsory_saving,
                'default_amount' => $get_canceled_transaction->default_amount,
                'interest' => $get_canceled_transaction->interest,
                'capital' => $get_canceled_transaction->capital,
                'debit' => $get_canceled_transaction->amount,
                'receipt_no' => $get_canceled_transaction->receipt_no,
                'payment_type' => 'debit',
                'transaction_category' => 'receipt_canceled',
                'balance' => $latest_taransaction->balance + $paymentData->paid_amount,
                'installment_status' => 'pending',
                'compulsory_saving_balance' => $latest_taransaction->compulsory_saving_balance + $get_canceled_transaction->compulsory_saving,
                'default_balance' => $latest_taransaction->default_balance + $get_canceled_transaction->default_amount,
                'interest_balance' => $latest_taransaction->interest_balance + $get_canceled_transaction->interest,
                'capital_balance' => $latest_taransaction->capital_balance + $get_canceled_transaction->capital,
                'remark' => $request->approved_user_remark,
                'created_by' => auth()->user()->id,
                'date' => now(),
                'created_ip' => $request->ip(),
            ];
            $trnsaction_data =  LeasingPaymentTransactionSummery::create($dataSet);
            $total_debit = LeasingPaymentTransactionSummery::where('facility_id', $paymentData->facility_id)->sum('debit');
            $total_credit = LeasingPaymentTransactionSummery::where('facility_id', $paymentData->facility_id)->sum('credit');
            $total_balance = $total_debit - $total_credit;
            $arrears_amount = 0;
            $over_payment_amount = 0;
            if ($total_balance > 0) {
                $total_balance = $total_balance;
                $arrears_amount = abs($total_balance);
            } else {
                $total_balance = $total_debit - $total_credit;
                $over_payment_amount = abs($total_balance);
            }
            $updateFacility = LeasingFacilityDetail::find($data->facility_id);
            $updateFacility->current_balance = $updateFacility->current_balance + $paymentData->paid_amount;
            $updateFacility->capital_balance = $updateFacility->capital_balance +  $get_canceled_transaction->capital;
            $updateFacility->interest_balance = $updateFacility->interest_balance + $get_canceled_transaction->interest;
            $updateFacility->over_payment = $over_payment_amount;
            $updateFacility->arrears_amount = $arrears_amount;
            $updateFacility->update();
            $over_payment = LeasingOverPayment::where('facility_id', $data->facility_id)->latest('id')->first();
            $over_payment->decrement('amount', $over_payment_amount);
            $paid_capital = LeasingPaidCapitalInterest::where('receipt_no', $paymentData->recipt_no)
                ->update(['status' => 'cancelled']);

            /* ** multi gl transaction ** */
            $facility = $updateFacility;
            // $credit_entry = ['Installment Payment to Cashier (Curr Asset)'];
            $credit_entry = [];
            // $cr_gl_id = [CashierHasUser::getActiveCashier()->gl_id];
            $cr_gl_id = [$paymentData->cashRegister?->cashier->gl_id] ?? [1];
            $cramount = [$get_canceled_transaction->amount];

            $debit_entry = [];
            $dramount = [];
            if ($get_canceled_transaction->default_amount > 0) {
                $debit_entry[] = 'Penalty income (Other income)';
                $dramount[] = $get_canceled_transaction->default_amount;
            }

            if ($get_canceled_transaction->compulsory_saving > 0) {
                $debit_entry[] = 'Compulsory Saving (Other income)';
                $dramount[] = $get_canceled_transaction->compulsory_saving;
            }

            if ($get_canceled_transaction->interest > 0) {
                $debit_entry[] = 'Due Interest income Receivable (Curr Asset)';
                $dramount[] = $get_canceled_transaction->interest;
            }

            if ($get_canceled_transaction->capital > 0) {
                $debit_entry[] = 'Due Capital (Curr Asset)';
                $dramount[] = $get_canceled_transaction->capital;
            }

            if ($over_payment_amount > 0) {
                $debit_entry[] = 'Excessly paid than cumulative due rental';
                $dramount[] = min($over_payment_amount, $get_canceled_transaction->amount);
            }

            $model = 'Modules\Leasings\app\Models\LeasingProductGlMapping';
            $description = 'Re-Payment Cancel for receipt no ' . $get_canceled_transaction->receipt_no;
            $category = 'LPC';
            $ref_no = $ref_no;
            $cr_branch = Auth::user()->branch_id;
            $dr_branch = $facility->customer->branch_id;
            $cheque_no = $paymentData->cheque_no;
            $date = now();
            $created_by = Auth::user()->id;

            $gl_transaction = $this->loanMultiGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $dramount, $cramount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, null, $cr_gl_id);

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            /* Inter Bank Transaction */
            $from_branch = Auth::user()->branch_id;
            $to_branch = $facility->customer->branch_id;
            $description = $description . ' (IBT)';
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'DR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category . 'IT', $cramount[0], 1);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }
            /* ********************** */
            DB::commit();
            if ($trnsaction_data) {
                return response()->json(['message' => 'Payment cancel approved success', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }

    public function hp_payment_cancel_reject(LeasingPaymentCancelRejectRequest $request)
    {
        DB::beginTransaction();
        try {
            $payment_data = LeasingPaymentCancel::find($request->payment_cancel_reject_id);
            $payment_data->update([
                'reject_user_id' => auth()->user()->id,
                // 'reject_ip' => $request->ip(),
                'reject_user_remark' => $request->reject_user_remark,
                'status' => 'reject'
            ]);
            $paymentData = LeasingPayment::find($payment_data->receipt_no_id);
            $paymentData->status = "confirm";
            $paymentData->save();
            DB::commit();
            if ($paymentData) {
                return response()->json(['message' => 'Payment Cancel Request Rejected', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }
}
