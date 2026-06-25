<?php

namespace Modules\PersonalLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\PersonalLoan\app\Http\Requests\PersonalLoanPaymentCancelApprovalRequest;
use Modules\PersonalLoan\app\Http\Requests\PersonalLoanPaymentCancelRejectRequest;
use Modules\PersonalLoan\app\Http\Requests\PersonalLoanPaymentCancelRequest;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityCancel;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Modules\PersonalLoan\app\Models\PersonalLoanOverPayment;
use Modules\PersonalLoan\app\Models\PersonalLoanPaidCapitalInterest;
use Modules\PersonalLoan\app\Models\PersonalLoanPayment;
use Modules\PersonalLoan\app\Models\PersonalLoanPaymentCancel;
use Modules\PersonalLoan\app\Models\PersonalLoanPaymentTransactionSummery;
use Yajra\DataTables\DataTables;

class PersonalLoanPaymentCancelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = PersonalLoanPayment::with('facility.customer')
                        ->whereNotIn('status', ['pending-cancel', 'canceled'])
                        ->latest('id');
                    // ->take(1);
                } else {
                    $data = PersonalLoanPayment::with('facility.customer')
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
            return view('personalloan::PaymentCancels.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('personalloan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PersonalLoanPaymentCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $paymentData = PersonalLoanPayment::find($request->receipt_no_id);
            $input = $request->all();
            $input['request_ip'] = $request->ip();
            $input['facility_id'] = $paymentData->facility_id;
            $input['receipt_amount'] = $paymentData->paid_amount;
            $input['status'] = 'pending';
            $input['request_user_id'] = auth()->user()->id;
            $data = PersonalLoanPaymentCancel::create($input);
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
        return view('personalloan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('personalloan::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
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

    public function pl_payment_cancel_approval(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = PersonalLoanPaymentCancel::with('facility.customer', 'payment', 'request_user')
                        ->whereIn('status', ['pending']);
                } else {
                    $data = PersonalLoanPaymentCancel::with('facility.customer', 'payment', 'request_user')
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
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentCancelModal" class="btn btn-danger btn-sm btn-cancel my-1" data-id=\'' . json_encode($data->id) . '\'>Cancel</button> ';
                        }
                        if (auth()->user()->can('business_loan-approval-payment_cancel-approve')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentRejectModal" class="btn btn-info btn-sm btn-reject my-1" data-id=\'' . json_encode($data->id) . '\'>Reject</button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            return view('personalloan::PaymentCancelsApproval.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }

    public function pl_payment_cancel_approved(PersonalLoanPaymentCancelApprovalRequest $request)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $input['approved_ip'] = $request->ip();
            $input['status'] = 'approved';
            $input['approved_user_id'] = auth()->user()->id;
            $input['approved_user_remark'] = $request->request_user_remark;
            $data = PersonalLoanPaymentCancel::find($request->payment_cancel_id);
            $data->update($input);
            $paymentData = PersonalLoanPayment::find($data->receipt_no_id);
            $paymentData->status = 'canceled';
            $paymentData->update();
            $get_canceled_transaction = PersonalLoanPaymentTransactionSummery::where('receipt_no', $paymentData->recipt_no)->first();
            $get_canceled_transaction->status = 'reject';
            $get_canceled_transaction->update();
            $latest_taransaction = PersonalLoanPaymentTransactionSummery::whereIn('transaction_category',['weekly_installment','monthly_installment','by_weekly_installment','daily_installment', 'payment_cancel'])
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
            $trnsaction_data =  PersonalLoanPaymentTransactionSummery::create($dataSet);
            $total_debit = PersonalLoanPaymentTransactionSummery::where('facility_id', $paymentData->facility_id)->sum('debit');
            $total_credit = PersonalLoanPaymentTransactionSummery::where('facility_id', $paymentData->facility_id)->sum('credit');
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
            $updateFacility = PersonalLoanFacilityDetails::find($data->facility_id);
            $updateFacility->current_balance = $updateFacility->current_balance + $paymentData->paid_amount;
            $updateFacility->capital_balance = $updateFacility->capital_balance +  $get_canceled_transaction->capital;
            $updateFacility->interest_balance = $updateFacility->interest_balance + $get_canceled_transaction->interest;
            $updateFacility->over_payment = $over_payment_amount;
            $updateFacility->arrears_amount = $arrears_amount;
            $updateFacility->update();
            $over_payment = PersonalLoanOverPayment::where('facility_id', $data->facility_id)->latest('id')->first();
            $over_payment->decrement('amount', $over_payment_amount);
            $paid_capital = PersonalLoanPaidCapitalInterest::where('receipt_no', $paymentData->recipt_no)
                ->update(['status' => 'cancelled']);
            DB::commit();
            if($trnsaction_data) {
                return response()->json(['message' => 'Payment cancel approved success', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }

    public function pl_payment_cancel_reject(PersonalLoanPaymentCancelRejectRequest $request) {
        DB::beginTransaction();
        try {
            $payment_data = PersonalLoanPaymentCancel::find($request->payment_cancel_reject_id);
            $payment_data->update([
                'reject_user_id' => auth()->user()->id,
                // 'reject_ip' => $request->ip(),
                'reject_user_remark' => $request->reject_user_remark,
                'status' => 'reject'
            ]);
            $paymentData = PersonalLoanPayment::find($payment_data->receipt_no_id);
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
