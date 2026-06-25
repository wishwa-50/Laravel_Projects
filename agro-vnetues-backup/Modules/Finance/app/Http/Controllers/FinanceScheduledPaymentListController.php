<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\ChequeBookRegistry;
use Modules\Finance\app\Http\Requests\ScheduledPaymentListRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceScheduledPaymentList;
use Modules\Finance\app\Models\FinanceScheduledPaymentListDetail;
use Modules\Finance\app\Models\FinanceSupplier;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use NumberToWords\NumberToWords;
use Yajra\DataTables\DataTables;

class FinanceScheduledPaymentListController extends Controller
{
    use FinanceGlTransactionTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-scheduled_payment_list-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-scheduled_payment_list-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-scheduled_payment_list-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-scheduled_payment_list-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-scheduled_payment_list-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-scheduled_payment_list-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceScheduledPaymentList::with('details', 'scheduled_payment.from_branch', 'scheduled_payment.details');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($data) {
                        return $data->scheduled_payment->from_branch->name ?? '';
                    })
                    ->addColumn('approved_by', function ($data) {
                        if ($data->approve_status === 1) {
                            return $data->approved_user->name ?? '';
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_user->name ?? '';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('approved_date', function ($data) {
                        if ($data->approve_status === 1) {
                            return $data->approved_at;
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_at;
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('payment_status', function ($item) {
                        if ($item->payment_status === 'pending') {
                            return '<span class="badge bg-warning">Pending</span>';
                        } elseif ($item->payment_status === 'paid') {
                            return '<span class="badge bg-success">Paid</span>';
                        } elseif ($item->payment_status === 'cancelled') {
                            return '<span class="badge bg-danger">Cancelled</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('payment_date', function ($item) {
                        if ($item->payment_status === 'paid') {
                            return $item->payment_date;
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('status', function ($item) {
                        if ($item->approve_status === null) {
                            return '<span class="badge bg-warning">Pending</span>';
                        } elseif ($item->approve_status === 1) {
                            return '<span class="badge bg-success">Approved</span>';
                        } elseif ($item->approve_status === 0) {
                            return '<span class="badge bg-danger">Rejected</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if ($data->approve_status === null && $data->paid_amount === null) {
                            if (auth()->user()->can('finance-finance-scheduled_payment_list-pay')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-success btn-sm btn-pay" data-data=\'' . json_encode($data) . '\'><i class="ri-bank-card-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-scheduled_payment_list-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.scheduled_payment_list.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                        } elseif ($data->approve_status === null && $data->paid_amount > 0) {
                            if (auth()->user()->can('finance-finance-scheduled_payment_list-view')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-scheduled_payment_list-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-scheduled_payment_list-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-scheduled_payment_list-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        } elseif ($data->approve_status === 1) {
                            if (auth()->user()->can('finance-finance-scheduled_payment_list-view')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-scheduled_payment_list-edit')) {
                                $buttons .= ' <a href="' . route('finance.scheduled_payment_list.voucher_print', ['id' => $data['id']]) . '" target="_blank" class="btn btn-outline-primary btn-sm"><i class="ri-printer-fill"></i></a> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status', 'payment_status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            $suppliers = FinanceSupplier::where('type', 'other')->get();
            $banks = Bank::whereHas('bank_accounts')->get();
            $bank_accounts = BankAccount::all();
            $cheques = ChequeBookRegistry::all();
            return view('finance::scheduled_payment_list', compact('branches', 'gls', 'suppliers', 'banks', 'bank_accounts', 'cheques'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('finance::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('finance::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('finance::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ScheduledPaymentListRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $scheduled_payment_list = FinanceScheduledPaymentList::find($id);
            if ($scheduled_payment_list->paid_amount > 0) {
                $message = 'Successfully Updated Scheduled Payment';
            } else {
                $message = 'Successfully Paid Scheduled Payment';
            }
            $scheduled_payment_list->update([
                'payment_amount' => $request->payment_amount,
                'paid_amount' => $request->payment_amount,
                'payment_date' => now(),
                'payment_method' => $request->payment_method,
                'credit_gl_id' => $request->gl_id,
                'bank_id' => $request->bank_id,
                'bank_account_id' => $request->bank_account_id,
                'cheque_id' => $request->cheque_id,
                'fund_transfer_to' => $request->fund_transfer_to,
                'cheque_print_name' => $request->cheque_print_name,
                'is_cash_cheque_print' => $request->is_cash_cheque_print ?? 0,
                'is_print_ac_payee' => $request->is_print_ac_payee ?? 0,
                'updated_by' => Auth::user()->id,
            ]);

            FinanceScheduledPaymentListDetail::where('scheduled_payment_list_id', $scheduled_payment_list->id)->delete();

            foreach ($request->debit_gl_id as $key => $debit_gl_id) {
                $scheduled_payment_list_detail = new FinanceScheduledPaymentListDetail();
                $scheduled_payment_list_detail->scheduled_payment_list_id = $scheduled_payment_list->id;
                $scheduled_payment_list_detail->to_branch_id = $request->to_branch_id[$key];
                $scheduled_payment_list_detail->debit_gl_id = $debit_gl_id;
                $scheduled_payment_list_detail->amount = $request->amount[$key];
                $scheduled_payment_list_detail->reference = $request->reference[$key];
                $scheduled_payment_list_detail->save();
            }

            DB::commit();
            return response()->json(['message' => $message, 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $scheduled_payment_list = FinanceScheduledPaymentList::find($id);
            $scheduled_payment_list->deleted_by = Auth::user()->id;
            $scheduled_payment_list->save();

            if ($scheduled_payment_list->ref_no){
                $gl_transaction = $this->deleteGlTransaction($scheduled_payment_list->ref_no);
                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }
            }

            $scheduled_payment_list->delete();

            if ($scheduled_payment_list) {
                return response()->json(['message' => 'Successfully Deleted Scheduled Payment', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo()+1;
            $scheduled_payment_list = FinanceScheduledPaymentList::find($id);
            $scheduled_payment_list->approve_status = 1;
            $scheduled_payment_list->approve_comment = $request->reason;
            $scheduled_payment_list->ref_no = $ref_no;
            $scheduled_payment_list->payment_status = 'paid';
            $scheduled_payment_list->approved_by = Auth::user()->id;
            $scheduled_payment_list->approved_at = now();
            $scheduled_payment_list->save();

            $glArray = [];

            // if ($scheduled_payment_list->scheduled_payment->supplier_id) {
            //     $glArray[] = [
            //         [
            //             'gl_account_id' => $scheduled_payment_list->scheduled_payment->supplier->gl_id,
            //             'transaction_type' => 'DR',
            //             'amount' => $scheduled_payment_list->paid_amount,
            //             'branch' => $scheduled_payment_list->scheduled_payment->from_branch_id,
            //         ],
            //     ];
            // } else {
            //     foreach ($scheduled_payment_list->details as $detail) {
            //         $glArray[] = [
            //             [
            //                 'gl_account_id' => $detail->debit_gl_id,
            //                 'transaction_type' => 'DR',
            //                 'amount' => $scheduled_payment_list->paid_amount,
            //                 'branch' => $scheduled_payment_list->scheduled_payment->from_branch_id,
            //             ],
            //         ];
            //     }
            // }

            foreach ($scheduled_payment_list->details as $detail) {
                $glArray[] = [
                    [
                        'gl_account_id' => $detail->debit_gl_id,
                        'transaction_type' => 'DR',
                        'amount' => $detail->amount,
                        'branch' => $detail->to_branch_id,
                    ],
                ];
            }

            if ($scheduled_payment_list->payment_method == 'cash') {
                $branch = Auth::user()->branch_id;
            } else {
                $branch = $scheduled_payment_list->bank_account->branch_id;
            }

            $glArray[] = [
                [
                    'gl_account_id' => $scheduled_payment_list->credit_gl_id,
                    'transaction_type' => 'CR',
                    'amount' => $scheduled_payment_list->paid_amount,
                    'branch' => $branch,
                ]
            ];

            foreach ($glArray as $glGroup) {
                foreach ($glGroup as $gl) {
                    $gl_transaction = $this->storeGlTransaction(
                        $gl['gl_account_id'],
                        $gl['branch'],
                        $scheduled_payment_list->ref_no,
                        $scheduled_payment_list->description,
                        $gl['transaction_type'],
                        'SCP',
                        $gl['amount'],
                        ''
                    );

                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                    /* Start Inter Bank Transaction */
                    $from_branch = $branch;
                    $to_branch = $gl['branch'];
                    $description = $scheduled_payment_list->description;
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = 'DR';
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'SCPIT', $gl['amount']);

                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* End Inter Bank Transaction */
                }
            }

            $this->approveOrRejectGlTransaction($scheduled_payment_list->ref_no, 1);

            DB::commit();
            return response()->json(['message' => 'Successfully Approved Scheduled Payment', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        try {
            $scheduled_payment_list = FinanceScheduledPaymentList::find($id);
            $scheduled_payment_list->approve_status = 0;
            $scheduled_payment_list->approve_comment = $request->reason;
            $scheduled_payment_list->payment_status = 'cancelled';
            $scheduled_payment_list->rejected_by = Auth::user()->id;
            $scheduled_payment_list->rejected_at = now();
            $scheduled_payment_list->save();

            if ($scheduled_payment_list->ref_no){
                $this->approveOrRejectGlTransaction($scheduled_payment_list->ref_no, 0);
            }

            return response()->json(['message' => 'Successfully Rejected Scheduled Payment', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function voucherPrint($id)
    {

        $payment = FinanceScheduledPaymentList::with('details', 'scheduled_payment', 'credit_gl', 'bank', 'bank_account')->find($id);
        if ($payment) {
            $payee = $payment->cheque_print_name ? $payment->cheque_print_name : ($payment->fund_transfer_to ? $payment->fund_transfer_to : '');
            // $branch = $payment->from_branch->name;
            $branch = '';
            $address = '';
            $contact_no = '';
            $payment_details = $payment->details;
            $details = [];
            foreach ($payment_details as $key => $detail) {
                $amount = $detail->amount ?? 0;
                $amountParts = explode('.', number_format($amount, 2, '.', ''));
                $details[] = [
                    'ac_code' => $detail->debit_gl->gl_code ?? '',
                    'ac_name' => $detail->debit_gl->name ?? '',
                    'reference' => $detail->reference ?? '',
                    'amount' => $amountParts[0],
                    'decimals' => $amountParts[1] ?? '00',
                ];
            }
        }

        if ($payment) {
            if ($payment->is_print_voucher === 1) {
                $if_copy = true;
            } else {
                $if_copy = false;
                $payment->is_print_voucher = 1;
                $payment->update();
            }
        } else {
            return redirect()->back();
        }

        function convertAmountToWords($amount)
        {
            $numberToWords = new NumberToWords();
            $numberTransformer = $numberToWords->getNumberTransformer('en');
            return $numberTransformer->toWords($amount);
        }

        if ($payment) {
            // $amount = $payment->paid_amount;
            $amountInWords = convertAmountToWords($amount);

            if ($payment->payment_method == 2) {
                $payment_method = 'Fund Transfer';
            } else if ($payment->payment_method == 3) {
                $payment_method = 'Cheque';
            } else {
                $payment_method = '';
            }
        }
        $data = [];

        if ($payment) {
            $total = $payment->payment_amount ?? 0;
            $amountParts = explode('.', number_format($total, 2, '.', ''));
            $data = [
                'payee' => $payee,
                'address' => $address,
                'contact' => $contact_no,
                'date' => $payment->approved_at,
                'voucher_no' => $payment->voucher_no,
                'bank_name' => $payment->bank?->bank_name,
                'bank_account_no' => $payment->bank_account?->account_no,
                'bank_account_name' => $payment->bank_account?->account_name,
                'branch' => $branch,
                'payment_method' => $payment_method,
                'cheque_no' => $payment->payment_method == 3 ? $payment->cheque->cheque_no : '',
                'ac_code' => $payment->ref_no,
                'description' => $payment->description,
                'details' => $details,
                'total' => $amountParts[0],
                'total_decimal' => $amountParts[1] ?? '00',
                'grandTotal' => $payment->amount,
                'amountInWords' => $amountInWords,
                'if_copy' => $if_copy,
                'name' => '',
                'nic_no' => '199900000000',
            ];
        }
        // dd($data);
        return view('finance::print_voucher', compact('data'));
    }
}
