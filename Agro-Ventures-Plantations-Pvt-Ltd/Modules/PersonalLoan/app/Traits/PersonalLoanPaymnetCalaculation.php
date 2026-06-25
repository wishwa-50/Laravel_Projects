<?php

namespace Modules\PersonalLoan\app\Traits;

use Modules\GroupLoan\app\Traits\AmortizationScheduleTrait;
use Modules\GroupLoan\app\Traits\GetLoanDueBlance;

trait PersonalLoanPaymnetCalaculation
{
    use AmortizationScheduleTrait, GetLoanDueBlance, PersonalLoanCompulsorySavings;

    public function PersonalLoanPaymnetCalaculation($facility, $paidAmount, $transaction_summery)
    {
        try {
            $paidAmount = $paidAmount;
            $default = 0;
            $interest = 0;
            $capital = 0;
            $balance_amount = 0;
            $compulsory_saving = 0;
            // $dueSchedule = $this->calculateLoan($facility);
            $dueShedule = $this->MigrationDueBalance($facility, $facility->due_installment_count);
            if ($transaction_summery) {
                $compulsory_saving_schedule = $transaction_summery->compulsory_saving_balance ?? 0;
                $default_schedule = $transaction_summery->default_balance ?? 0;
                $interest_schedule = $transaction_summery->interest_balance ?? 0;
                $capital_schedule = $transaction_summery->capital_balance ?? 0;
            } else {
                $default_schedule = $default_schedule ?? 0;
                $interest_schedule = $dueSchedule['intrest_due_amount'] ?? 0;
                $capital_schedule = $dueSchedule['capital_due_amount'] ?? 0;
                $compulsory_saving_schedule = $this->PersonalLoanCompulsorySavings($facility, $paidAmount, $transaction_summery) ?? 0;
            }
            $remaining_amount = 0;
            $remaining_amount = $paidAmount;
            if ($remaining_amount > 0) {
                if ($remaining_amount >= $compulsory_saving_schedule) {
                    $compulsory_saving = $compulsory_saving_schedule;
                    $remaining_amount -= $compulsory_saving_schedule;
                } else {
                    $compulsory_saving = $remaining_amount;
                    $remaining_amount = 0;
                }
                if ($remaining_amount > 0) {
                    if ($remaining_amount > $default_schedule) {
                        $default = $default_schedule;
                        $remaining_amount -= $default_schedule;
                    } else {
                        $default = $remaining_amount;
                        $remaining_amount = 0;
                    }

                    if ($remaining_amount > 0) {
                        if ($remaining_amount < $interest_schedule) {
                            $interest = $remaining_amount;
                            $remaining_amount = 0;
                        } else {
                            $interest = $interest_schedule;
                            $remaining_amount -= $interest_schedule;
                        }

                        if ($remaining_amount > 0) {
                            if ($remaining_amount >= $capital_schedule) {
                                $capital = $capital_schedule;
                                $remaining_amount -= $capital_schedule;
                            } else {
                                $capital = $remaining_amount;
                                $remaining_amount = 0;
                            }
                        }
                    }
                }
            }

            $default_balance = $default_schedule - $default;
            $interest_balance = $interest_schedule - $interest;
            $capital_balance = $capital_schedule - $capital;
            $compulsory_saving_balance = $compulsory_saving_schedule - $compulsory_saving;
            $transaction_remaining_balance = $paidAmount - ($compulsory_saving + $default_schedule + $interest_schedule + $capital_schedule);
            $total_paid_amount = $compulsory_saving + $default + $interest + $capital;

            $transaction_amount = ($compulsory_saving_schedule + $default_schedule + $interest_schedule + $capital_schedule);

            return [
                'compulsory_saving' => $compulsory_saving,
                'default' => $default ?? 0,
                'interest' => $interest ?? 0,
                'capital' => $capital ?? 0,
                'compulsory_saving_balance' => $compulsory_saving_balance,
                'default_balance' => $default_balance ?? 0,
                'interest_balance' => $interest_balance ?? 0,
                'capital_balance' => $capital_balance ?? 0,
                'transaction_remaining_balance' => $transaction_remaining_balance ?? 0,
                'paid_amount' => $paidAmount,
                'total_paid_amount' => $total_paid_amount,
                'transaction_amount' => $transaction_amount ?? 0,
            ];
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
