<?php

namespace Modules\Admin\app\Jobs;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Admin\app\Models\CompulsorySaving;
use Modules\Admin\app\Models\SavingInterestTransaction;

class PostMonthlyCompulsorySavingInterest implements ShouldQueue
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
    public function handle()
    {
        Log::info("PostMonthlyCompulsorySavingInterest executed on date: at " . now()->toDateTimeString());
        try {
            $startOfMonth = Carbon::now()->startOfMonth()->toDateString(); // First day of the month
            $endOfMonth = Carbon::now()->endOfMonth()->toDateString();
            $saving_interest = SavingInterestTransaction::select('customer_id', 'facility_id', DB::raw('SUM(interest_amount) as balance'))
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->groupBy('customer_id', 'facility_id')
                ->get();
            foreach ($saving_interest as $interest) {
                $latest_balance = SavingInterestTransaction::where('customer_id', $interest->customer_id)->latest('id')->first();
                CompulsorySaving::create([
                    'date' => now(),
                    'type' => 'INT',
                    'facility_id' => $interest->facility_id,
                    'customer_id' => $interest->customer_id,
                    'amount' => $interest->balance,
                    'balance' => $latest_balance->current_balance,
                ]);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
