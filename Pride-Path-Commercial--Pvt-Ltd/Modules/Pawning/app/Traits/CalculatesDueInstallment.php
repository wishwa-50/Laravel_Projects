<?php

namespace Modules\Pawning\app\Traits;

use Carbon\Carbon;
use Modules\Pawning\app\Models\PawningCharges;
use Modules\Pawning\app\Models\PawningLoanTransaction;

trait CalculatesDueInstallment
{ 
    public function calculateDueInstallment($cash_issue_date,$maturity_date,$period ,$loan_dtl)
    {
        if ($cash_issue_date && $maturity_date) {
            // Convert to Carbon instances
            $activeDate = Carbon::parse($cash_issue_date);
            $maturityDate = Carbon::parse($maturity_date);
            $todayDate = Carbon::today(); // Get today's date

            $period_month =$loan_dtl->$loan_dtl;
           
            if ($period && $period_month > 0) {
                // Convert months to days (assuming 30 days per month)
                $installmentInterval = $period_month * 30;
                // Calculate due installments
                return floor($todayDate->diffInDays($activeDate) / $installmentInterval);
            }
        }
        return 0; // Default to 0 if period is invalid
    }
}

