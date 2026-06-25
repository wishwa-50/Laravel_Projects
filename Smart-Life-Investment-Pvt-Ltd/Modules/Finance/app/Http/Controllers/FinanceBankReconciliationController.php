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
use Modules\Finance\app\Http\Requests\BankReconciliationRequest;
use Modules\Finance\app\Models\FinanceBankNonReconciliationId;
use Modules\Finance\app\Models\FinanceBankReconciliation;
use Modules\Finance\app\Models\FinanceBankReconciliationId;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceGlTransactionCategories;
use Modules\Finance\app\Models\FinanceGlTransactionCategory;
use Modules\Finance\app\Models\FinancePettyCashPayment;
use Yajra\DataTables\DataTables;

class FinanceBankReconciliationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-bank_reconciliation-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-bank_reconciliation-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-bank_reconciliation-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-bank_reconciliation-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceBankReconciliation::with('bank', 'bank_account', 'branch');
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
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-bank_reconciliation-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-bank_reconciliation-edit')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        }
                        if (auth()->user()->can('finance-finance-bank_reconciliation-delete')) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.bank_reconciliation.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $banks = Bank::all();
            $bank_accounts = BankAccount::all();
            return view('finance::bank_reconciliation', compact('banks', 'bank_accounts'));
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
    public function store(BankReconciliationRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            // $selectedTransactionIdsStr = implode(", ", $request->selectedTransaction);

            $bank_reconciliation = new FinanceBankReconciliation();
            $bank_reconciliation->branch_id = Auth::user()->branch_id;
            $bank_reconciliation->bank_id = $request->bank_id;
            $bank_reconciliation->bank_account_id = $request->bank_account_id;
            // $bank_reconciliation->from_date = $request->from_date;
            $bank_reconciliation->to_date = $request->to_date;
            $bank_reconciliation->ledger_balance = $request->ledger_balance;
            $bank_reconciliation->system_bank_balance = $request->system_bank_balance;
            $bank_reconciliation->statement_balance =  $request->statement_balance;
            $bank_reconciliation->difference =  $request->difference;
            $bank_reconciliation->previous_reconcilied =  $request->reconciled_amount;
            // $bank_reconciliation->gl_transaction_ids =  $selectedTransactionIdsStr;
            $bank_reconciliation->created_by = Auth::user()->id;
            $bank_reconciliation->save();

            $allTransactionIds = $request->allTransaction ?? [];
            $selectedTransactionIds = $request->selectedTransaction ?? [];

            $nonSelectedTransactions = array_diff($allTransactionIds, $selectedTransactionIds);

            foreach ($selectedTransactionIds as $transactionId) {
                FinanceBankReconciliationId::create([
                    'reconciliation_id' => $bank_reconciliation->id,
                    'gl_transaction_id' => $transactionId,
                ]);
            }

            foreach ($nonSelectedTransactions as $nonTransactionId) {
                FinanceBankNonReconciliationId::create([
                    'reconciliation_id' => $bank_reconciliation->id,
                    'gl_transaction_id' => $nonTransactionId,
                ]);
            }

            $glAccounts = FinanceGlTransaction::whereIn('id', $selectedTransactionIds)->update(['reconcilied' => 1]);

            DB::commit();
            return response()->json(['message' => 'Successfully Created Bank Reconciliation', 'status' => true]);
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
    public function update(BankReconciliationRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $bank_reconciliation = FinanceBankReconciliation::find($id);
            $bank_reconciliation->update([
                'bank_id' => $request->bank_id,
                'bank_account_id' => $request->bank_account_id,
                'from_date' => $request->from_date,
                'to_date' => $request->to_date,
                'system_bank_balance' => $request->system_bank_balance,
                'statement_balance' => $request->statement_balance,
                'difference' => $request->difference,
                'updated_by' => Auth::user()->id,
            ]);
            DB::commit();
            return response()->json(['message' => 'Successfully Updated Bank Reconciliation', 'status' => true]);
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
            $bank_reconciliation = FinanceBankReconciliation::find($id);
            $bank_reconciliation->deleted_by = Auth::user()->id;
            $bank_reconciliation->save();

            $gl_transation_ids = $bank_reconciliation->transactions()->pluck('gl_transaction_id')->toArray();
            FinanceGlTransaction::whereIn('id', $gl_transation_ids)->update(['reconcilied' => 0]);
            $bank_reconciliation->transactions()->delete();
            $bank_reconciliation->nonReconciledTransactions()->delete();

            $bank_reconciliation->delete();
            if ($bank_reconciliation) {
                return response()->json(['message' => 'Successfully Deleted Bank Reconciliation', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getReconciledBalance(Request $request)
    {
        $gl_id = BankAccount::findOrFail($request->id)->gl_id;
        $dr_amount = FinanceGlTransaction::where([['gl_id', $gl_id], ['transaction_date', '<=', $request->to_date], ['transaction_type', 'DR']])
            ->where(function ($q) {
                $q->where('status', 1)->where('reconcilied', 1);
            })->sum('transaction_amount');

        $cr_amount = FinanceGlTransaction::where([['gl_id', $gl_id], ['transaction_date', '<=', $request->to_date], ['transaction_type', 'CR']])
            ->where(function ($q) {
                $q->where('status', 1)->where('reconcilied', 1);
            })->sum('transaction_amount');
        $reconciled_amount = $dr_amount - $cr_amount;

        return response()->json(['reconciled_amount' => $reconciled_amount, 'status' => true], 200);
    }

    public function transactions(Request $request)
    {
        try {
            if ($request->ajax()) {
                $gl_id = BankAccount::find($request->id)->gl_id;
                $data = FinanceGlTransaction::with('gl_account', 'branch')
                    ->where('gl_id', $gl_id)
                    ->where('reconcilied', 0)
                    ->where('status', 1)
                    ->where('transaction_date', '<=', $request->to_date);

                return DataTables::of($data)
                    ->addColumn('check_box', function ($data) {
                        $checkBox = '';
                        $checkBox .= '<div class="form-check">';
                        $checkBox .= '<input class="form-check-input fs-15 checkAll" ';
                        $checkBox .= 'type="checkbox" " value="' . $data->id . '" name="selectedTransaction[]">';
                        $checkBox .= '</div>';
                        $checkBox .= '<input type="hidden" name="allTransaction[]" value="' . $data->id . '">';
                        return $checkBox;
                    })
                    ->addColumn('date', function ($data) {
                        return $data->transaction_date ?? '';
                    })
                    ->addColumn('description', function ($data) {
                        return $data->description ?? '';
                    })
                    ->addColumn('debit', function ($data) {
                        if ($data->transaction_type === 'DR') {
                            return $data->transaction_amount ?? '';
                        }
                    })
                    ->addColumn('credit', function ($data) {
                        if ($data->transaction_type === 'CR') {
                            return $data->transaction_amount ?? '';
                        }
                    })
                    ->addColumn('cheque_no', function ($data) {
                        return $data->cheque_no ?? '';
                    })
                    ->rawColumns(['check_box'])
                    ->make(true);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reconcilied_transactions(Request $request)
    {
        try {
            if ($request->ajax()) {
                $reconciled_ids = FinanceBankReconciliation::find($request->id)->transactions()->pluck('gl_transaction_id')->toArray();
                $non_reconciled_ids = FinanceBankReconciliation::find($request->id)->nonReconciledTransactions()->pluck('gl_transaction_id')->toArray();

                $reconciledTransactions = FinanceGlTransaction::whereIn('id', $reconciled_ids)
                    ->get()
                    ->map(function ($item) {
                        $item->reconciled_status = 'Reconciled';
                        return $item;
                    });

                $nonReconciledTransactions = FinanceGlTransaction::whereIn('id', $non_reconciled_ids)
                    ->get()
                    ->map(function ($item) {
                        $item->reconciled_status = 'Non-Reconciled';
                        return $item;
                    });

                // Merge both collections
                $data = $reconciledTransactions->merge($nonReconciledTransactions);

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('date', function ($data) {
                        return $data->transaction_date ?? '';
                    })
                    ->addColumn('description', function ($data) {
                        return $data->description ?? '';
                    })
                    ->addColumn('debit', function ($data) {
                        if ($data->transaction_type === 'DR') {
                            return $data->transaction_amount ?? '';
                        }
                    })
                    ->addColumn('credit', function ($data) {
                        if ($data->transaction_type === 'CR') {
                            return $data->transaction_amount ?? '';
                        }
                    })
                    ->addColumn('cheque_no', function ($data) {
                        return $data->cheque_no ?? '';
                    })
                    ->addColumn('reconciled_status', function ($data) {
                        return $data->reconciled_status ?? '';
                    })
                    ->make(true);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
