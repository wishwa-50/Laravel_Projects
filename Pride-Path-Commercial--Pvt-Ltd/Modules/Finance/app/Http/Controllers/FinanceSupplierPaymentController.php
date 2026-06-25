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
use Modules\Finance\app\Http\Requests\SupplierPaymentRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceGoodsReceivedNoteHeader;
use Modules\Finance\app\Models\FinanceOtherPayment;
use Modules\Finance\app\Models\FinanceSupplier;
use Modules\Finance\app\Models\FinanceSupplierAdvancePayment;
use Modules\Finance\app\Models\FinanceSupplierPayment;
use Modules\Finance\app\Models\FinanceSupplierPaymentDetail;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use stdClass;
use Yajra\DataTables\DataTables;

class FinanceSupplierPaymentController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-supplier_payment-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-supplier_payment-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-supplier_payment-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-supplier_payment-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-supplier_payment-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-supplier_payment-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceSupplierPayment::with('details', 'supplier', 'bank', 'bank_account', 'branch', 'cheque');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($data) {
                        return $data->branch->name ?? '';
                    })
                    ->addColumn('payment_method', function ($data) {
                        if ($data->payment_method == 1) {
                            return 'Cash';
                        } elseif ($data->payment_method == 2) {
                            return 'Fund Transfer';
                        } elseif ($data->payment_method == 3) {
                            return 'Cheque';
                        }
                    })
                    ->addColumn('bank', function ($data) {
                        return $data->bank->bank_name ?? '-';
                    })
                    ->addColumn('bank_account', function ($data) {
                        return $data->bank_account->account_name ?? '-';
                    })
                    ->addColumn('supplier', function ($data) {
                        return $data->supplier->name ?? '-';
                    })
                    ->addColumn('approved_by', function ($data) {
                        if ($data->approve_status === 1) {
                            return $data->approved_user->name ?? '-';
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_user->name ?? '-';
                        } elseif ($data->approve_status === 2) {
                            return $data->return->returned_user->name ?? '-';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('approved_date', function ($data) {
                        if ($data->approve_status === 1) {
                            return $data->approved_date;
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_date;
                        } elseif ($data->approve_status === 2) {
                            return $data->return->created_at;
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
                        } elseif ($item->approve_status === 2) {
                            return '<span class="badge bg-danger">Returned</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-supplier_payment-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-supplier_payment-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-supplier_payment-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.supplier_payment.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-supplier_payment-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-supplier_payment-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $banks = Bank::whereHas('bank_accounts')->get();
            $bank_accounts = BankAccount::where('branch_id', Auth::user()->branch_id)->get();
            $suppliers = FinanceSupplier::where('type', 'trade')->get();
            $cheques = ChequeBookRegistry::all();
            $voucher_no = FinanceSupplierPayment::generateVoucherNo();
            return view('finance::supplier_payment', compact('branches', 'banks', 'bank_accounts', 'suppliers', 'cheques', 'voucher_no'));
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
    public function store(SupplierPaymentRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no =  FinanceGlTransaction::maxReferenceNo() + 1;

            $grn_ids = $request->selectedGrns;

            $supplier_payment = new FinanceSupplierPayment();
            $supplier_payment->voucher_no = $request->voucher_no;
            $supplier_payment->branch_id = $request->branch_id ?? Auth::user()->branch_id;
            $supplier_payment->bank_id = $request->bank_id;
            $supplier_payment->bank_account_id = $request->bank_account_id;
            $supplier_payment->supplier_id = $request->supplier_id;
            $supplier_payment->payment_method = $request->payment_method;
            $supplier_payment->cheque_id = $request->cheque_id;
            $supplier_payment->cheque_print_name = $request->cheque_print_name;
            $supplier_payment->fund_transfer_to = $request->fund_transfer_to;
            $supplier_payment->advance_amount = $request->total_advance_amount;
            $supplier_payment->due_amount = $request->total_due_amount;
            $supplier_payment->balance_amount = $request->total_balance;
            $supplier_payment->paid_amount = $request->sum_of_paid_amount;
            $supplier_payment->is_cash_cheque = $request->is_cash_cheque ?? 0;
            $supplier_payment->is_print_ac_payee = $request->is_print_ac_payee ?? 0;
            $supplier_payment->ref_no = $ref_no;
            $supplier_payment->description = $request->description;
            $supplier_payment->created_by = Auth::user()->id;
            $supplier_payment->created_date = now()->format('Y-m-d H:i:s');
            $supplier_payment->save();

            $glArray = [];
            foreach ($grn_ids as $key => $grn_id) {
                if ($request->paid_amount[$key] > 0) {
                    $grn = FinanceGoodsReceivedNoteHeader::find($grn_id);
                    $supplier_payment_detail = new FinanceSupplierPaymentDetail();
                    $supplier_payment_detail->payment_id = $supplier_payment->id;
                    $supplier_payment_detail->grn_id = $grn->id;
                    $supplier_payment_detail->due_amount = $grn->total_amount;
                    $supplier_payment_detail->paid_amount = $request->paid_amount[$key];
                    $supplier_payment_detail->balance_amount = $request->balance_amount[$key];
                    // $supplier_payment_detail->description = $request->description[$key];
                    $supplier_payment_detail->save();
                }
            }

            if ($request->total_paid > 0) {

                $glArray[] = [
                    [
                        'gl_account_id' => $supplier_payment->supplier->gl_id,
                        'transaction_type' => 'DR',
                        'amount' => $request->total_paid,
                        'branch_id' => $supplier_payment->branch_id,
                    ],
                    [
                        'gl_account_id' => $request->gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->total_paid,
                        'branch_id' => Auth::user()->branch_id,
                    ]
                ];

                foreach ($glArray as $glGroup) {
                    foreach ($glGroup as $gl) {
                        $gl_transaction = $this->storeGlTransaction(
                            $gl['gl_account_id'],
                            $gl['branch_id'],
                            $supplier_payment->ref_no,
                            $supplier_payment->description,
                            $gl['transaction_type'],
                            'SPP',
                            $gl['amount'],
                            ''
                        );

                        if (!$gl_transaction['success']) {
                            return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                        }

                        /* Start Inter Bank Transaction */
                        $from_branch = Auth::user()->branch_id;
                        $to_branch = $supplier_payment->branch_id;
                        $description = $supplier_payment->description;
                        if ($from_branch != $to_branch) {
                            $from_branch_transaction_type = $gl['transaction_type'];
                            $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $supplier_payment->ref_no, $description, 'SPPIT', $gl['amount']);

                            if (!$interBranchGlTransaction['success']) {
                                return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                            }
                        }
                        /* End Inter Bank Transaction */
                    }
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Created Supplier Payment', 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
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
    public function update(SupplierPaymentRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $supplier_payment = FinanceSupplierPayment::find($id);
            $supplier_payment->update([
                'bank_id' => $request->bank_id,
                'bank_account_id' => $request->bank_account_id,
                'supplier_id' => $request->supplier_id,
                'payment_method' => $request->payment_method,
                'cheque_id' => $request->cheque_id,
                'cheque_print_name' => $request->cheque_print_name,
                'fund_transfer_to' => $request->fund_transfer_to,
                'advance_amount' => $request->total_advance_amount,
                'due_amount' => $request->total_due_amount,
                'balance_amount' => $request->total_balance,
                'paid_amount' => $request->sum_of_paid_amount,
                'is_cash_cheque' => $request->is_cash_cheque ?? 0,
                'is_print_ac_payee' => $request->is_print_ac_payee ?? 0,
                'description' => $request->description,
                'updated_by' => Auth::user()->id,
                'updated_date' => now()->format('Y-m-d H:i:s'),
            ]);

            $grn_ids = $request->selectedGrns;

            $glArray = [];
            if ($grn_ids) {
                $supplier_payment_detail = FinanceSupplierPaymentDetail::where('payment_id', $supplier_payment->id)->delete();

                foreach ($grn_ids as $key => $grn_id) {
                    if ($request->paid_amount[$key] > 0) {
                        $grn = FinanceGoodsReceivedNoteHeader::find($grn_id);
                        $supplier_payment_detail = new FinanceSupplierPaymentDetail();
                        $supplier_payment_detail->payment_id = $supplier_payment->id;
                        $supplier_payment_detail->grn_id = $grn->id;
                        $supplier_payment_detail->due_amount = $grn->total_amount;
                        $supplier_payment_detail->paid_amount = $request->paid_amount[$key];
                        $supplier_payment_detail->balance_amount = $request->balance_amount[$key];
                        // $supplier_payment_detail->description = $request->description[$key];
                        $supplier_payment_detail->save();
                    }
                }
            }

            $gl_transaction = $this->deleteGlTransaction($supplier_payment->ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            if ($request->total_paid > 0) {

                $glArray[] = [
                    [
                        'gl_account_id' => $supplier_payment->supplier->gl_id,
                        'transaction_type' => 'DR',
                        'amount' => $request->total_paid,
                        'branch_id' => $supplier_payment->branch_id,
                    ],
                    [
                        'gl_account_id' => $request->gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->total_paid,
                        'branch_id' => Auth::user()->branch_id,
                    ]
                ];

                foreach ($glArray as $glGroup) {
                    foreach ($glGroup as $gl) {
                        $gl_transaction = $this->storeGlTransaction(
                            $gl['gl_account_id'],
                            $gl['branch_id'],
                            $supplier_payment->ref_no,
                            $supplier_payment->description,
                            $gl['transaction_type'],
                            'SPP',
                            $gl['amount'],
                            ''
                        );

                        if (!$gl_transaction['success']) {
                            return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                        }

                        /* Start Inter Bank Transaction */
                        $from_branch = Auth::user()->branch_id;
                        $to_branch = $supplier_payment->branch_id;
                        $description = $supplier_payment->description;
                        if ($from_branch != $to_branch) {
                            $from_branch_transaction_type = $gl['transaction_type'];
                            $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $supplier_payment->ref_no, $description, 'SPPIT', $gl['amount']);

                            if (!$interBranchGlTransaction['success']) {
                                return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                            }
                        }
                        /* End Inter Bank Transaction */
                    }
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Supplier Payment', 'status' => true]);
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
            $supplier_payment = FinanceSupplierPayment::find($id);
            $supplier_payment->deleted_by = Auth::user()->id;
            $supplier_payment->save();

            $supplier_payment->details()->delete();
            $supplier_payment->delete();

            $this->deleteGlTransaction($supplier_payment->ref_no);

            if ($supplier_payment) {
                return response()->json(['message' => 'Successfully Deleted Supplier Payment', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve(Request $request, $id)
    {
        try {
            $supplier_payment = FinanceSupplierPayment::find($id);
            $supplier_payment->approve_status = 1;
            $supplier_payment->approve_comment = $request->reason;
            $supplier_payment->approved_by = Auth::user()->id;
            $supplier_payment->approved_date = now();
            $supplier_payment->save();

            foreach ($supplier_payment->details as $detail) {
                $grn = $detail->grn;
                $grn->is_paid = $detail->balance_amount > 0 ? 0 : 1;
                $grn->paid_amount = $grn->paid_amount + $detail->paid_amount;
                $grn->save();
            }

            $this->approveOrRejectGlTransaction($supplier_payment->ref_no, 1);

            return response()->json(['message' => 'Successfully Approved Supplier Payment', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        try {
            $supplier_payment = FinanceSupplierPayment::find($id);
            $supplier_payment->approve_status = 0;
            $supplier_payment->approve_comment = $request->reason;
            $supplier_payment->rejected_by = Auth::user()->id;
            $supplier_payment->rejected_date = now();
            $supplier_payment->save();

            $this->approveOrRejectGlTransaction($supplier_payment->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Supplier Payment', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getSupplierOutstanding(Request $request)
    {
        try {
            $supplier_id = $request->supplier_id;
            $branch_id = $request->branch_id;

            $supplier = FinanceSupplier::find($supplier_id);
            $branch_id = $request->branch_id ?? Auth::user()->branch_id;
            $amount = 0;
            if ($supplier) {
                $gl_id = $supplier->gl_id;
                $grns = FinanceGoodsReceivedNoteHeader::where([['supplier_id', $supplier_id], ['gl_id', $gl_id], ['approve_status', 1], ['is_paid', 0]])
                    ->when(($branch_id), function ($query) use ($branch_id) {
                        $query->where('branch_id', $branch_id);
                    });
                $total_amount = $grns->sum('total_amount');
                $paid_amount = $grns->sum('paid_amount');
                $amount = $total_amount - $paid_amount;
            }

            $adavnce_payment = FinanceSupplierAdvancePayment::where('supplier_id', $supplier_id)
                ->when(($branch_id), function ($query) use ($branch_id) {
                    $query->where('branch_id', $branch_id);
                })
                ->where('approve_status', 1)
                ->where('remaining_balance', '>', 0)
                ->sum('remaining_balance');
            $dataObject = new stdClass();
            $dataObject->amount = $amount;
            $dataObject->amount_text = number_format($amount, 2);
            $dataObject->advance_payment = $adavnce_payment;
            return response()->json($dataObject);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getSupplierOutstandingInvoices(Request $request)
    {
        try {
            $supplier_id = $request->supplier_id;

            $supplier = FinanceSupplier::find($supplier_id);
            $amount = 0;
            if ($supplier) {
                $gl_id = $supplier->gl_id;
                $data = FinanceGoodsReceivedNoteHeader::with(['return_note', 'payment_details.payment.details'])->where([['supplier_id', $supplier_id], ['gl_id', $gl_id], ['approve_status', 1], ['is_paid', 0]])
                    ->when($request->branch_id, function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id);
                    });
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('check_box', function ($item) {
                    $checkBox = '';
                    $checkBox .= '<div class="form-check">';
                    $checkBox .= '<input class="form-check-input fs-15 checkAll" ';
                    $checkBox .= 'type="checkbox" " value="' . $item->id . '" name="selectedGrns[]" data-amount="' . ($item->total_amount - ($item->paid_amount ?? 0)) . '" data-return_amount="' . ($item->return_note->total_amount ?? 0) . '">';
                    $checkBox .= '</div>';
                    return $checkBox;
                })
                ->addColumn('supplier', function ($data) {
                    return $data->supplier->name ?? '';
                })
                ->addColumn('due_amount', function ($data) use ($supplier_id) {
                    $gross_amount = $data->total_amount - ($data->paid_amount ?? 0);
                    $return_amount = $data->return_note->total_amount ?? 0;
                    $not_approved_payment = $data->payment_details
                        ->filter(function ($payment_detail) use ($supplier_id, $data) {
                            return is_null($payment_detail->payment->approve_status)
                                && $payment_detail->payment->supplier_id == $supplier_id
                                && $payment_detail->grn_id == $data->id;
                        })
                        ->flatMap(function ($payment_detail) {
                            return $payment_detail->payment->details;
                        })
                        ->filter(function ($detail) use ($data) {
                            return $detail->grn_id == $data->id;
                        })
                        ->sum('paid_amount');
                    return $gross_amount - $return_amount - $not_approved_payment;
                })
                ->addColumn('paid_amount', function ($data) {
                    return '<input type="text" class="form-control form-control-sm paid_amount" value="" data-id="' . $data->id . '" data-amount="' . ($data->total_amount - ($data->paid_amount ?? 0)) . '" data-return_amount="' . ($data->return_note->total_amount ?? 0) . '" name="paid_amount[]" disabled>';
                })
                ->addColumn('balance_amount', function ($data) use ($supplier_id) {
                    $not_approved_payment = $data->payment_details
                        ->filter(function ($payment_detail) use ($supplier_id, $data) {
                            return is_null($payment_detail->payment->approve_status)
                                && $payment_detail->payment->supplier_id == $supplier_id
                                && $payment_detail->grn_id == $data->id;
                        })
                        ->flatMap(function ($payment_detail) {
                            return $payment_detail->payment->details;
                        })
                        ->filter(function ($detail) use ($data) {
                            return $detail->grn_id == $data->id;
                        })
                        ->sum('paid_amount');
                    $due_amount = ($data->total_amount - ($data->paid_amount ?? 0) - $not_approved_payment) - ($data->return_note->total_amount ?? 0);
                    return '<input class="form-control form-control-sm balance_amount" data-id="' . $data->id . '" data-due="' . $due_amount . '" value="' . $due_amount . '" name="balance_amount[]" disabled readonly>';
                })
                ->rawColumns(['check_box', 'paid_amount', 'balance_amount'])
                ->make(true);
            return response()->json($dataObject);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getSupplierPaymentDetails(Request $request)
    {
        try {
            $payment_id = $request->payment_id;

            if ($payment_id) {
                $data = FinanceSupplierPaymentDetail::with('grn', 'payment.supplier', 'payment.branch')->where('payment_id', $payment_id);
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('check_box', function ($item) {
                    $checkBox = '';
                    $checkBox .= '<div class="form-check">';
                    $checkBox .= '<input class="form-check-input fs-15" ';
                    $checkBox .= 'type="checkbox" " value="1" checked>';
                    $checkBox .= '</div>';
                    return $checkBox;
                })
                ->addColumn('id', function ($data) {
                    return $data->grn->id;
                })
                ->addColumn('supplier', function ($data) {
                    return $data->payment->supplier->name ?? '';
                })
                ->addColumn('grn_no', function ($data) {
                    return $data->grn->grn_no;
                })
                ->addColumn('bill_no', function ($data) {
                    return $data->grn->bill_no;
                })
                ->addColumn('due_amount', function ($data) {
                    return $data->due_amount;
                })
                ->addColumn('paid_amount', function ($data) {
                    return $data->paid_amount;
                })
                ->addColumn('balance_amount', function ($data) {
                    return $data->balance_amount;
                })
                ->rawColumns(['check_box'])
                ->make(true);
            return response()->json($dataObject);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getSupplierPaymentHistory(Request $request)
    {
        try {
            $supplier_id = $request->supplier_id;
            $branch_id = $request->branch_id;

            $supplier_payment = FinanceSupplierPayment::with('supplier', 'bank', 'bank_account', 'branch', 'cheque')->where([['supplier_id', $supplier_id], ['branch_id', $branch_id]]);
            $supplier_advance_payment = FinanceSupplierAdvancePayment::with('supplier', 'bank', 'bank_account', 'branch', 'cheque')->where([['supplier_id', $supplier_id], ['branch_id', $branch_id]]);

            $data = $supplier_payment->union($supplier_advance_payment)->latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('branch', function ($data) {
                    return $data->branch->name ?? '';
                })
                ->addColumn('bank', function ($data) {
                    return $data->bank->bank_name ?? '';
                })
                ->addColumn('bank_account', function ($data) {
                    return $data->bank_account->account_name ?? '';
                })
                ->addColumn('supplier', function ($data) {
                    return $data->supplier->name ?? '';
                })
                ->addColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d H:i:s') ?? '';
                })
                ->addColumn('approved_by', function ($data) {
                    if ($data->approve_status === 1) {
                        return $data->approved_user->name ?? '';
                    } elseif ($data->approve_status === 0) {
                        return $data->rejected_user->name ?? '';
                    } elseif ($data->approve_status === 2) {
                        return $data->return->returned_user->name ?? '';
                    } else {
                        return '';
                    }
                })
                ->addColumn('approved_date', function ($data) {
                    if ($data->approve_status === 1) {
                        return $data->approved_date;
                    } elseif ($data->approve_status === 0) {
                        return $data->rejected_date;
                    } elseif ($data->approve_status === 2) {
                        return $data->return->created_at;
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
                    } elseif ($item->approve_status === 2) {
                        return '<span class="badge bg-danger">Returned</span>';
                    } else {
                        return '<span class="badge bg-info">???</span>';
                    }
                })
                ->addColumn('action', function ($data) {
                    $buttons = '';
                    if (auth()->user()->can('finance-finance-supplier_payment-view')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                    }
                    if ($data->approve_status === null) {
                        if (auth()->user()->can('finance-finance-supplier_payment-edit')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        }
                        if (auth()->user()->can('finance-finance-supplier_payment-delete')) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.supplier_payment.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-supplier_payment-approve')) {
                            $buttons .= ' <button class="btn btn-outline-success btn-xs btn-approve" data-id=\'' . $data['id'] . '\'>Approve</button> ';
                        }
                        if (auth()->user()->can('finance-finance-supplier_payment-reject')) {
                            $buttons .= ' <button class="btn btn-outline-danger btn-xs btn-reject" data-id=\'' . $data['id'] . '\'>Reject</button> ';
                        }
                    }
                    return $buttons;
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
