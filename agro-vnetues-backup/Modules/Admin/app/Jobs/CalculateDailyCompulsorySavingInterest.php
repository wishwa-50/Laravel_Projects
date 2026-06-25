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
use Modules\Admin\app\Models\CompulsorySavingIntrest;
use Modules\Admin\app\Models\SavingInterestTransaction;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;

class CalculateDailyCompulsorySavingInterest implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct() {}

    /**
     * Execute the job.
     */
    public function handle()
    {
        Log::info("CalculateDailyCompulsorySavingInterest executed on date: at " . now()->toDateTimeString());
        try {
            $compulsorySavings = CompulsorySaving::where('type','CR')->select('customer_id', DB::raw('SUM(amount) as balance'))
                ->groupBy('customer_id')
                ->get();
            $saving_int = CompulsorySavingIntrest::with('product')
                ->where('start_date', '<', Carbon::today())
                ->where('end_date', '>', Carbon::today())
                ->whereHas('product', function ($query) {
                    $query->whereIn('main_product', ['Micro', 'micro']);
                })
                ->first();
                $annualInterestRate = $saving_int->rate;
                foreach ($compulsorySavings as $saving) {
                $saving_balance = $saving->balance;
                if ($saving_balance > 0) {
                    $cop_saving = CompulsorySaving::where('customer_id', $saving->customer_id)->latest('id')->first();
                    $get_int_balance = SavingInterestTransaction::where('customer_id', $saving->customer_id)->sum('interest_amount');
                   $get_latest_balance= SavingInterestTransaction::where('customer_id', $saving->customer_id)::latest('id')->first();
                    $compulsory_saving_balance = $cop_saving ?  $cop_saving->balance : 0;
                    $balance =  $compulsory_saving_balance + $get_int_balance;
                    $dailyInterestRate = $annualInterestRate / 365;  // Assuming 365 day
                    $dailyInterest = $balance * ($dailyInterestRate / 100);
                    $dailyInterest = round($dailyInterest, 2);
                    $data = SavingInterestTransaction::create([
                        'customer_id' => $cop_saving->customer_id,
                        'facility_id' => $cop_saving->facility_id,
                        'date' => Carbon::today(),
                        'interest_amount' => $dailyInterest,
                        'current_balance' =>$get_latest_balance->current_balance + $dailyInterest,
                    ]);
                }
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
