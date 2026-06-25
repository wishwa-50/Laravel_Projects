<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\SendSmsTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Admin\app\Models\CashRegister;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\GroupLoan\app\Http\Requests\SavingAccountDepositRequest;
use Modules\GroupLoan\app\Http\Requests\SavingAccountWithdrawalRequest;
use Modules\GroupLoan\app\Models\SavingAccount;
use Modules\GroupLoan\app\Models\SavingAccountTransaction;
use Yajra\DataTables\DataTables;

class SavingAccountDepositController extends Controller
{
    use FinanceGlTransactionTrait ,SendSmsTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:cashier-micro_loan-saving_deposit-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:cashier-micro_loan-saving_deposit-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:cashier-micro_loan-saving_withdrawal-view', ['only' => ['saving_withdrawal']]);
        $this->middleware('permission:cashier-micro_loan-saving_withdrawal-create', ['only' => ['store_withdrawal']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = SavingAccountTransaction::with('created_user', 'account.customer')
                    ->where('type', 'CR')
                    ->latest();
                if (!\auth()->user()->hasRole('super_admin')) {
                    $data->whereHas('account', function ($query) {
                        $query->where('branch_id', auth()->user()->branch_id);
                    });
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('created_by', function ($data) {
                        return $data->created_user ? $data->created_user->name : '-';
                    })
                    ->rawColumns([])
                    ->make(true);
            }
            return view('grouploan::SavingDeposit.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function saving_withdrawal(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = SavingAccountTransaction::with('created_user', 'account.customer')
                    ->where('type', 'DR')
                    ->latest();
                if (!\auth()->user()->hasRole('super_admin')) {
                    $data->whereHas('account', function ($query) {
                        $query->where('branch_id', auth()->user()->branch_id);
                    });
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('created_by', function ($data) {
                        return $data->created_user ? $data->created_user->name : '-';
                    })
                    ->rawColumns([])
                    ->make(true);
            }
            return view('grouploan::SavingWithdrawal.index');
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
    public function store(SavingAccountDepositRequest $request)
    {
        try {
            DB::beginTransaction();
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            $latest_balance = SavingAccount::find($request->account_id);
            $current_balance = $latest_balance ? $latest_balance->current_balance : 0;
           $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', '1')->latest('id')->first();
            $data = SavingAccountTransaction::create([
                'account_id' => $request->account_id,
                'date' => now(),
                'type' => 'CR',
                'credit' => $request->deposit_amount,
                'description' => 'Deposit',
                'amount' => $request->deposit_amount,
                'balance' => ($current_balance + $request->deposit_amount),
                'created_by' => auth()->user()->id,
                'ref_no' => $ref_no,
                'cash_register_id' => $cash_register ? $cash_register->id : null,
            ]);

            $slip_data = [
                'account_number' => $latest_balance->account_number,
                'date' => now()->format('d-m-Y'),
                'ref_no' => $ref_no,
            ];

            //dd($slip_data);


            $this->sendSavingAccountDepositNotification($data);
            /* ** gl transaction ** */
            $account = $latest_balance;
            // $debit_entry = 'Cashier (Curr Asset)';
            $debit_entry = null;
            $dr_gl_id = CashierHasUser::getActiveCashier()->gl_id;
            $credit_entry = 'Savings (Curr Liabilities)';

            $model = 'Modules\GroupLoan\app\Models\SavingProductGlMapping';
            $description = 'Deposit ' . $account->account_number;
            $category = 'SAD';
            $amount = $request->deposit_amount;
            $dr_branch = Auth::user()->branch_id;
            $cr_branch = $account->branch_id;
            $cheque_no = '';
            $date = now();
            $created_by = Auth::user()->id;

            $gl_transaction = $this->savingGlTransactions($debit_entry, $credit_entry, $model, $account, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, $dr_gl_id);

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            /* Inter Bank Transaction */
            $from_branch = $dr_branch;
            $to_branch = $cr_branch;
            $description = $description . ' (IBT)';
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'CR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category . 'IT', $amount);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }
            /* ********************** */
            DB::commit();
            if ($data) {
                return response()->json(['message' => 'Account Deposit Successfully','slip_data'=>$slip_data,'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function store_withdrawal(SavingAccountWithdrawalRequest $request)
    {
        try {
            DB::beginTransaction();
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            $latest_balance = SavingAccount::find($request->account_id);
            $current_balance = $latest_balance ? $latest_balance->current_balance : 0;
            $description = $request->description ?? 'Withdrawal';
           $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', '1')->latest('id')->first();
            $data = SavingAccountTransaction::create([
                'account_id' => $request->account_id,
                'date' => now(),
                'type' => 'DR',
                'debit' => $request->debit_amount,
                'description' => $description,
                'amount' =>  $request->debit_amount,
                'balance' => ($current_balance - $request->debit_amount),
                'created_by' => auth()->user()->id,
                'ref_no' => $ref_no,
                'cash_register_id' => $cash_register ? $cash_register->id : null,
            ]);

            $slip_data = [
                'account_number' => $latest_balance->account_number,
                'date' => now()->format('d-m-Y'),
                'ref_no' => $ref_no,
            ];

            $this->sendSavingAccountWithdrawalNotification($data);
            /* ** gl transaction ** */
            $account = $latest_balance;
            $debit_entry = 'Savings (Curr Liabilities)';
            // $credit_entry = 'Cashier (Curr Asset)';
            $credit_entry = null;
            $cr_gl_id = CashierHasUser::getActiveCashier()->gl_id;

            $model = 'Modules\GroupLoan\app\Models\SavingProductGlMapping';
            $description = 'Withdrawal ' . $account->account_number;
            $category = 'SAW';
            $amount = $request->debit_amount;
            $dr_branch = $account->branch_id;
            $cr_branch = Auth::user()->branch_id;
            $cheque_no = '';
            $date = now();
            $created_by = Auth::user()->id;

            $gl_transaction = $this->savingGlTransactions($debit_entry, $credit_entry, $model, $account, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, null, $cr_gl_id);

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            /* Inter Bank Transaction */
            $from_branch = $cr_branch;
            $to_branch = $dr_branch;
            $description = $description . ' (IBT)';
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'DR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category . 'IT', $amount);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }
            /* ********************** */
            DB::commit();
            if ($data) {
                return response()->json(['message' => 'Account Withdrawal Successfully','slip_data' => $slip_data, 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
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

    public function sendSavingAccountDepositNotification($data){
        try {
            $number =$data->account->customer?->mobile_no ?? "";
            if ($number) {
                $message = "Dear " . $data->account->customer->title->title . "." . $data->account->customer->name_with_initial . "," . number_format($data->amount, 2) . " Credited to your Member A/C on " . date('d-m-Y') . ". AvlBal " . number_format($data->balance, 2) . ". Contact us at ******* if you have any question.";
                $this->sendSms($number, $message);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function sendSavingAccountWithdrawalNotification($data){
        try {
            $number =$data->account->customer?->mobile_no ?? "";
            if ($number) {
                $message = "Dear " . $data->account->customer->title->title . "." . $data->account->customer->name_with_initial . "," . number_format($data->amount, 2) . " Debited from your Member A/C on " . date('d-m-Y') . ". AvlBal " . number_format($data->balance, 2) . ". Contact us at ******* if you have any question.";
                $this->sendSms($number, $message);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
