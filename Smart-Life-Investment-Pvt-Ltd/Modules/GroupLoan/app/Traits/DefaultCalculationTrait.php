<?php

namespace Modules\GroupLoan\app\Traits;

use App\Traits\ArrearsCalculations;

use DateTime;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;

trait DefaultCalculationTrait
{
    use ArrearsCalculations, GetLoanScheduleForDefault;

    function defaultCalculation($facility)
    {
        return 0;
    }

    function processDefaultCalculation($facility)
    {
        try {
            if ($facility->due_installment_count >= 2) {
                $capitalArrears = $this->capitalArrears($facility);
                $schedule = $this->calculateLoanSchedule($facility);
                $dueDate = now();
                foreach ($schedule as $sche) {
                    if ($sche['period'] == $facility->due_installment_count - 1)
                        $dueDate = $sche['due_date'];
                }
                // dd($dueDate, $capitalArrears , $facility->id);
                if ($capitalArrears > 0) {
                    $this->defaultTransaction($facility, $capitalArrears, $dueDate);
                }
            }
        } catch (\Throwable $th) {
            return 0;
        }
    }

    function calculateDailyDefaultAmount($dueDate, $currentDate, $arrearsAmount, $annualRate, $repayment_type)
    {
        try {
            // Convert string dates to DateTime objects
            $dueDateObj = new DateTime($dueDate);
            $currentDateObj = new DateTime($currentDate);

            // Calculate threshold date for default calculation
            $thresholdDate = clone $dueDateObj;

            if ($repayment_type == "weekly") {
                $thresholdDate->modify('+28 days'); // Default applies from day 28 onward
            } else {
                $thresholdDate->modify('+30 days'); // Default applies from day 30 onward
            }

            $totalDefaultAmount = 0;
            // Check if current date is after the threshold
            if ($currentDateObj > $thresholdDate && $arrearsAmount > 0) {
                // Convert annual rate to daily rate
                $dailyRate = $annualRate / 100 / 360;

                // Calculate the number of overdue days (days after the threshold date)
                $overdueDays = $thresholdDate->diff($currentDateObj)->days;
                $overdueDays = 20;
                // Calculate total default amount (daily rate * arrears * overdue days)

                if ($repayment_type == "weekly") {
                    if ($overdueDays == 28) {
                        $totalDefaultAmount = $arrearsAmount * $dailyRate * 28;
                    } else if ($overdueDays > 28) {
                        $totalDefaultAmount = $arrearsAmount * $dailyRate * 1;
                    }
                } else {
                    if ($overdueDays == 30) {
                        $totalDefaultAmount = $arrearsAmount * $dailyRate * 30;
                    } else if ($overdueDays > 30) {
                        $totalDefaultAmount = $arrearsAmount * $dailyRate * 1;
                    }
                }
                return round($totalDefaultAmount, 2); // Rounded to 2 decimals
            } else {
                return 0; // No default if within grace period
            }
        } catch (\Throwable $th) {
            return 0;
        }
    }


    function defaultTransaction($facility, $arrearsAmount, $dueDate)
    {
        try {
            $processDate = now();
            $annualRate = $facility->od_rate ?? $facility->interest_rate;
            $get_last_transaction = PaymentTransactionSummery::where('facility_code', $facility->facility_code)
                ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment','by_weekly_installment'])
                ->where('status', 'confirm')
                ->latest('id')->first();
            $default = $this->calculateDailyDefaultAmount($dueDate, $processDate, $arrearsAmount, $annualRate, $facility->repayment_type);
            if ($default > 0) {
                $input = [
                    'facility_code' => $facility->facility_code,
                    'amount' => 0,
                    'default_amount' => $default,
                    'compulsory_saving' => 0,
                    'capital' => 0,
                    'interest' => 0,
                    'debit' => 0,
                    'balance' => ($get_last_transaction ? $get_last_transaction->balance : 0) + $default,
                    'date' => $processDate,
                    'default_balance' => $get_last_transaction ? $get_last_transaction->default_amount + $default : $default,
                    'compulsory_saving_balance' => $get_last_transaction ? $get_last_transaction->compulsory_saving : 0,
                    'interest_balance' => ($get_last_transaction ? $get_last_transaction->interest_balance : 0),
                    'capital_balance' => ($get_last_transaction ? $get_last_transaction->capital_balance : 0),
                    'transaction_category' => $get_last_transaction ? $get_last_transaction->transaction_category : 'default',
                    'installment_status' => "pending",
                    'facility_id' => $facility->id,
                    'created_by' => auth()->user()->id ?? 1,
                    'line_default_balance' => $default,
                    'line_compulsory_saving_balance' => 0,
                    'line_interest_balance' => 0,
                    'line_capital_balance' => 0,
                    'ref_no' => 0,
                ];
                $transaction = PaymentTransactionSummery::create($input);
            }
        } catch (\Throwable $th) {
            return 0;
        }
    }
}
