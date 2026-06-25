<?php

namespace Modules\Leasings\app\Traits;

use Throwable;

trait LeasingInstallmentDueBalance
{
    public function leasing_installment_due_balane($facility, $period_count)
    {
        try {
            $loanAmount = $facility->final_facility_amount;
            $interestRate = $facility->interest_rate;
            $period = $facility->period;
            $downPayment = '';
            $capital_balance = $facility->capital_balance;
            // annual interest rate -> monthly interest rate
            $monthlyInterestRate = $interestRate / 1200;
            // Discount Factor
            $discountFactor = (1 - pow(1 + $monthlyInterestRate, -$period)) / $monthlyInterestRate;
            // Check Down Payment and Calculate Discount Factor
            switch ($downPayment) {
                case '1_down': {
                        $discountFactor = 1 + ((1 - pow(1 + $monthlyInterestRate, - ($period - 1))) / $monthlyInterestRate);
                        break;
                    }
                case '2_down': {
                        $discountFactor = 2 + ((1 - pow(1 + $monthlyInterestRate, - ($period - 2))) / $monthlyInterestRate);
                        break;
                    }
            }
            // Monthly Installment = Loan Amount / Discount Factor
            $monthlyInstallment = round($loanAmount / $discountFactor, 0, PHP_ROUND_HALF_UP);
            $tmpCashflows = array_fill(0, $period + 1, 0.0);
            $tmpCashflows[0] = (-1) * $loanAmount;
            for ($ii = 1; $ii < $period + 1; $ii++) {
                $tmpCashflows[$ii] = $monthlyInstallment;
            }
            try {
                // Calculate IRR manually
                $guess = 0.00;
                $irr = $this->calculateIRR_New($tmpCashflows, $guess);
                $irr = $irr * 100 * $period;
            } catch (Throwable $ex) {
                $irr = 0;
            }

            // Generate the installment schedule
            $schedule = [];
            $remainingBalance = $capital_balance;
            for ($ii = 0; $ii < $period; $ii++) {
                $dueInterestAmount = $remainingBalance * (($irr / 100) / $period);
                $dueCapital = $monthlyInstallment - $dueInterestAmount;
                $remainingBalance -= $dueCapital;
                $schedule[] = [
                    'period' => $ii,
                    'installment_amount' => round($monthlyInstallment, 2, PHP_ROUND_HALF_UP),
                    'intrest_due_amount' => round($dueInterestAmount, 2, PHP_ROUND_HALF_UP),
                    'capital_due_amount' => round($dueCapital, 2, PHP_ROUND_HALF_UP),
                    'remaining_balance' => round($remainingBalance, 2, PHP_ROUND_HALF_UP)
                ];
            }
            $val = array_pop($schedule);
            if ($val) {
                $sum_interest_due_amount = array_sum(array_column($schedule, 'intrest_due_amount'));
                $sum_capital_due_amount = array_sum(array_column($schedule, 'capital_due_amount'));
                $facility_interest = $facility->agreed_amount - $facility->facility_amount;
                $facility_capital = $facility->facility_amount;

                $interest_due_amount = $facility_interest - $sum_interest_due_amount;
                $capital_due_amount = $facility_capital - $sum_capital_due_amount;

                $schedule[] = [
                    'period' => $val['period'],
                    'installment_amount' => round($interest_due_amount + $capital_due_amount, 2, PHP_ROUND_HALF_UP),
                    'intrest_due_amount' => round($interest_due_amount, 2, PHP_ROUND_HALF_UP),
                    'capital_due_amount' => round($capital_due_amount, 2, PHP_ROUND_HALF_UP),
                    'total_due_amount' => round($interest_due_amount + $capital_due_amount, 2, PHP_ROUND_HALF_UP),
                    'remaining_balance' => round($remainingBalance, 2, PHP_ROUND_HALF_UP),
                ];
            }
            foreach ($schedule as $sh) {
                if ($sh['period'] == $period_count-1) {
                    return $sh;
                }
            }
            return [
                'period' => 0,
                'installment_amount' => 0,
                'intrest_due_amount' => 0,
                'capital_due_amount' => 0,
                'total_due_amount' => 0,
                'remaining_balance' => 0,
            ];
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function calculateIRR_New($cashflows, $guess)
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
