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
use Modules\Finance\app\Http\Requests\SupplierAdvancePaymentRequest;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceGoodsReceivedNoteHeader;
use Modules\Finance\app\Models\FinanceSupplier;
use Modules\Finance\app\Models\FinanceSupplierAdvancePayment;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\DataTables;

class FinanceSupplierAdvancePaymentController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-supplier_advance_payment-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-supplier_advance_payment-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-supplier_advance_payment-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-supplier_advance_payment-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-supplier_advance_payment-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-supplier_advance_payment-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceSupplierAdvancePayment::with('supplier', 'bank', 'bank_account', 'branch', 'cheque');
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
                        if (auth()->user()->can('finance-finance-supplier_advance_payment-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-supplier_advance_payment-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-supplier_advance_payment-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.supplier_advance_payment.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-supplier_advance_payment-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-supplier_advance_payment-reject')) {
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
            // $bank_accounts = BankAccount::where('branch_id', Auth::user()->branch_id)->get();
            $bank_accounts = BankAccount::all();
            $suppliers = FinanceSupplier::where('type', 'trade')->get();
            $cheques = ChequeBookRegistry::all();
            $voucher_no = FinanceSupplierAdvancePayment::generateVoucherNo();
            return view('finance::supplier_advance_payment', compact('branches', 'banks', 'bank_accounts', 'suppliers', 'cheques', 'voucher_no'));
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
    public function store(SupplierAdvancePaymentRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no =  FinanceGlTransaction::maxReferenceNo() + 1;

            $supplier_advance_payment = new FinanceSupplierAdvancePayment();
            $supplier_advance_payment->voucher_no = $request->voucher_no;
            $supplier_advance_payment->branch_id = $request->branch_id ?? Auth::user()->branch_id;
            $supplier_advance_payment->bank_id = $request->bank_id;
            $supplier_advance_payment->bank_account_id = $request->bank_account_id;
            $supplier_advance_payment->supplier_id = $request->supplier_id;
            $supplier_advance_payment->payment_method = $request->payment_method;
            $supplier_advance_payment->cheque_id = $request->cheque_id;
            $supplier_advance_payment->cheque_print_name = $request->cheque_print_name;
            $supplier_advance_payment->fund_transfer_to = $request->fund_transfer_to;
            $supplier_advance_payment->amount = $request->amount;
            $supplier_advance_payment->remaining_balance = $request->amount;
            $supplier_advance_payment->is_cash_cheque_print = $request->is_cash_cheque_print ?? 0;
            $supplier_advance_payment->is_print_ac_payee = $request->is_print_ac_payee ?? 0;
            $supplier_advance_payment->ref_no = $ref_no;
            $supplier_advance_payment->description = $request->description;
            $supplier_advance_payment->created_by = Auth::user()->id;
            $supplier_advance_payment->created_date = now()->format('Y-m-d H:i:s');
            $supplier_advance_payment->save();

            $gl_transaction = $this->storeGlTransaction(
                $supplier_advance_payment->supplier->gl_id,
                $supplier_advance_payment->branch_id,
                $ref_no,
                $supplier_advance_payment->description,
                'DR',
                'SAP',
                $supplier_advance_payment->amount,
                $supplier_advance_payment->cheque->cheque_no ?? ''
            );

            if (!$supplier_advance_payment->bank_account->branch_id) {
                return response()->json(['message' => 'No Branch Assigned to Bank Account', 'status' => false], 500);
            }

            $gl_transaction = $this->storeGlTransaction(
                $supplier_advance_payment->bank_account->gl_id,
                $supplier_advance_payment->bank_account->branch_id,
                $ref_no,
                $supplier_advance_payment->description,
                'CR',
                'SAP',
                $supplier_advance_payment->amount,
                $supplier_advance_payment->cheque->cheque_no ?? ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            /* Inter Bank Transaction */
            $from_branch = $supplier_advance_payment->branch_id;
            $to_branch = $supplier_advance_payment->bank_account->branch_id;
            $description = $supplier_advance_payment->description;
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'CR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'SAPIT', $supplier_advance_payment->amount);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }
            /* ********************** */

            DB::commit();
            return response()->json(['message' => 'Successfully Created Supplier Advance Payment', 'status' => true]);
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
    public function update(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $supplier_advance_payment = FinanceSupplierAdvancePayment::find($id);
            $supplier_advance_payment->update([
                'bank_id' => $request->bank_id,
                'bank_account_id' => $request->bank_account_id,
                'supplier_id' => $request->supplier_id,
                'payment_method' => $request->payment_method,
                'cheque_id' => $request->cheque_id,
                'cheque_print_name' => $request->cheque_print_name,
                'fund_transfer_to' => $request->fund_transfer_to,
                'amount' => $request->amount,
                'remaining_balance' => $request->amount,
                'is_cash_cheque_print' => $request->is_cash_cheque_print ?? 0,
                'is_print_ac_payee' => $request->is_print_ac_payee ?? 0,
                'description' => $request->description,
                'updated_by' => Auth::user()->id,
                'updated_date' => now()->format('Y-m-d H:i:s'),
            ]);

            $ref_no = $supplier_advance_payment->ref_no;
            $gl_transaction = $this->deleteGlTransaction($ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }
            
            $gl_transaction = $this->storeGlTransaction(
                $supplier_advance_payment->supplier->gl_id,
                $supplier_advance_payment->branch_id,
                $ref_no,
                $supplier_advance_payment->description,
                'DR',
                'SAP',
                $supplier_advance_payment->amount,
                $supplier_advance_payment->cheque->cheque_no ?? ''
            );

            if (!$supplier_advance_payment->bank_account->branch_id) {
                return response()->json(['message' => 'No Branch Assigned to Bank Account', 'status' => false], 500);
            }

            $gl_transaction = $this->storeGlTransaction(
                $supplier_advance_payment->bank_account->gl_id,
                $supplier_advance_payment->bank_account->branch_id,
                $ref_no,
                $supplier_advance_payment->description,
                'CR',
                'SAP',
                $supplier_advance_payment->amount,
                $supplier_advance_payment->cheque->cheque_no ?? ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            /* Inter Bank Transaction */
            $from_branch = $supplier_advance_payment->branch_id;
            $to_branch = $supplier_advance_payment->bank_account->branch_id;
            $description = $supplier_advance_payment->description;
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'CR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'SAPIT', $supplier_advance_payment->amount);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }
            /* ********************** */

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Supplier Advance Payment', 'status' => true]);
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
            $supplier_advance_payment = FinanceSupplierAdvancePayment::find($id);
            $supplier_advance_payment->deleted_by = Auth::user()->id;
            $supplier_advance_payment->save();
            $supplier_advance_payment->delete();

            $this->deleteGlTransaction($supplier_advance_payment->ref_no);

            if ($supplier_advance_payment) {
                return response()->json(['message' => 'Successfully Deleted Supplier Advance Payment', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve($id)
    {
        DB::beginTransaction();
        try {
            $supplier_advance_payment = FinanceSupplierAdvancePayment::find($id);
            $supplier_advance_payment->approve_status = 1;
            $supplier_advance_payment->approved_by = Auth::user()->id;
            $supplier_advance_payment->approved_date = now();
            $supplier_advance_payment->save();


            $this->approveOrRejectGlTransaction($supplier_advance_payment->ref_no, 1);
            DB::commit();
            return response()->json(['message' => 'Successfully Approved Supplier Advance Payment', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject($id)
    {
        try {
            $supplier_advance_payment = FinanceSupplierAdvancePayment::find($id);
            $supplier_advance_payment->approve_status = 0;
            $supplier_advance_payment->rejected_by = Auth::user()->id;
            $supplier_advance_payment->rejected_date = now();
            $supplier_advance_payment->save();

            $this->approveOrRejectGlTransaction($supplier_advance_payment->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Supplier Advance Payment', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
