<?php

namespace Modules\GroupLoan\app\Jobs;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\GroupLoan\app\Models\SavingAccountDailyIntrest;
use Modules\GroupLoan\app\Models\SavingAccountTransaction;

class PostMonthlySavingAccountInterest implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, FinanceGlTransactionTrait;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            DB::beginTransaction();
            $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
            $endOfMonth = Carbon::now()->endOfMonth()->toDateString();
            $saving_interest = SavingAccountDailyIntrest::select('account_id')
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->groupBy('account_id')
                ->get();
            foreach ($saving_interest as $interest) {
                $ref_no = FinanceGlTransaction::maxReferenceNo()+1;
                $latest_int_balance = SavingAccountDailyIntrest::where('account_id', $interest->account_id)->latest('id')->first();
                $int_current_balance =  $latest_int_balance ? $latest_int_balance->current_balance : 0;
                $saving_acc_blance = SavingAccountTransaction::where('account_id', $interest->account_id)->latest('id')->first();
                $saving_acc_balance = $saving_acc_blance ? $saving_acc_blance->balance : 0;
                SavingAccountTransaction::create([
                    'account_id' => $interest->account_id,
                    'date' => now(),
                    'type' => 'INT',
                    'credit' => $int_current_balance,
                    'description' => 'Monthly Interest',
                    'amount' => $int_current_balance,
                    'balance' => ($saving_acc_balance + $int_current_balance),
                    'ref_no' => $ref_no,
                ]);
                /* ** gl transaction ** */
                $account = $interest->account;
                $debit_entry = 'Interest Expense (Expense)';
                $credit_entry = 'Savings (Curr Liabilities)';

                $model = 'Modules\GroupLoan\app\Models\SavingProductGlMapping';
                $description = 'Monthly Interest ' . $account->account_number;
                $category = 'SMI';
                $amount = $int_current_balance;
                $dr_branch = $account->branch_id;
                $cr_branch = $account->branch_id;
                $cheque_no = '';
                $date = now();
                $created_by = 1;

                $gl_transaction = $this->savingGlTransactions($debit_entry, $credit_entry, $model, $account, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by);

                if (!$gl_transaction['success']) {
                    throw new \Exception($gl_transaction['message']);
                }
                /* ********************** */
                DB::commit();
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}
