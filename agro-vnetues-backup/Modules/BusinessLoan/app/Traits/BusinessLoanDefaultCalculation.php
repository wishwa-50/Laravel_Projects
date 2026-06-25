<?php

namespace Modules\BusinessLoan\app\Traits;

use Carbon\Carbon;
use Modules\BusinessLoan\app\Models\BusinessLoanPaymentTransactionSummery;
trait BusinessLoanDefaultCalculation
{
    public function BusinessLoanDefaultCalculation($facility)
    {
        try {
            $default_amunt = 0;
            $currentDate = Carbon::now()->format('Y-m-d');
            if ($currentDate > $facility->due_date) {
                $diffInDaysCount = Carbon::parse($facility->due_date)->diffInDays($currentDate);
                if ($diffInDaysCount > 5) {
                    $default_amunt = (($facility->facility_amount * (5 / 100)) / 365) * $diffInDaysCount;
                }
            }
            return $default_amunt;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
