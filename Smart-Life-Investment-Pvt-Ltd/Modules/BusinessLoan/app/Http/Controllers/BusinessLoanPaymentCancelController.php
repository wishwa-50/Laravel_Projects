<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use GuzzleHttp\Psr7\Request as Psr7Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Admin\app\Models\CashRegister;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanPaymentCancelApprovalRequest;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanPaymentCancelRequest;
use Modules\BusinessLoan\app\Http\Requests\BussinessLoanPaymentCancelRequest;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanOverPayment;
use Modules\BusinessLoan\app\Models\BusinessLoanPaidCapitalInterest;
use Modules\BusinessLoan\app\Models\BusinessLoanPayment;
use Modules\BusinessLoan\app\Models\BusinessLoanPaymentCancel;
use Modules\BusinessLoan\app\Models\BusinessLoanPaymentTransactionSummery;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\GroupLoan\app\Http\Requests\GroupLoanPaymtCancelApprovalRequest;
use Modules\GroupLoan\app\Models\GroupLoanPaymtCancel;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;
use Yajra\DataTables\DataTables;

class BusinessLoanPaymentCancelController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = BusinessLoanPayment::with('facility.customer')
                        ->whereNotIn('status', ['pending-cancel', 'canceled'])
                        ->latest('id');
                    // ->take(1);
                } else {
                    $data = BusinessLoanPayment::with('facility.customer')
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
                        if (auth()->user()->can('cashier-micro_loan-payment_cancel-create')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentCancelModal" class="btn btn-danger btn-sm btn-cancel my-1" data-id=\'' . json_encode($data->id) . '\'>Cancel</button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            return view('businessloan::PaymentCancels.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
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
    public function store(BusinessLoanPaymentCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $paymentData = BusinessLoanPayment::find($request->receipt_no_id);
            $input = $request->all();
            $input['request_ip'] = $request->ip();
            $input['facility_id'] = $paymentData->facility_id;
            $input['receipt_amount'] = $paymentData->paid_amount;
            $input['status'] = 'pending';
            $input['request_user_id'] = auth()->user()->id;
            $data = BusinessLoanPaymentCancel::create($input);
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

    public function loan_payment_cancel_approval(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = BusinessLoanPaymentCancel::with('facility.customer', 'payment', 'request_user')
                        ->whereIn('status', ['pending']);
                } else {
                    $data = BusinessLoanPaymentCancel::with('facility.customer', 'payment', 'request_user')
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
                        if (auth()->user()->can('business_loan-approval-payment_cancel-approve')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentCancelModal" class="btn btn-success btn-sm btn-approve my-1" data-id=\'' . json_encode(['id' => $data->id, 'branch_id' => $data->facility->customer->branch_id]) . '\'>Approve</button> ';
                        }
                        if (auth()->user()->can('business_loan-approval-payment_cancel-approve')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentRejectModal" class="btn btn-info btn-sm btn-reject my-1" data-id=\'' . json_encode($data->id) . '\'>Reject</button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            return view('businessloan::PaymentCancelsApproval.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }
    public function loan_payment_cancel_approved(BusinessLoanPaymentCancelApprovalRequest $request)
    {

        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            $input = $request->all();
            $cash_register = CashRegister::where('user_id', $request->user_id)->latest('id')->first();
            if (!$cash_register) {
                return response()->json([
                    'message' => 'Please register cash before proceeding.',
                    'status' => false
                ], 500);
            }
            $input['approved_ip'] = $request->ip();
            $input['status'] = 'approved';
            $input['approved_user_id'] = auth()->user()->id;
            $input['approved_user_remark'] = $request->request_user_remark;
            $input['cancel_date'] = now();
            $input['cash_register_id'] = $cash_register->id;
            $data = BusinessLoanPaymentCancel::find($request->payment_cancel_id);
            if ($data->receipt_amount > $request->cash_in_hand) {
                return response()->json(['message' => 'Cash in hand is less than receipt amount amount. Please top up cashier or select another cashier.', 'status' => false], 500);
            }
            $data->update($input);
            $paymentData = BusinessLoanPayment::find($data->receipt_no_id);
            $paymentData->status = 'canceled';
            $paymentData->update();
            $get_canceled_transaction = BusinessLoanPaymentTransactionSummery::where('receipt_no', $paymentData->recipt_no)->first();
            $get_canceled_transaction->status = 'reject';
            $get_canceled_transaction->update();
            $latest_taransaction = BusinessLoanPaymentTransactionSummery::whereIn('transaction_category', ['weekly_installment', 'monthly_installment', 'by_weekly_installment', 'daily_installment', 'payment_cancel'])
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
                'balance' => 0,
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
            $trnsaction_data =  BusinessLoanPaymentTransactionSummery::create($dataSet);
            $total_debit = BusinessLoanPaymentTransactionSummery::where('facility_id', $paymentData->facility_id)->sum('debit');
            $total_credit = BusinessLoanPaymentTransactionSummery::where('facility_id', $paymentData->facility_id)->sum('credit');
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
            $updateFacility = BusinessLoanFacilityDetails::find($data->facility_id);
            $updateFacility->current_balance = $updateFacility->current_balance + $paymentData->paid_amount;
            $updateFacility->capital_balance = $updateFacility->capital_balance +  $get_canceled_transaction->capital;
            $updateFacility->interest_balance = $updateFacility->interest_balance + $get_canceled_transaction->interest;
            $updateFacility->over_payment = $over_payment_amount;
            $updateFacility->arrears_amount = $arrears_amount;
            $updateFacility->update();
            $over_payment = BusinessLoanOverPayment::where('facility_id', $data->facility_id)->latest('id')->first();
            $over_payment->decrement('amount', $over_payment_amount);
            $paid_capital = BusinessLoanPaidCapitalInterest::where('receipt_no', $paymentData->recipt_no)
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

            if ($over_payment_amount > 0 || $arrears_amount > 0) {
                $debit_entry[] = 'Excessly paid than cumulative due rental';
                $dramount[] = ($get_canceled_transaction->amount - $get_canceled_transaction->capital - $get_canceled_transaction->interest - $get_canceled_transaction->default_amount - $get_canceled_transaction->compulsory_saving);
            }

            if (array_sum($cramount) != array_sum($dramount)) {
                return response()->json(['message' => 'Credit amount and Debit amount should equal', 'status' => false], 500);
            }


            $model = 'Modules\BusinessLoan\app\Models\BusinessLoanProductGlMapping';
            $description = 'Re-Payment Cancel for receipt no ' . $get_canceled_transaction->receipt_no;
            $category = 'BPC';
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
            $this->recalculateBalances($data->facility_id);
            DB::commit();
            if ($data) {
                return response()->json(['message' => 'Payment cancel approved success', 'status' => true], 200);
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
    public function loan_payment_cancel_reject(BussinessLoanPaymentCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $payment_data = BusinessLoanPaymentCancel::find($request->payment_cancel_reject_id);
            $payment_data->update([
                'reject_user_id' => auth()->user()->id,
                // 'reject_ip' => $request->ip(),
                'reject_user_remark' => $request->reject_user_remark,
                'status' => 'reject'
            ]);
            $paymentData = BusinessLoanPayment::find($payment_data->receipt_no_id);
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

    function recalculateBalances($facility_id)
    {
        $transactions = BusinessLoanPaymentTransactionSummery::where('facility_id', $facility_id)
            // ->whereNotIn('transaction_category', ['receipt_canceled'])
            ->orderBy('id')
            ->get();
        $balance = 0;
        foreach ($transactions as $transaction) {
            // Skip canceled receipts
            // if ($transaction->status === 'reject') {
            //     continue;
            // }

            // Add debit (e.g. disbursement)
            if ($transaction->debit > 0) {
                $balance += $transaction->debit;
            }

            // Subtract credit (e.g. installment payment)
            if ($transaction->credit > 0) {
                $balance -= $transaction->credit;
            }

            // Update the balance in the model
            $transaction->balance = $balance;
            $transaction->save(); // Save updated balance
        }
    }
}
