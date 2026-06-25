<?php

namespace Modules\Leasings\app\Traits;

trait LeasingAmortisationTrait
{
    public function installment($loanAmount, $interestRate, $period, $downPayment)
    {
        //Discount Factor = (( 1 - ( 1 / ( 1 + Interest Rate / 12))^Period) / Interest Rate / 12))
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
        $interest_amount = (($monthlyInstallment * $period) - $loanAmount);
        $total_value = $loanAmount + $interest_amount;
        $data = [
            'total_value' => $total_value ?? 0,
            'total_interest_amount' => $interest_amount ?? 0,
            'installment_value' => $monthlyInstallment ?? 0 ,
            'no_of_installment' => $period ?? 0,
        ];
        return $data;
    }
}
