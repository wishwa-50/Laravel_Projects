<?php

namespace Modules\PersonalLoan\app\Traits;

use Carbon\Carbon;
use Modules\PersonalLoan\app\Models\PersonalLoanPaymentTransactionSummery;

trait PersonalLoanDefaultCalculation
{
    public function PersonalLoanDefaultCalculation($facility)
    {
        try {
            $default_amunt = 0;
            $currentDate = Carbon::now()->format('Y-m-d');
            if ($currentDate > $facility->due_date) {
                $diffInDaysCount = Carbon::parse($facility->due_date)->diffInDays($currentDate);
                if ($diffInDaysCount > 5) {
                    $default_amunt = (($facility->facility_amount * ($facility->od_rate / 100)) / 365) * $diffInDaysCount;
                }
            }
           return $default_amunt;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
