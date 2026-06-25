<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\CashInBankRequest;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Admin\app\Models\CashInBank;
use Modules\Admin\app\Models\CashRegister;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\Facades\DataTables;

class CashInBankController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = CashInBank::with('branch', 'cashier', 'bank', 'bank_account')
                ->when(!auth()->user()->hasRole('super_admin'), function ($query) {
                    $query->where('branch_id', auth()->user()->branch_id);
                })
                ->latest();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('date', function ($data) {
                        return $data->banked_time;
                    })

                    ->rawColumns(['action'])
                    ->make(true);
            }
            $branch = Branch::find(auth()->user()->branch_id);
            $user_name = Auth::user()->name;
            $banks = Bank::all();
            $cashier = CashRegister::with('cashier')->where('user_id', auth()->user()->id)->latest('id')->first();

            return view('admin::Cashier.cash_bank', ['branch' => $branch->name, 'user_name' => $user_name, 'cashier' => $cashier, 'banks' => $banks]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.cash_bank
     */
    public function create()
    {
        return view('admin::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CashInBankRequest $request)
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            $input = $request->all();
            $input['banked_time'] = now();
            $input['cashier_id'] = auth()->user()->id;
            $input['branch_id'] = auth()->user()->branch_id;
            $input['ref_no'] = $ref_no;
            // dd($input);
            $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', '1')->latest('id')->first();
            if (!$cash_register) {
                return response()->json(['message' => 'You must Cash Register first', 'status' => false], 500);
            }
            $input['cash_register_id'] = $cash_register->id;
            $data = CashInBank::create($input);

            /** Gl Transaction */
            $cashier = $cash_register->cashier;
            $dr_gl_id = $cashier->gl_id;
            $bankAccount = BankAccount::findOrFail($request->bank_account_id);
            $cr_gl_id = $bankAccount->gl_id;
            $glArray = [
                [
                    'gl_account_id' => $cr_gl_id,
                    'branch_id' => $bankAccount->branch_id,
                    'transaction_type' => 'DR',
                    'amount' => $request->cash_banked,
                ],
                [
                    'gl_account_id' => $dr_gl_id,
                    'branch_id' => Auth::user()->branch_id,
                    'transaction_type' => 'CR',
                    'amount' => $request->cash_banked,
                ],
            ];

            foreach ($glArray as $gl) {
                $gl_transaction = $this->storeGlTransaction(
                    $gl['gl_account_id'],
                    $gl['branch_id'],
                    $ref_no,
                    "Cash Bank - " . $cashier->name,
                    $gl['transaction_type'],
                    'CBN',
                    $gl['amount'],
                    ''
                );

                if (!$gl_transaction['success']) {
                    DB::rollBack();
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }
            }
            /* Inter Bank Transaction */
            $from_branch = $bankAccount->branch_id;
            $to_branch = auth()->user()->branch_id;
            $description = "Cash Bank - " . $cashier->name;
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'CR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'CBNIT', $request->cash_banked);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }
            /* ********************** */
            $gl_transaction = $this->approveOrRejectGlTransaction($ref_no, 1);
            if (!$gl_transaction['success']) {
                DB::rollBack();
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }
            /** End GL Transaction */
            if ($data) {
                DB::commit();
                return response()->json(['message' => 'Cash Bank Successfully ', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'Server Error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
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
        return view('admin::edit');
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
}
