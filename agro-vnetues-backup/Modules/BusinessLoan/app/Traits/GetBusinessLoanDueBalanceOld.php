<?php
namespace Modules\BusinessLoan\app\Traits;

use Carbon\Carbon;
use Throwable;

trait GetBusinessLoanDueBalance
{
    public function getBusinessLoanDueBalance($facility_data, $period)
    {
        try {
            $loanAmount = $facility_data->facility_amount;
            $interestRate = $facility_data->interest_rate;
            $loanPeriod = $facility_data->period;
            $payment_type = $facility_data->repayment_type;

            $granting_date = Carbon::parse($facility_data->grunting_date);
            // Determine the period in months based on repayment type
            switch ($payment_type) {
                case "weekly":
                    $period_in_month = $loanPeriod / 4;
                    $period_increment = 'week';
                    break;
                case "monthly":
                    $period_in_month = $loanPeriod;
                    $period_increment = 'month';
                    break;
                case "by_weekly":
                    $period_in_month = $loanPeriod / 2;
                    $period_increment = '2 weeks';
                    break;
                case "daily":
                    $period_in_month = $loanPeriod / 30;
                    $period_increment = 'day';
                    break;
                default:
                    throw new \Exception("Invalid repayment type");
            }
            $period_in_years = $period_in_month / 12;
            $interest_amount = ($loanAmount * $interestRate * $period_in_years) / 100;
            $total_value = $loanAmount + $interest_amount;
            $installment_value = $total_value / $loanPeriod;

            // Cashflows
            $tmpCashflows = array_fill(0, $loanPeriod + 1, 0.0);
            $tmpCashflows[0] = -$loanAmount;
            for ($ii = 1; $ii <= $loanPeriod; $ii++) {
                $tmpCashflows[$ii] = $installment_value;
            }

            try {
                $guess = 0.00;
                $irr = $this->businessLoancalculateIRRForMigrationDue($tmpCashflows, $guess);
                $irr = $irr * 100 * $loanPeriod;
            } catch (Throwable $ex) {
                $irr = 0;
            }

            $monthlyInterestRate = ($irr / 100) / $loanPeriod;
            $remainingBalance = $loanAmount;
            $schedule = [];



            for ($ii = 0; $ii < $loanPeriod; $ii++) {
                $dueOneInterestAmount = $remainingBalance * $monthlyInterestRate;
                $dueOneCapital = $installment_value - $dueOneInterestAmount;
                $total_due_amount = $dueOneCapital + $dueOneInterestAmount;

                $schedule[] = [
                    'period' => $ii,
                    'installment_amount' => round($installment_value, 2, PHP_ROUND_HALF_UP),
                    'intrest_due_amount' => round($dueOneInterestAmount, 2, PHP_ROUND_HALF_UP),
                    'capital_due_amount' => round($dueOneCapital, 2, PHP_ROUND_HALF_UP),
                    'total_due_amount' => round($total_due_amount, 2, PHP_ROUND_HALF_UP),
                    'remaining_balance' => round($remainingBalance, 2, PHP_ROUND_HALF_UP),
                ];

                $remainingBalance -= $dueOneCapital;
            }
            $val = array_pop($schedule);
            if ($val){
                $sum_interest_due_amount = array_sum(array_column($schedule, 'intrest_due_amount'));
                $sum_capital_due_amount = array_sum(array_column($schedule, 'capital_due_amount'));
                $facility_interest = $facility_data->agreed_amount - $facility_data->facility_amount;
                $facility_capital = $facility_data->facility_amount;

                $interest_due_amount = $facility_interest - $sum_interest_due_amount;
                $capital_due_amount = $facility_capital - $sum_capital_due_amount;

                $schedule[] = [
                    'period' => $val['period'],
                    'installment_amount' => round($interest_due_amount + $capital_due_amount, 2, PHP_ROUND_HALF_UP),
                    'intrest_due_amount' => round($interest_due_amount, 2, PHP_ROUND_HALF_UP),
                    'capital_due_amount' => round($capital_due_amount, 2, PHP_ROUND_HALF_UP),
                    'total_due_amount' => round($interest_due_amount+ $capital_due_amount, 2, PHP_ROUND_HALF_UP),
                    'remaining_balance' => round($remainingBalance, 2, PHP_ROUND_HALF_UP),
                ];
            }
            foreach ($schedule as $sh) {
                if ($sh['period'] == $period - 1) {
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
        } catch (Throwable $th) {
            return $th->getMessage();
        }
    }

    public function businessLoancalculateIRRForMigrationDue($cashflows, $guess)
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
        } catch (Throwable $th) {
            return $th->getMessage();
        }
    }


}

