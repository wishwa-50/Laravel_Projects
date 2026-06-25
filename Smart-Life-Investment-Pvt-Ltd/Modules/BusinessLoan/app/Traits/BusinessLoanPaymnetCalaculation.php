<?php

namespace Modules\BusinessLoan\app\Traits;

use Modules\GroupLoan\app\Traits\AmortizationScheduleTrait;
use Modules\GroupLoan\app\Traits\GetLoanDueBlance;

trait BusinessLoanPaymnetCalaculation
{
    use AmortizationScheduleTrait,BusinessLoanCompulsorySavings, GetLoanDueBlance;

    public function BusinessLoanPaymnetCalaculation($facility, $paidAmount, $transaction_summery)
    {
        try {
            $paidAmount = $paidAmount;
            $default = 0;
            $interest = 0;
            $capital = 0;
            $balance_amount = 0;
            $compulsory_saving = 0;
            // $dueShedule = $this->calculateLoan($facility);
            $dueShedule = $this->MigrationDueBalance($facility, $facility->due_installment_count);
            if ($transaction_summery) {
                $compulsory_saving_shedule = $transaction_summery->compulsory_saving_balance ?? 0;
                $default_shedule = $transaction_summery->default_balance ?? 0;
                $interest_shedule = $transaction_summery->interest_balance ?? 0;
                $capital_shedule = $transaction_summery->capital_balance ?? 0;
            } else {
                $default_shedule = $default_shedule ?? 0;
                $interest_shedule = $dueShedule['intrest_due_amount'] ?? 0;
                $capital_shedule = $dueShedule['capital_due_amount'] ?? 0;
                $compulsory_saving_shedule = 0;
            }
            $remaining_amount = 0;
            $remaining_amount = $paidAmount;
            if ($remaining_amount > 0) {
                if ($remaining_amount >=  $compulsory_saving_shedule) {
                    $compulsory_saving =  $compulsory_saving_shedule;
                    $remaining_amount -=  $compulsory_saving_shedule;
                } else {
                    $compulsory_saving = $remaining_amount;
                    $remaining_amount = 0;
                }
                if ($remaining_amount > 0) {
                    if ($remaining_amount > $default_shedule) {
                        $default = $default_shedule;
                        $remaining_amount -= $default_shedule;
                    } else {
                        $default = $remaining_amount;
                        $remaining_amount = 0;
                    }

                    if ($remaining_amount > 0) {
                        if ($remaining_amount < $interest_shedule) {
                            $interest = $remaining_amount;
                            $remaining_amount = 0;
                        } else {
                            $interest = $interest_shedule;
                            $remaining_amount -= $interest_shedule;
                        }

                        if ($remaining_amount > 0) {
                            if ($remaining_amount >= $capital_shedule) {
                                $capital = $capital_shedule;
                                $remaining_amount -= $capital_shedule;
                            } else {
                                $capital = $remaining_amount;
                                $remaining_amount = 0;
                            }
                        }
                    }
                }
            }

            $default_balance = $default_shedule - $default;
            $interest_balance = $interest_shedule - $interest;
            $capital_balance = $capital_shedule - $capital;
            $compulsory_saving_balance = $compulsory_saving_shedule - $compulsory_saving;
            $transaction_remaining_balance = $paidAmount - ($compulsory_saving + $default_shedule + $interest_shedule + $capital_shedule);
            $total_paid_amount = $compulsory_saving + $default + $interest + $capital;

            $transaction_amount = ($compulsory_saving_shedule + $default_shedule + $interest_shedule + $capital_shedule);

            $data= [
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
            return $data;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
