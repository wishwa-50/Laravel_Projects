<?php

namespace Modules\Leasings\app\Traits;

use Throwable;

trait LeasingInstallmentCalculationTrait
{
    public function installment_calculation($facility)
    {
        try {
            $loanAmount=$facility->final_facility_amount;
            $interestRate =$facility->interest_rate;
            $period=$facility->period;
            $downPayment ='';
            $capital_balance=$facility->capital_balance;
        // annual interest rate -> monthly interest rate
        $monthlyInterestRate = $interestRate / 1200;
        // Discount Factor
        $discountFactor = (1 - pow(1 + $monthlyInterestRate, -$period)) / $monthlyInterestRate;
        //Check Down Payment and Calculate Discount Factor
        switch ($downPayment) {
            case '1_down':
            {
                $discountFactor = 1 + ((1 - pow(1 + $monthlyInterestRate, -($period - 1))) / $monthlyInterestRate);
                break;
            }
            case '2_down':
            {
                $discountFactor = 2 + ((1 - pow(1 + $monthlyInterestRate, -($period - 2))) / $monthlyInterestRate);
                break;
            }
        }
        //Monthly Installment = Loan Amount / Discount Factor
        $monthlyInstallment = round($loanAmount / $discountFactor, 0, PHP_ROUND_HALF_UP);
        $tmpCashflows = array_fill(0, $period + 1, 0.0);
        $tmpCashflows[0] = (-1) * $loanAmount;
        for ($ii = 1; $ii < $period + 1; $ii++) {
            $tmpCashflows[$ii] = $monthlyInstallment;
        }
        try {
            // Calculate IRR manually
            $guess = 0.00;
            $irr = $this->calculateIRR($tmpCashflows, $guess);
            $irr = $irr * 100 * $period;
        } catch (Throwable $ex) {
            $irr = 0;
        }
        $dueOneInterestAmount = $capital_balance * (($irr / 100) / $period);
        $dueOneCapital = $monthlyInstallment - $dueOneInterestAmount;
        return [
            'installment_amount' => round($monthlyInstallment, 2, 0),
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
