<?php

namespace Modules\GroupLoan\app\Traits;

use Throwable;
use Carbon\Carbon;
use Modules\Admin\app\Models\HolidayCalender;

trait GetLoanDueBlance
{
    public function MigrationDueBalance($facility_data, $period)
    {
        try {
            $center_day = $facility_data->center->center_day;
            $loanAmount = $facility_data->facility_amount;
            $interestRate = $facility_data->interest_rate;
            $loanPeriod = $facility_data->period;
            $payment_type = $facility_data->repayment_type;
            $granting_date = Carbon::parse($facility_data->grunting_date);

            // Determine the period increment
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

            // Set first due date based on repayment type
            if ($center_day) {
                if ($payment_type === 'weekly') {
                    $first_due_date = $granting_date->next($center_day)->addWeek();
                } else if ($payment_type === 'by_weekly') {
                    $first_due_date = $granting_date->copy()->addWeeks(2);
                } else {
                    $first_due_date = $granting_date->copy()->{"add" . ucfirst($period_increment)}();
                }
            } else {
                if ($payment_type === 'by_weekly') {
                    $first_due_date = $granting_date->copy()->addWeeks(2);
                } else {
                    $first_due_date = $granting_date->copy()->{"add" . ucfirst($period_increment)}();
                }
            }

            // Flat Rate Calculation
            $period_in_years = $period_in_month / 12;
            $total_interest = ($loanAmount * $interestRate * $period_in_years) / 100;
            $total_payment = $loanAmount + $total_interest;
            $installment_value = $total_payment / $loanPeriod;
            $capital_due_amount = $loanAmount / $loanPeriod;
            $interest_due_amount = $total_interest / $loanPeriod;

            // Loan Schedule Calculation
            $remainingBalance = $loanAmount;
            $schedule = [];

            for ($ii = 0; $ii < $loanPeriod; $ii++) {
                if ($payment_type == 'by_weekly') {
                    $due_date = $first_due_date->copy()->addWeeks($ii * 2);
                } else {
                    $due_date = $first_due_date->copy()->add($ii, $period_increment);
                }

                $schedule[] = [
                    'irr' => 0,
                    'period' => $ii + 1,
                    'installment_amount' => round($installment_value, 2, PHP_ROUND_HALF_UP),
                    'intrest_due_amount' => round($interest_due_amount, 2, PHP_ROUND_HALF_UP),
                    'capital_due_amount' => round($capital_due_amount, 2, PHP_ROUND_HALF_UP),
                    'remaining_balance' => round($remainingBalance, 2, PHP_ROUND_HALF_UP),
                    'due_date' => $due_date->toDateString()
                ];

                $remainingBalance -= $capital_due_amount;
            }

            $val = array_pop( $schedule);
            if ($val)
                $sum_interest_due_amount = array_sum(array_column( $schedule, 'intrest_due_amount'));
            $sum_capital_due_amount = array_sum(array_column( $schedule, 'capital_due_amount'));
            $facility_interest = $facility_data->agreed_amount - $facility_data->facility_amount;
            $facility_capital = $facility_data->facility_amount;

            $installment_amount = ($facility_interest - $sum_interest_due_amount) + ($facility_capital - $sum_capital_due_amount);
            $interest_due_amount = $facility_interest - $sum_interest_due_amount;
            $capital_due_amount = $facility_capital - $sum_capital_due_amount;
            $schedule[] = [
                'irr' => $val['irr'],
                'period' => $val['period'],
                'installment_amount' => round($installment_amount, 2, PHP_ROUND_HALF_UP),
                'intrest_due_amount' => round($interest_due_amount, 2, PHP_ROUND_HALF_UP),
                'capital_due_amount' => round($capital_due_amount, 2, PHP_ROUND_HALF_UP),
                'remaining_balance' => round($val['remaining_balance'], 2, PHP_ROUND_HALF_UP),
                'due_date' => $val['due_date']
            ];
            // Return specific period's data
            foreach ($schedule as $sh) {
                if ($sh['period'] == $period) {
                    return $sh;
                }
            }

            return [
                'irr' => 0,
                'period' => 0,
                'installment_amount' => 0,
                'intrest_due_amount' => 0,
                'capital_due_amount' => 0,
                'total_due_amount' => 0,
                'remaining_balance' => 0,
            ];
        } catch (Throwable $th) {
            return [];
            // return $th->getMessage();
        }
    }
}
