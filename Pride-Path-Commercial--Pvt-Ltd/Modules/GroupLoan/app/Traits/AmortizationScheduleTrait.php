<?php

namespace Modules\GroupLoan\app\Traits;

use PhpParser\Node\Expr\Cast\Double;
use Throwable;

trait AmortizationScheduleTrait
{
    public function calculateLoan($facility_data)
    {
        try {
            $loanAmount = $facility_data->facility_amount;
            $interestRate = $facility_data->interest_rate;
            $loanPeriod = $facility_data->period;
            $pyment_type = $facility_data->repayment_type;
            $capital_balance = $facility_data->capital_balance;
            $dueCount = '0';
            if ($pyment_type == "weekly") {
                $period_in_month = $loanPeriod / 4;
            } elseif ($pyment_type == "monthly") {
                $period_in_month = $loanPeriod;
            }elseif ($pyment_type == "by_weekly") {
                $period_in_month = $loanPeriod/2;
            }
            elseif ($pyment_type == "daily") {
                $period_in_month = $loanPeriod/30;
            }
            $period_in_years = ($period_in_month / 12);
            $interest_amount = ($loanAmount * $interestRate * $period_in_years) / 100;
            $total_value = $loanAmount + $interest_amount;
            $installment_value = $total_value / $loanPeriod;
            //Cashflows
            $tmpCashflows = array_fill(0, $loanPeriod + 1, 0.0);
            $tmpCashflows[0] = (-1) * $loanAmount;
            for ($ii = 1; $ii < $loanPeriod + 1; $ii++) {
                $tmpCashflows[$ii] = $installment_value;
            }
            try {
                // Calculate IRR manually
                $guess = 0.00;
                $irr = $this->calculateIRR($tmpCashflows, $guess);
                $irr = $irr * 100 * $loanPeriod;
            } catch (Throwable $ex) {
                $irr = 0;
            }
            // if ($dueCount === "0") {
            $dueOneInterestAmount = $capital_balance * (($irr / 100) / $loanPeriod);
            // $dueOneCapital = $installment_value - $dueOneInterestAmount;
            $dueoneCap = 0;
            // $secondInteAmount = ($capital_balance) * (($irr / 100) / $loanPeriod);
            $dueOneCapital = $installment_value - $dueOneInterestAmount;

            return [
                'irr' => $irr,
                'installment_amount' => round($installment_value, 2, 0),
                'intrest_due_amount' => round($dueOneInterestAmount, 2, 0),
                'capital_due_amount' => round($dueOneCapital, 2, 0),
                'total_due_amount' => round($dueOneInterestAmount + $dueOneCapital, 2, 0),
            ];
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function calculateIRR($cashflows, $guess)
    {
        try {
            $precision = 0.00001;
            $investment = 0;
            $min = 0;
            $max = 1;
            $net_present_value = 1;
            while (abs($net_present_value - $investment) > $precision) {
                $net_present_value = 0;
                $guess = ($min + $max) / 2;
                foreach ($cashflows as $period => $cashflow) {
                    $net_present_value += $cashflow / pow(1 + $guess, $period + 1);
                }
                if ($net_present_value - $investment > 0) {
                    $min = $guess;
                } else {
                    $max = $guess;
                }
            }
            return $guess;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
}
