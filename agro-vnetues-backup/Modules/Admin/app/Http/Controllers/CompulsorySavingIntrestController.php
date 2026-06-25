<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\CompulsorySavingIntrestRequest;
use Modules\Admin\app\Jobs\CalculateDailyCompulsorySavingInterest;
use Modules\Admin\app\Jobs\PostMonthlyCompulsorySavingInterest;
use Modules\Admin\app\Models\CompulsorySaving;
use Modules\Admin\app\Models\CompulsorySavingIntrest;
use Modules\Admin\app\Models\CompulsorySavingRefund;
use Modules\Admin\app\Models\FacilityRecoveryTransaction;
use Modules\Admin\app\Models\MainProducts;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Http\Requests\FacilityCompulsorySavingRecoveryApproveRequest;
use Modules\GroupLoan\app\Http\Requests\FacilityCompulsorySavingRecoveryRejectRequest;
use Modules\GroupLoan\app\Http\Requests\FacilityCompulsorySavingRecoveryRequest;
use Modules\GroupLoan\app\Http\Requests\FacilityCompulsorySavingRefundRequest;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanOverPayment;
use Modules\GroupLoan\app\Models\GroupLoanPayment;
use Modules\GroupLoan\app\Models\PaidCapitalInterest;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;
use Yajra\DataTables\DataTables;

class CompulsorySavingIntrestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = CompulsorySavingIntrest::with('created_user', 'product')->latest('id');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                    if (auth()->user()->can('admin-loan-compulsory_saving_view')) {
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show btnView m-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                    if (auth()->user()->can('admin-loan-compulsory_saving_edit')) {
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-edit btnEdit" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-edit-2-fill"></i></button>';
                        }

                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $products = MainProducts::where('status', 'active')->get();
            return view('admin::Loan.compulsory_saving_intrest', compact('products'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompulsorySavingIntrestRequest $request)
    {
        try {
            $input = $request->all();
            $input['created_user'] = auth()->user()->id;
            $data = CompulsorySavingIntrest::create($input);
            if ($data) {
                return response()->json(['message' => 'Interest Created Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            return CompulsorySavingIntrest::find($id);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CompulsorySavingIntrestRequest $request, $id)
    {
        try {
            $data = CompulsorySavingIntrest::find($id);
            $data->update($request->all());
            if ($data) {
                return response()->json(['message' => 'Interest Updated Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function compulsory_saving_interest()
    {
        try {
            $data = dispatch(new CalculateDailyCompulsorySavingInterest());
            $data2 = dispatch(new PostMonthlyCompulsorySavingInterest());
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function facility_recovery_transactions(Request $request)
    {
        try {
            $data = FacilityRecoveryTransaction::with('facility', 'customer', 'created_by', 'approved_user_name', 'reject_user_name')->latest('id');
            if ($request->ajax()) {
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('status', function ($data) {
                        if ($data->status == "confirmed") {
                            return '<span class="badge bg-success">Confirmed</span>';
                        } elseif ($data->status == "rejected") {
                            return '<span class="badge bg-danger">Rejected</span>';
                        } else {
                            return '<span class="badge bg-warning">Pending</span>';
                        }
                    })
                    ->addColumn('approved_user_name', function ($data) {
                        return $data->approved_user_name ? $data->approved_user_name->name : '-';
                    })
                    ->addColumn('reject_user_name', function ($data) {
                        return $data->reject_user_name ? $data->reject_user_name->name : '-';
                    })
                    ->rawColumns(['status', 'approved_user_name', 'reject_user_name'])
                    ->make(true);
            }
            return view('grouploan::CompulsorySaving.recovery');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function facility_recovery_transaction_store(FacilityCompulsorySavingRecoveryRequest $request)
    {
        try {
            $facility = GroupLoanFacilityDetail::where('facility_code', $request->facility_code)->first();
            $input = [
                'customer_id' => $facility->customer_id,
                'amount_recovered' => $request->paid_amount,
                'facility_id' => $facility->id,
                'created_by' => auth()->user()->id,
                'request_date' => now()
            ];
            $data = FacilityRecoveryTransaction::create($input);
            if ($data) {
                return response()->json(['message' => 'Request Created Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function facility_recovery_transaction_approval(Request $request)
    {
        try {
            $data = FacilityRecoveryTransaction::with('facility', 'customer', 'created_by', 'approved_user_name', 'reject_user_name')
                ->where('status', 'pending')
                ->latest('id');
            if ($request->ajax()) {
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
                    if (auth()->user()->can('micro_loan-approval-compulsory_saving_recovery-approve')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentCancelModal" class="btn btn-info btn-sm btn-cancel my-1" data-id=\'' . json_encode($data->id) . '\'>Approve</button> ';
                        }
                    if (auth()->user()->can('micro_loan-approval-compulsory_saving_recovery-reject')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentRejectModal" class="btn btn-danger btn-sm btn-reject my-1" data-id=\'' . json_encode($data->id) . '\'>Reject</button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }
            return view('grouploan::CompulsorySaving.recovery_approval');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function recovery_transaction_approval_store(FacilityCompulsorySavingRecoveryApproveRequest $request)
    {
        DB::beginTransaction();
        try {
            $recovery_data = FacilityRecoveryTransaction::with('facility')->find($request->tranaction_id);
            $recovery_data->status = 'confirmed';
            $recovery_data->approved_user = auth()->user()->id;
            $recovery_data->approved_comment = $request->approved_comment;
            $recovery_data->approved_date = now();
            $recovery_data->recovery_date = now();
            $recovery_data->save();
            if ($recovery_data) {
                $over_payment_blance = 0;
                $transaction_blance = 0;
                $facility_over_payment = 0;
                $over_blance = 0;
                $input = $request->all();
                $facility = GroupLoanFacilityDetail::where('facility_code', $recovery_data->facility->facility_code)->first();
                if ($facility) {
                    $facility_over_payment = $facility->over_payment ?? 0;
                }
                $last_paid_capital_balance = 0;
                $get_latest_balance = PaidCapitalInterest::where('facility_id', $facility->id)->latest('id')->first();
                if ($get_latest_balance) {
                    $last_paid_capital_balance = $get_latest_balance->balance;
                }

                if ($recovery_data->amount_recovered > 0) {
                    $transaction_summery = PaymentTransactionSummery::where('facility_code', $facility->facility_code)
                        ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment', 'payment_cancel'])
                        ->where('status', 'confirm')
                        ->latest('id')->first();
                    if ($transaction_summery) {
                        if ($transaction_summery->installment_status == "pending") {
                            if ($facility) {
                                if ($facility->repayment_type == "weekly") {
                                    $input['transaction_category'] = "weekly_installment";
                                    $transaction_category = "weekly_installment";
                                } elseif ($facility->repayment_type == "monthly") {
                                    $input['transaction_category'] = "monthly_installment";
                                    $transaction_category = "monthly_installment";
                                }
                            }
                            $input['facility_id'] = $facility->id;
                            $input['recipt_no'] = $this->getReceiptNumber();
                            $input['created_by'] = auth()->user()->id;
                            $input['created_ip'] = $request->ip();
                            $input['paid_amount'] = $recovery_data->amount_recovered;
                            $input['payment_type'] = 'transfer';
                            $paymnet = GroupLoanPayment::create($input);
                            $paymentData = $this->paymnetCalaculation($facility, $recovery_data->amount_recovered, $transaction_summery);
                            $data = $this->paymenttransaction($paymentData, $facility, $transaction_summery, $paymnet, $paymnet->payment_type);
                        } else {
                            if ($facility) {
                                if ($facility->repayment_type == "weekly") {
                                    $input['transaction_category'] = "weekly_installment";
                                    $transaction_category = "weekly_installment";
                                } elseif ($facility->repayment_type == "monthly") {
                                    $input['transaction_category'] = "monthly_installment";
                                    $transaction_category = "monthly_installment";
                                }
                            }
                            $input['facility_id'] = $facility->id;
                            $input['recipt_no'] = $this->getReceiptNumber();
                            $input['created_by'] = auth()->user()->id;
                            $input['created_ip'] = $request->ip();
                            $input['paid_amount'] = $recovery_data->amount_recovered;
                            $input['payment_type'] = 'transfer';
                            $paymnet = GroupLoanPayment::create($input);
                            if ($transaction_summery) {
                                $transaction_blance = $transaction_summery->balance;
                            }
                            if ($paymnet) {
                                $input['facility_code'] = $facility->facility_code;
                                $input['amount'] = round($recovery_data->amount_recovered, 2, 0);
                                $input['credit'] = round($recovery_data->amount_recovered, 2, 0);
                                $input['receipt_no'] = $paymnet->recipt_no;
                                $input['status'] = 'confirm';
                                $input['balance'] = round($transaction_blance - $recovery_data->amount_recovered, 2, 0);
                                $input['date'] = now();
                                $input['facility_id'] = $facility->id;
                                $input['payment_type'] = 'transfer';
                                $transactionData = PaymentTransactionSummery::create($input);
                                $get_latest_over_payment = GroupLoanOverPayment::where('facility_id', $facility->id)->latest('id')->first();
                                if ($get_latest_over_payment) {
                                    $over_payment_blance = $get_latest_over_payment->amount;
                                }
                                GroupLoanOverPayment::create([
                                    'facility_id' => $facility->id,
                                    'amount' => $over_payment_blance + $recovery_data->amount_recovered,
                                    'date' => now()
                                ]);
                                PaidCapitalInterest::create([
                                    'facility_id' => $facility->id,
                                    'over_payment' => round($recovery_data->amount_recovered, 2, 0),
                                    'receipt_no' => $paymnet->recipt_no,
                                ]);
                                $facility->update([
                                    'over_payment' => $facility_over_payment + $recovery_data->amount_recovered,
                                    'current_balance' => $facility->current_balance - $recovery_data->amount_recovered,
                                ]);
                            }
                        }
                    } else {
                        if ($facility) {
                            if ($facility->repayment_type == "weekly") {
                                $input['transaction_category'] = "weekly_installment";
                                $transaction_category = "weekly_installment";
                            } elseif ($facility->repayment_type == "monthly") {
                                $input['transaction_category'] = "monthly_installment";
                                $transaction_category = "monthly_installment";
                            }
                        }

                        $input['facility_id'] = $facility->id;
                        $input['recipt_no'] = $this->getReceiptNumber();
                        $input['created_by'] = auth()->user()->id;
                        $input['created_ip'] = $request->ip();
                        $input['paid_amount'] = $recovery_data->amount_recovered;
                        $input['payment_type'] = 'transfer';
                        $paymnet = GroupLoanPayment::create($input);

                        if ($transaction_summery) {
                            $transaction_blance = $transaction_summery->balance;
                        }
                        if ($paymnet) {
                            $input['facility_code'] = $facility->facility_code;
                            $input['amount'] = round($recovery_data->amount_recovered, 2, 0);
                            $input['credit'] = round($recovery_data->amount_recovered, 2, 0);
                            $input['receipt_no'] = $paymnet->recipt_no;
                            $input['status'] = 'confirm';
                            $input['balance'] = round($transaction_blance - $recovery_data->amount_recovered, 2, 0);
                            $input['date'] = now();
                            $input['facility_id'] = $facility->id;
                            $input['payment_type'] = 'transfer';
                            $transactionData = PaymentTransactionSummery::create($input);
                            $get_latest_over_payment = GroupLoanOverPayment::where('facility_id', $facility->id)->latest('id')->first();
                            if ($get_latest_over_payment) {
                                $over_payment_blance = $get_latest_over_payment->amount;
                            }
                            GroupLoanOverPayment::create([
                                'facility_id' => $facility->id,
                                'amount' => $over_payment_blance + $recovery_data->amount_recovered,
                                'date' => now(),
                                'receipt_no' => $paymnet->recipt_no,
                            ]);
                            $data = PaidCapitalInterest::create([
                                'facility_id' => $facility->id,
                                'over_payment' => round($recovery_data->amount_recovered, 2, 0),
                                'receipt_no' => $paymnet->recipt_no,

                            ]);
                            $facility->update([
                                'over_payment' => $facility_over_payment + $recovery_data->amount_recovered,
                                'current_balance' => $facility->current_balance - $recovery_data->amount_recovered,
                            ]);
                        }
                    }
                    $saving_data = CompulsorySaving::where('customer_id', $recovery_data->customer_id)->latest('id')->first();
                    CompulsorySaving::create([
                        'date' => now(),
                        'type' => 'DR',
                        'customer_id' => $recovery_data->customer_id,
                        'facility_id' => $recovery_data->facility_id,
                        'amount' => $recovery_data->amount_recovered,
                        'balance' => $saving_data->balance - $recovery_data->amount_recovered,
                    ]);
                }
            }

            DB::commit();
            return response()->json(['message' => 'Payment Created Successfully', 'status' => true], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }

    public function recovery_transaction_approval_reject(FacilityCompulsorySavingRecoveryRejectRequest $request)
    {
        try {
            $data = FacilityRecoveryTransaction::find($request->tranaction_id);
            $data->status = 'rejected';
            $data->reject_user = auth()->user()->id;
            $data->reject_comment = $request->reject_comment;
            $data->reject_date = now();
            $data->save();
            return response()->json(['message' => 'Approval Reject Successfully', 'status' => true], 200);
        } catch (\Throwable $th) {

            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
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
                    'payment_type' => 'transfer',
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

    public function facility_refund_transactions(Request $request)
    {
        try {
            $data = CompulsorySavingRefund::with('facility', 'customer', 'created_by', 'approved_user_name', 'reject_user_name')->latest('id');
            if ($request->ajax()) {
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('status', function ($data) {
                        if ($data->status == "confirmed") {
                            return '<span class="badge bg-success">Confirmed</span>';
                        } elseif ($data->status == "rejected") {
                            return '<span class="badge bg-danger">Rejected</span>';
                        } else {
                            return '<span class="badge bg-warning">Pending</span>';
                        }
                    })
                    ->addColumn('approved_user_name', function ($data) {
                        return $data->approved_user_name ? $data->approved_user_name->name : '-';
                    })
                    ->addColumn('reject_user_name', function ($data) {
                        return $data->reject_user_name ? $data->reject_user_name->name : '-';
                    })
                    ->rawColumns(['status', 'approved_user_name', 'reject_user_name'])
                    ->make(true);
            }
            return view('grouploan::CompulsorySaving.saving_refund');
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function facility_refund_transaction_store(FacilityCompulsorySavingRefundRequest $request)
    {
        try {
            $customer=Customer::where('nic',$request->nic)->first();
            $input['customer_id']= $customer->id;
            $input['refund_amount']=$request->refund_amount;
            $input['created_by']=auth()->user()->id;
            $input['request_comment']=$request->request_comment;
            $input['request_date']=now();
            $input['payment_type']=$request->payment_type;
            $data= CompulsorySavingRefund::create($input);
            if($data){
                return response()->json(['message' => 'Refund Request Successfully', 'status' => true], 200);
            }else{
                return response()->json(['message' => 'server error ', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }

    public function refund_customers(Request $request){
        try {
            $customers =Customer::select('nic', 'name_with_initial')->get();
            return $customers;
        } catch (\Throwable $th) {
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }

    public function facility_refund_transactions_approval(Request $request){
        try {
            $data = CompulsorySavingRefund::with('facility', 'customer', 'created_by', 'approved_user_name', 'reject_user_name')
                ->where('status', 'pending')
                ->latest('id');
            if ($request->ajax()) {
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
                    if (auth()->user()->can('micro_loan-approval-compulsory_saving_recovery-approve')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentCancelModal" class="btn btn-info btn-sm btn-cancel my-1" data-id=\'' . json_encode($data->id) . '\'>Approve</button> ';
                        }
                    if (auth()->user()->can('micro_loan-approval-compulsory_saving_recovery-reject')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentRejectModal" class="btn btn-danger btn-sm btn-reject my-1" data-id=\'' . json_encode($data->id) . '\'>Reject</button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }
            return view('grouploan::CompulsorySaving.refund_approval');
        } catch (\Throwable $th) {
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }
    public function facility_refund_transactions_approval_store(FacilityCompulsorySavingRecoveryApproveRequest $request){
        try {
                $data= CompulsorySavingRefund::find($request->tranaction_id);
                $data->refund_date = now();
                $data->status = 'confirmed';
                $data->approved_user = auth()->user()->id;
                $data->approved_comment =$request->approved_comment;
                $data->approved_date = now();
                $data->save();
            if ($data) {
                return response()->json(['message' => 'Refund Approved Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error ', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }

    public function facility_refund_transactions_approval_reject(FacilityCompulsorySavingRecoveryRejectRequest $request){
        try {
            $data = CompulsorySavingRefund::find($request->tranaction_id);
            $data->status = 'rejected';
            $data->reject_user = auth()->user()->id;
            $data->reject_comment = $request->reject_comment;
            $data->reject_date = now();
            $data->save();
            return response()->json(['message' => 'Approval Reject Successfully', 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }
}
