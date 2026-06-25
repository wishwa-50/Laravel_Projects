<?php

namespace Modules\GroupLoan\app\Jobs;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Modules\GroupLoan\app\Models\SavingAccountDailyIntrest;
use Modules\GroupLoan\app\Models\SavingAccountTransaction;

class CalculateDailySavingAccountInterest implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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
            $savingAccount = SavingAccountTransaction::with('account')
                ->whereHas('account', function ($query) {
                    $query->where('status', 'active');
                })
                ->select(
                    'account_id',
                    DB::raw('SUM(credit) - SUM(debit) as balance')
                )
                ->groupBy('account_id')
                ->get();
            $intrest = 0;
            $startOfMonth = Carbon::now()->startOfMonth()->toDateString(); // First day of the month
            $endOfMonth = Carbon::now()->endOfMonth()->toDateString();
            foreach ($savingAccount as $account) {
                if ($account->balance > 0) {
                    $latest_int_balance = SavingAccountDailyIntrest::where('account_id', $account->account->id)
                        ->whereBetween('date', [$startOfMonth, $endOfMonth])
                        ->sum('interest_amount');

                    $intrest = $account->account->interest_rate;
                    $dailyInterestRate = $intrest / 365;
                    $dailyInterest = ($account->balance +  $latest_int_balance) * ($dailyInterestRate / 100);
                    $dailyInterest = round($dailyInterest, 2);

                    SavingAccountDailyIntrest::create([
                        'account_id' => $account->account->id,
                        'date' => now(),
                        'interest_amount' => $dailyInterest,
                        'current_balance' => $latest_int_balance + $dailyInterest,
                    ]);
                    DB::commit();
                }
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            // return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
