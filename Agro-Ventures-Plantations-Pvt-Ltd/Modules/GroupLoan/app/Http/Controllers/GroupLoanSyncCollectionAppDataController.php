<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\SendSmsTrait;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\CashRegister;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\GroupLoan\app\Http\Requests\GroupLoanCollectionDataRejection;
use Modules\GroupLoan\app\Http\Requests\GroupLoanSyncCollectionAppDataRequest;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanLoanCode;
use Modules\GroupLoan\app\Models\GroupLoanOverPayment;
use Modules\GroupLoan\app\Models\GroupLoanPayment;
use Modules\GroupLoan\app\Models\GroupLoanPosPayment;
use Modules\GroupLoan\app\Models\PaidCapitalInterest;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;
use Modules\GroupLoan\app\Traits\AmortizationScheduleTrait;
use Modules\GroupLoan\app\Traits\DefaultCalculationTrait;
use Modules\GroupLoan\app\Traits\GroupLoanRepaymnetTrait;
use Modules\GroupLoan\app\Traits\PaymnetCalaculation;
use Yajra\DataTables\Facades\DataTables;

class GroupLoanSyncCollectionAppDataController extends Controller
{
    use AmortizationScheduleTrait, DefaultCalculationTrait, PaymnetCalaculation, FinanceGlTransactionTrait, GroupLoanRepaymnetTrait, SendSmsTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:cashier-micro_loan-collection_data-create', ['only' => ['index', 'show', 'create', 'store']]);
        $this->middleware('permission:micro_loan-approval-collection_data_rejection-request', ['only' => ['collection_data_rejection_request_list']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (Auth::user()->hasRole('super_admin')) {
                    $data = GroupLoanPosPayment::with('facility.customer', 'user')->where('status', 'pending');
                } else {
                    $data = GroupLoanPosPayment::with('facility.customer', 'user')->where('status', 'pending')
                        ->whereHas('facility.customer', function ($data) {
                            $data->where('branch_id', auth()->user()->branch_id);
                        });
                }
                return DataTables::of($data)
                    ->addIndexColumn()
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
                        return ' <div class="form-group col-md-12" style="width: 200px;">
                                    <input type="hidden" name="selected_app_payments[]" id="selected_app_payment_' . $data->id . '">
                                    <input type="hidden" name="" id="app_payment_amount_' . $data->id . '" placeholder="Cashier Amount" data-id="' . $data->id . '" value="' . $data->amount . '">
                                    <input type="text" class="form-control confirm_cashier_amount" value="' . $data->amount . '" name="confirm_cashier_amount[]" id="confirm_cashier_amount_' . $data->id . '" placeholder="Cashier Amount" data-id="' . $data->id . '">
                                </div>';
                    })
                    ->addColumn('action', function ($data) {
                        return ' <a data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-danger btn-sm btn-reject" data-data=\'' . json_encode($data) . '\'><i class="ri-close-line" title="Reject"></i></a> ';
                    })
                    ->rawColumns(['check_box', 'payment_type', 'bank', 'cheque_no', 'confirm_cashier_amount', 'action'])
                    ->make(true);
            }
            return view('grouploan::CollectionApp.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grouploan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(GroupLoanPaymentRequest $request)
    // {
    //     try {

    //     } catch (\Throwable $th) {
    //         //throw $th;
    //     }
    // }
    public function store(GroupLoanSyncCollectionAppDataRequest $request)
    {
        DB::beginTransaction();
        try {
            $selected_payments = $request->selected_payments;
            $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', '1')->latest('id')->first();
            if (!$cash_register) {
                return response()->json(['message' => 'Please Open Cash Register First', 'status' => false], 500);
            }
            $input['cash_register_id'] = $cash_register ? $cash_register->id : null;
            foreach ($selected_payments as $key => $value) {
                $payment_facility = GroupLoanPosPayment::where('status', 'pending')->find($value);
                if ($payment_facility) {
                    $facility = GroupLoanFacilityDetail::where('id', $payment_facility->facility_id)->first();
                    $input['paid_amount'] = $payment_facility->amount;
                    $input['payment_type'] = 'cash';
                    $input['data_source'] = "app";
                    $input['facility_id'] = $payment_facility->facility_id;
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
                    if ($paymnet->paid_amount > 0) {
                        $rePayment = $this->group_loan_repayment($paymnet, $facility);
                        if (array_key_exists('success', $rePayment) && !$rePayment['success']) {
                            DB::rollBack();
                            return response()->json(['message' => $rePayment['message'], 'status' => false], 500);
                        }
                        $payment_facility->update(['status' => 'approved']);
                        $this->sendBulkPaymentNotification($paymnet->paid_amount, $facility->id);
                    }
                    DB::commit();
                }
            }
            return response()->json(['message' => 'Re-payment Created Successfully', 'status' => true], 200);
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

            $gl_transaction = $this->gl_transaction($facility, $paymentData, $cheque_no);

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

    public function collection_data_rejection_request(GroupLoanCollectionDataRejection $request)
    {
        try {
            $collection_data = GroupLoanPosPayment::findOrFail($request->record_id);
            $collection_data->update([
                'status' => 'pending_rejection',
                'reject_request_reason' => $request->comment,
                'reject_request_user' => auth()->user()->id,
                'request_date' => now(),
            ]);
            return response()->json(['message' => 'Collection Data Rejected Successfully', 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function collection_data_rejection_request_list(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = GroupLoanPosPayment::with('facility.customer', 'user', 'reject_request')
                    ->where('status', 'pending_rejection')
                    ->when(!Auth::user()->hasRole('super_admin'), function ($query) {
                        $query->whereHas('facility.customer', function ($subQuery) {
                            $subQuery->where('branch_id', auth()->user()->branch_id);
                        });
                    });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })

                    ->addColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d h:i:s');
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';

                        $buttons .= ' <a data-bs-toggle="modal" data-bs-target="#approveModal" class="btn btn-success btn-sm btn-approve" data-id=\'' . json_encode($data->id) . '\'><i class="ri-check-line" title="Approve"></i></a> ';
                        $buttons .= ' <a data-bs-toggle="modal" data-bs-target="#rejectModal" class="btn btn-danger btn-sm btn-reject" data-id=\'' . json_encode($data->id) . '\'><i class="ri-close-line" title="Reject"></i></a> ';

                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('grouploan::CollectionDataRejection.index');
        } catch (\Throwable $th) {
        }
    }

    public function collection_data_rejection_request_approve(GroupLoanCollectionDataRejection $request)
    {
        try {
            $collection_data = GroupLoanPosPayment::findOrFail($request->record_id);
            $collection_data->update([
                'status' => 'rejected',
                'request_approved_user' => auth()->user()->id,
                'request_approved_comment' => $request->comment,
                'approved_date' => now(),
            ]);
            return response()->json(['message' => 'Collection  Data Rejection Approved Successfully', 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function collection_data_rejection_request_reject(GroupLoanCollectionDataRejection $request)
    {
        try {
            $collection_data = GroupLoanPosPayment::findOrFail($request->record_id);
            $collection_data->update([
                'status' => 'pending',
                'request_reject_user' => auth()->user()->id,
                'request_reject_comment' => $request->comment,
                'reject_date' => now(),
            ]);
            return response()->json(['message' => 'Request Data Rejected Successfully', 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }




    public function collection_details_report(Request $request)
    {
        try {
            if ($request->ajax()) {
                $startDate = null;
                $endDate = null;

                if ($request->filled('to')) {
                    $dates = explode(' to ', $request->to);
                    if (count($dates) === 2) {
                        $startDate = Carbon::parse($dates[0])->startOfDay()->format('Y-m-d');
                        $endDate = Carbon::parse($dates[1])->endOfDay()->format('Y-m-d');
                    }
                }

                if ($request->branch_id) {
                    $query = GroupLoanPosPayment::with('facility.customer.family_details', 'user', 'reject_request', 'facility.customer.branch', 'facility.products', 'request_approved_user')
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer.family_details.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->where('user_id', $request->fdo);
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->whereHas('facility', function ($query) use ($request) {
                                $query->where('facility_code', $request->facility_code);
                            });
                        })
                        ->when($request->filled('nic'), function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('nic', $request->nic);
                            });
                        })
                        ->when($request->status != 'all', function ($query) use ($request) {
                            $query->where('status', $request->status);
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('date_time', [$startDate, $endDate]);
                        });
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('status', function ($data) {
                        switch ($data->status) {
                            case 'approved':
                                return '<span class="badge bg-success">Approved</span>';
                            case 'pending':
                                return '<span class="badge bg-warning">Pending</span>';
                            case 'pending_rejection':
                                return '<span class="badge bg-danger">Pending Rejection</span>';
                            case 'rejected':
                                return '<span class="badge bg-dark">Rejected</span>';
                            default:
                                return '<span class="badge bg-secondary" style="text-transform: capitalize;">' . $data->status . '</span>';
                        }
                    })
                    ->rawColumns(['status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('grouploan::Reports.CollectionData.index', ['branchs' => $branchs]);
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
