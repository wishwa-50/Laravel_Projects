<?php
namespace Modules\GroupLoan\app\Traits;

use Carbon\Carbon;
use Modules\Admin\app\Models\HolidayCalender;
use Throwable;

trait GetLoanScheduleForSettlement
{
    public function loanScheduleForSettlement($facility_data)
    {
        try {
            $center_day = $facility_data->center->center_day;
            $loanAmount = $facility_data->facility_amount;
            $interestRate = $facility_data->interest_rate;
            $loanPeriod = $facility_data->period;
            $payment_type = $facility_data->repayment_type;
            // dd($payment_type);
            // Determine the period in months based on repayment type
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
            if ($center_day){
                if($payment_type === 'weekly'){
                    $first_due_date = $granting_date->next($center_day);
                } else if ($payment_type === 'by_weekly') {
                    $first_due_date = $granting_date->copy()->addWeeks(2);
                } else {
                    $first_due_date = $granting_date->copy()->{"add" . ucfirst($period_increment)}();
                }
            }else{
               if ($payment_type === 'by_weekly') {
                    $first_due_date = $granting_date->copy()->addWeeks(2);
                } else {
                    $first_due_date = $granting_date->copy()->{"add" . ucfirst($period_increment)}();
                }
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
                $irr = $this->calculateIRR_($tmpCashflows, $guess);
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
                if ($payment_type == 'by_weekly') {
                    $due_date = $first_due_date->copy()->addWeeks($ii * 2);
                } else {
                    $due_date = $first_due_date->copy()->add($ii, $period_increment);
                }
                $schedule[] = [
                    'irr' => $irr,
                    'period' => $ii + 1,
                    'installment_amount' => round($installment_value, 2, PHP_ROUND_HALF_UP),
                    'interest_due_amount' => round($dueOneInterestAmount, 2, PHP_ROUND_HALF_UP),
                    'capital_due_amount' => round($dueOneCapital, 2, PHP_ROUND_HALF_UP),
                    'remaining_balance' => round($remainingBalance, 2, PHP_ROUND_HALF_UP),
                    'due_date' => $due_date->toDateString()
                ];
                $remainingBalance -= $dueOneCapital;
            }
            $val = array_pop($schedule);
            if($val){
                $sum_interest_due_amount = array_sum(array_column($schedule, 'interest_due_amount'));
                $sum_capital_due_amount = array_sum(array_column($schedule, 'capital_due_amount'));
                $facility_interest= $facility_data->agreed_amount - $facility_data->facility_amount;
                $facility_capital = $facility_data->facility_amount;

                $installment_amount= ($facility_interest - $sum_interest_due_amount) + ($facility_capital - $sum_capital_due_amount);
                $interest_due_amount= $facility_interest - $sum_interest_due_amount;
                $capital_due_amount= $facility_capital - $sum_capital_due_amount;
                $schedule[] = [
                    'irr' =>$val['irr'],
                    'period' => $val['period'],
                    'installment_amount' =>round($installment_amount,2, PHP_ROUND_HALF_UP),
                    'interest_due_amount' =>round( $interest_due_amount,2, PHP_ROUND_HALF_UP),
                    'capital_due_amount' => round($capital_due_amount,2, PHP_ROUND_HALF_UP),
                    'remaining_balance' => round($val['remaining_balance'],2, PHP_ROUND_HALF_UP),
                    'due_date' => $val['due_date']
                ];
            }
            if ($payment_type == "weekly" || $payment_type == "by_weekly" || $payment_type == "daily") {
                return $this->checkHoliday_($schedule, $payment_type, $period_increment, $facility_data,$irr);
            }
            return $schedule;
        } catch (Throwable $th) {
            return $th->getMessage();
        }
    }
    public function calculateIRR_($cashflows, $guess)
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

    public function checkHoliday_($schedule, $payment_type, $period_increment, $facility_data,$irr)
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

                while ($is_holiday && ($is_holiday->type == "all" || $is_holiday->branch_id == $facility_data->customer->branch_id || $is_holiday->product == $facility_data->product_id )) {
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
                    'installment_amount' => round($sche['installment_amount'],2 ,PHP_ROUND_HALF_UP),
                    'interest_due_amount' => round($sche['interest_due_amount'],2 ,PHP_ROUND_HALF_UP),
                    'capital_due_amount' => round($sche['capital_due_amount'],2 ,PHP_ROUND_HALF_UP),
                    'remaining_balance' => round($sche['remaining_balance'],2 ,PHP_ROUND_HALF_UP),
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
                'installment_amount' => round($installment_amount,2,PHP_ROUND_HALF_UP),
                'interest_due_amount' =>round( $interest_due_amount,2,PHP_ROUND_HALF_UP),
                'capital_due_amount' => round($capital_due_amount,2,PHP_ROUND_HALF_UP),
                'remaining_balance' => round($val['remaining_balance'],2,PHP_ROUND_HALF_UP),
                'due_date' => $val['due_date']
            ];
            return $facility_schedule;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

}

