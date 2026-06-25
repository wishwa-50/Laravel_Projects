<?php

namespace Modules\Leasings\app\Traits;

use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\Leasings\app\Models\LeasingPaymentTransactionSummery;

trait LeasingLoanPaymentTransaction
{
    use FinanceGlTransactionTrait , LeasingLoanDefaultCalculation;

    public function LeasingLoanPayment_transaction($facility, $dueShedule, $get_last_transaction, $processDate, $transaction_category)
    {
        try {
            $default = $this->LeasingLoanDefaultCalculation($facility);
            // $compulsory_saving = $this->compulsorySavings($facility);
             $compulsory_saving=0;
            $input = [
                'facility_code' => $facility->facility_code,
                'amount' => $dueShedule['installment_amount'],
                'default_amount' => $default,
                'compulsory_saving' => $compulsory_saving,
                'capital' => $dueShedule['capital_due_amount'],
                'interest' => $dueShedule['intrest_due_amount'],
                'debit' => $dueShedule['installment_amount'] + $compulsory_saving,
                'balance' => ($get_last_transaction ? $get_last_transaction->balance : 0) + ($dueShedule['installment_amount'] + $compulsory_saving + $default),
                'date' => $processDate,
                'default_balance' => $get_last_transaction ? $get_last_transaction->default_amount + $default : $default,
                'compulsory_saving_balance' => $get_last_transaction ? $get_last_transaction->compulsory_saving + $compulsory_saving : $compulsory_saving,
                'interest_balance' => ($get_last_transaction ? $get_last_transaction->interest_balance : 0) + $dueShedule['intrest_due_amount'],
                'capital_balance' => ($get_last_transaction ? $get_last_transaction->capital_balance : 0) + $dueShedule['capital_due_amount'],
                'transaction_category' => $transaction_category,
                'installment_status' => 'pending',
                'facility_id' => $facility->id,
                'created_by' => auth()->user()->id ?? 1,
                'line_default_balance' => $default,
                'line_compulsory_saving_balance' => $compulsory_saving,
                'line_interest_balance' => $dueShedule['intrest_due_amount'],
                'line_capital_balance' => $dueShedule['capital_due_amount'],
            ];
            $transaction = LeasingPaymentTransactionSummery::create($input);
            if ($transaction) {
                return  $transaction;
            } else {
                return [];
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
