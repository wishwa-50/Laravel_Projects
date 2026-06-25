<?php

namespace Modules\GroupLoan\app\Traits;

use Carbon\Carbon;
use Modules\Admin\app\Models\HolidayCalender;
use Throwable;

trait GroupLoanFutureScheduleTotal
{
    public function calculateLoan($facility_data, $start_date, $end_date)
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

                if ($due_date->between($start_date, $end_date)) {
                    $schedule[] = [
                        'irr' => 0,
                        'period' => $ii + 1,
                        'installment_amount' => round($installment_value, 2, PHP_ROUND_HALF_UP),
                        'interest_due_amount' => round($interest_due_amount, 2, PHP_ROUND_HALF_UP),
                        'capital_due_amount' => round($capital_due_amount, 2, PHP_ROUND_HALF_UP),
                        'remaining_balance' => round($remainingBalance, 2, PHP_ROUND_HALF_UP),
                        'due_date' => $due_date->toDateString()
                    ];
                }

                $remainingBalance -= $capital_due_amount;
            }

            if ($payment_type == "weekly" || $payment_type == "by_weekly" || $payment_type == "daily") {
                return $this->checkHoliday($schedule, $payment_type, $period_increment, $facility_data, 0, $start_date, $end_date);
            }

            // Return the full schedule and total interest & capital
            return [
                'schedule' => $schedule,
                'total_interest_due_amount' => round($total_interest, 2, PHP_ROUND_HALF_UP),
                'total_capital_due_amount' => round($loanAmount, 2, PHP_ROUND_HALF_UP)
            ];
        } catch (Throwable $th) {
            return $th->getMessage();
        }
    }

    public function checkHoliday($schedule, $payment_type, $period_increment, $facility_data, $irr = 0, $start_date, $end_date)
    {
        try {
            $facility_schedule = [];
            $previous_due_date = null;
            $period_increment = is_numeric($period_increment) ? (int)$period_increment : 1;
            $total_interest_due_amount = 0;
            $total_capital_due_amount = 0;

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

                if ($due_date->between($start_date, $end_date)) {
                    $is_holiday = HolidayCalender::where('holiday_date', $due_date->toDateString())->first();

                    while ($is_holiday && ($is_holiday->type == "all" || $is_holiday->branch_id == $facility_data->customer->branch_id || $is_holiday->product == $facility_data->product_id)) {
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

                    // Sum the amounts within the range
                    $total_interest_due_amount += $sche['interest_due_amount'];
                    $total_capital_due_amount += $sche['capital_due_amount'];
                }

                $previous_due_date = $due_date;
            }

            // Optional: Return the total interest and capital within the range
            return [
                'total_interest_due_amount' => round($total_interest_due_amount, 2, PHP_ROUND_HALF_UP),
                'total_capital_due_amount' => round($total_capital_due_amount, 2, PHP_ROUND_HALF_UP),
            ];
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
}
