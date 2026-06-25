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
use Modules\Admin\app\Models\BankBranch;
use Modules\Finance\app\Http\Requests\BankTransferRequest;
use Modules\Finance\app\Models\FinanceBankTransfer;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\DataTables;

class FinanceBankTransferController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-bank_transfer-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-bank_transfer-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-bank_transfer-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-bank_transfer-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-bank_transfer-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-bank_transfer-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceBankTransfer::with('from_bank', 'to_bank', 'from_bank_account', 'to_bank_account', 'bank_branch');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('approved_by', function ($data) {
                        return $data->approved_user->name ?? '';
                    })
                    ->addColumn('status', function ($item) {
                        if ($item->approve_status == null) {
                            return '<span class="badge bg-warning">Pending</span>';
                        } elseif ($item->approve_status) {
                            return '<span class="badge bg-success">Approved</span>';
                        } elseif (!$item->approve_status) {
                            return '<span class="badge bg-danger">Rejected</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-bank_transfer-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status == null) {
                            if (auth()->user()->can('finance-finance-bank_transfer-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-bank_transfer-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.bank_transfer.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-bank_transfer-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-bank_transfer-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $banks = Bank::whereHas('bank_accounts')->get();
            $bank_accounts = BankAccount::all();
            $from_bank_account = BankAccount::where('branch_id', Auth::user()->branch_id)->get();
            $bank_branches = BankBranch::all();
            return view('finance::bank_transfer', compact('banks', 'bank_accounts', 'from_bank_account', 'bank_branches'));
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
    public function store(BankTransferRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no =  FinanceGlTransaction::maxReferenceNo() + 1;

            $from_bank_id = BankAccount::find($request->from_bank_account_id)->bank;

            $bank_transfer = new FinanceBankTransfer();
            $bank_transfer->branch_id = Auth::user()->branch_id;
            $bank_transfer->from_bank_id = $from_bank_id;
            $bank_transfer->from_bank_account_id = $request->from_bank_account_id;
            $bank_transfer->to_bank_id = $request->to_bank_id;
            $bank_transfer->to_bank_account_id = $request->to_bank_account_id;
            $bank_transfer->bank_branch_id = $request->bank_branch_id;
            $bank_transfer->amount = $request->amount;
            $bank_transfer->description = str_replace("'", "", $request->description);
            $bank_transfer->reference = $request->reference;
            $bank_transfer->ref_no = $ref_no;
            $bank_transfer->created_by = Auth::user()->id;
            $bank_transfer->created_date = now()->format('Y-m-d H:i:s');
            $bank_transfer->save();

            if (!$bank_transfer->from_bank_account->branch_id) {
                return response()->json(['message' => 'No Branch Assigned to From Bank Account', 'status' => false], 500);
            }

            if (!$bank_transfer->to_bank_account->branch_id) {
                return response()->json(['message' => 'No Branch Assigned to To Bank Account', 'status' => false], 500);
            }

            $gl_transaction = $this->storeGlTransaction(
                $bank_transfer->from_bank_account->gl_id,
                $bank_transfer->from_bank_account->branch_id,
                $ref_no,
                str_replace("'", "", $request->description),
                'CR',
                'BNT',
                $request->amount,
                ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $gl_transaction = $this->storeGlTransaction(
                $bank_transfer->to_bank_account->gl_id,
                $bank_transfer->to_bank_account->branch_id,
                $ref_no,
                str_replace("'", "", $request->description),
                'DR',
                'BNT',
                $request->amount,
                ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            /* Inter Bank Transaction */
            $from_branch = $bank_transfer->from_bank_account->branch_id;
            $to_branch = $bank_transfer->to_bank_account->branch_id;
            $description = $bank_transfer->description;
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'DR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'BNTIT', $request->amount);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }
            /* ********************** */

            DB::commit();
            return response()->json(['message' => 'Successfully Created Bank Transfer', 'status' => true]);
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
    public function update(BankTransferRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $bank_transfer = FinanceBankTransfer::find($id);
            $bank_transfer->update([
                'from_bank_id' => $request->from_bank_id,
                'from_bank_account_id' => $request->from_bank_account_id,
                'to_bank_id' => $request->to_bank_id,
                'to_bank_account_id' => $request->to_bank_account_id,
                'bank_branch_id' => $request->bank_branch_id,
                'amount' => $request->amount,
                'description' => str_replace("'", "", $request->description),
                'updated_by' => Auth::user()->id,
                'updated_date' => now()->format('Y-m-d H:i:s'),
            ]);
            $ref_no = $bank_transfer->ref_no;
            $gl_transaction = $this->deleteGlTransaction($ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }
            
            $gl_transaction = $this->storeGlTransaction(
                $bank_transfer->from_bank_account->gl_id,
                $bank_transfer->from_bank_account->branch_id,
                $ref_no,
                str_replace("'", "", $request->description),
                'CR',
                'BNT',
                $request->amount,
                ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $gl_transaction = $this->storeGlTransaction(
                $bank_transfer->to_bank_account->gl_id,
                $bank_transfer->to_bank_account->branch_id,
                $ref_no,
                str_replace("'", "", $request->description),
                'DR',
                'BNT',
                $request->amount,
                ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            /* Inter Bank Transaction */
            $from_branch = $bank_transfer->from_bank_account->branch_id;
            $to_branch = $bank_transfer->to_bank_account->branch_id;
            $description = $bank_transfer->description;
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'DR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'BNTIT', $request->amount);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }
            /* ********************** */

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Bank Transfer', 'status' => true]);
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
            $bank_transfer = FinanceBankTransfer::find($id);
            $bank_transfer->deleted_by = Auth::user()->id;
            $bank_transfer->save();
            $bank_transfer->delete();

            $this->deleteGlTransaction($bank_transfer->ref_no);

            if ($bank_transfer) {
                return response()->json(['message' => 'Successfully Deleted Bank Transfer', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function approve($id)
    {
        try {
            $bank_transfer = FinanceBankTransfer::find($id);
            $bank_transfer->approve_status = 1;
            $bank_transfer->approved_by = Auth::user()->id;
            $bank_transfer->approved_date = now();
            $bank_transfer->save();

            $this->approveOrRejectGlTransaction($bank_transfer->ref_no, 1);

            return response()->json(['message' => 'Successfully Approved Bank Transfer', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject($id)
    {
        try {
            $bank_transfer = FinanceBankTransfer::find($id);
            $bank_transfer->approve_status = 0;
            $bank_transfer->rejected_by = Auth::user()->id;
            $bank_transfer->rejected_date = now();
            $bank_transfer->save();

            $this->approveOrRejectGlTransaction($bank_transfer->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Bank Transfer', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
