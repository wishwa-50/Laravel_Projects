<?php

namespace Modules\BusinessLoan\app\Traits;


trait BusinessLoanInstallmentSchedule
{
    public function business_loan_installment_schedule($pyment_type, $periods, $facility_amount, $rate)
    {
        try {
            if ($pyment_type == "weekly") {
                $period_in_month = $periods / 4;
            } elseif ($pyment_type == "monthly") {
                $period_in_month = $periods;
            }elseif ($pyment_type == "by_weekly") {
                $period_in_month = $periods/2;
            }
            elseif ($pyment_type == "daily") {
                $period_in_month = $periods/30;
            }

            $period_in_years = ($period_in_month / 12);
            $interest_amount = ($facility_amount * $rate * $period_in_years) / 100;
            $total_value = $facility_amount + $interest_amount;
            $installment_value = $total_value / $periods;

            $data = [
                'total_value' => $total_value ?? 0,
                'interest_rate' => $rate ?? 0,
                'total_interest_amount' => $interest_amount ?? 0,
                'no_of_installment' => $periods ?? 0,
                'installment_value' => $installment_value ?? 0
            ];
            return $data;
        } catch (\Throwable $th) {
        }
    }
}
