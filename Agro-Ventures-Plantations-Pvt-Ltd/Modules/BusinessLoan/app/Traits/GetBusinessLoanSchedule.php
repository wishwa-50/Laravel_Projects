<?php

namespace Modules\BusinessLoan\app\Traits;

use Carbon\Carbon;
use Modules\Admin\app\Models\HolidayCalender;
use Throwable;

trait GetBusinessLoanSchedule
{
    public function business_loan_schedule($facility_data)
    {
        try {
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
            if ($granting_date) {
                if ($payment_type === 'weekly') {
                    // $first_due_date = $granting_date->next($granting_date)->addWeek();
                    //carbon next method expects a day of the week Carbon::Monday or String "Monday" or nothing as its arguments
                    //therefore to get the next due data we are adding a week to granting date
                    $first_due_date = $granting_date->copy()->addWeek();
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
                    'interest_due_amount' => round($interest_due_amount, 2, PHP_ROUND_HALF_UP),
                    'capital_due_amount' => round($capital_due_amount, 2, PHP_ROUND_HALF_UP),
                    'remaining_balance' => round($remainingBalance, 2, PHP_ROUND_HALF_UP),
                    'due_date' => $due_date->toDateString()
                ];

                $remainingBalance -= $capital_due_amount;
            }

            if ($payment_type == "weekly" || $payment_type == "by_weekly" || $payment_type == "daily") {
                return $this->checkHoliday($schedule, $payment_type, $period_increment, $facility_data, 0);
            }
            return $this->schedule($schedule, $facility_data);
        } catch (Throwable $th) {
            return $th->getMessage();
        }
    }



    public function checkHoliday($schedule, $payment_type, $period_increment, $facility_data, $irr)
    {
        try {
            $facility_schedule = [];
            $previous_due_date = null;
            $period_increment = is_numeric($period_increment) ? (int)$period_increment : 1;

            foreach ($schedule as $key => $sche) {
                if ($key === 0) {
                    $due_date = \Carbon\Carbon::parse($sche['due_date']);
                } else {
                    $due_date = $previous_due_date->copy();
                    if ($payment_type == "weekly") {
                        $due_date->addWeeks($period_increment);
                    } elseif ($payment_type == "by_weekly") {
                        $due_date->addWeeks(2 * $period_increment);
                    } elseif ($payment_type == "daily") {
                        $due_date->addDays($period_increment);
                    }
                }
                $is_holiday = HolidayCalender::where('holiday_date', $due_date->toDateString())->first();

                while ($is_holiday && (strtolower($is_holiday->type) == 'all' || $is_holiday->branch_id == $facility_data->customer->branch_id || $is_holiday->product == $facility_data->product_id)) {
                    if ($payment_type == "weekly") {
                        $due_date->addWeek();
                    } elseif ($payment_type == "by_weekly") {
                        $due_date->addWeeks(2);
                    } elseif ($payment_type == "daily") {
                        $due_date->addDay();
                    }
                    $is_holiday = HolidayCalender::where('holiday_date', $due_date->toDateString())->first();
                }
                $facility_schedule[] = [
                    'irr' => $irr,
                    'period' => $sche['period'],
                    'installment_amount' => round($sche['installment_amount'], 2, PHP_ROUND_HALF_UP),
                    'interest_due_amount' => round($sche['interest_due_amount'], 2, PHP_ROUND_HALF_UP),
                    'capital_due_amount' => round($sche['capital_due_amount'], 2, PHP_ROUND_HALF_UP),
                    'remaining_balance' => round($sche['remaining_balance'], 2, PHP_ROUND_HALF_UP),
                    'due_date' => $due_date->toDateString(),
                ];
                $previous_due_date = $due_date;
            }
            $val = array_pop($facility_schedule);
            if ($val)
                $sum_interest_due_amount = array_sum(array_column($facility_schedule, 'interest_due_amount'));
            $sum_capital_due_amount = array_sum(array_column($facility_schedule, 'capital_due_amount'));
            $facility_interest = $facility_data->agreed_amount - $facility_data->facility_amount;
            $facility_capital = $facility_data->facility_amount;

            $installment_amount = ($facility_interest - $sum_interest_due_amount) + ($facility_capital - $sum_capital_due_amount);
            $interest_due_amount = $facility_interest - $sum_interest_due_amount;
            $capital_due_amount = $facility_capital - $sum_capital_due_amount;
            $facility_schedule[] = [
                'irr' => $val['irr'],
                'period' => $val['period'],
                'installment_amount' => round($installment_amount, 2, PHP_ROUND_HALF_UP),
                'interest_due_amount' => round($interest_due_amount, 2, PHP_ROUND_HALF_UP),
                'capital_due_amount' => round($capital_due_amount, 2, PHP_ROUND_HALF_UP),
                'remaining_balance' => round($val['remaining_balance'], 2, PHP_ROUND_HALF_UP),
                'due_date' => $val['due_date']
            ];
            return $facility_schedule;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function schedule($schedule, $facility_data)
    {
        try {
            foreach ($schedule as $key => $sche) {

                $facility_schedule[] = [
                    'irr' => 0,
                    'period' => $sche['period'],
                    'installment_amount' => round($sche['installment_amount'], 2, PHP_ROUND_HALF_UP),
                    'interest_due_amount' => round($sche['interest_due_amount'], 2, PHP_ROUND_HALF_UP),
                    'capital_due_amount' => round($sche['capital_due_amount'], 2, PHP_ROUND_HALF_UP),
                    'remaining_balance' => round($sche['remaining_balance'], 2, PHP_ROUND_HALF_UP),
                    'due_date' => $sche['due_date'],
                ];
            }
            $val = array_pop($facility_schedule);
            if ($val)
                $sum_interest_due_amount = array_sum(array_column($facility_schedule, 'interest_due_amount'));
            $sum_capital_due_amount = array_sum(array_column($facility_schedule, 'capital_due_amount'));
            $facility_interest = $facility_data->agreed_amount - $facility_data->facility_amount;
            $facility_capital = $facility_data->facility_amount;

            $installment_amount = ($facility_interest - $sum_interest_due_amount) + ($facility_capital - $sum_capital_due_amount);
            $interest_due_amount = $facility_interest - $sum_interest_due_amount;
            $capital_due_amount = $facility_capital - $sum_capital_due_amount;
            $facility_schedule[] = [
                'irr' => $val['irr'],
                'period' => $val['period'],
                'installment_amount' => round($installment_amount, 2, PHP_ROUND_HALF_UP),
                'interest_due_amount' => round($interest_due_amount, 2, PHP_ROUND_HALF_UP),
                'capital_due_amount' => round($capital_due_amount, 2, PHP_ROUND_HALF_UP),
                'remaining_balance' => round($val['remaining_balance'], 2, PHP_ROUND_HALF_UP),
                'due_date' => $val['due_date']
            ];
            return $facility_schedule;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
}
