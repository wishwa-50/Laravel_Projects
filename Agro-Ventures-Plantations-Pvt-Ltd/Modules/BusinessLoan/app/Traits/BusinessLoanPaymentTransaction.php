<?php

namespace Modules\BusinessLoan\app\Traits;

use Modules\BusinessLoan\app\Models\BusinessLoanPaymentTransactionSummery;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;

trait BusinessLoanPaymentTransaction
{
    use BusinessLoanCompulsorySavings, BusinessLoanDefaultCalculation, FinanceGlTransactionTrait;

    public function BusinessLoanPayment_transaction($facility, $dueShedule, $get_last_transaction, $processDate, $transaction_category, $due = null)
    {
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            $default = $this->BusinessLoanDefaultCalculation($facility);
            $compulsory_saving = $this->BusinessLoanCompulsorySavings($facility);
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
                'installment_status' => "pending",
                'facility_id' => $facility->id,
                'created_by' => auth()->user()->id ?? 1,
                'line_default_balance' => $default,
                'line_compulsory_saving_balance' => $compulsory_saving,
                'line_interest_balance' => $dueShedule['intrest_due_amount'],
                'line_capital_balance' => $dueShedule['capital_due_amount'],
                'ref_no' => $ref_no,
            ];
            $transaction = BusinessLoanPaymentTransactionSummery::create($input);

            if ($due) {
                /* ** gl transaction for due capital ** */
                $debit_entry = 'Due Capital (Curr Asset)';
                $credit_entry = 'Loan Stock (Curr Asset)';

                $model = 'Modules\BusinessLoan\app\Models\BusinessLoanProductGlMapping';
                $description = 'Due Capital ' . $facility->facility_code;
                $category = 'BDC';
                $amount = $dueShedule['capital_due_amount'];
                $dr_branch = $facility->customer->branch_id;
                $cr_branch = $facility->customer->branch_id;
                $cheque_no = '';
                $date = $processDate;
                $created_by = auth()->user()->id ?? 1;

                $gl_transaction = $this->loanGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by);

                if (!$gl_transaction['success']) {
                    // dd($gl_transaction['message']);
                }

                /* ** gl transaction for due interest ** */
                $debit_entry = 'Due Interest income Receivable (Curr Asset)';
                $credit_entry = 'Due Income (Income)';

                $model = 'Modules\BusinessLoan\app\Models\BusinessLoanProductGlMapping';
                $description = 'Due Interest ' . $facility->facility_code;
                $category = 'BDI';
                $amount = $dueShedule['intrest_due_amount'];
                $dr_branch = $facility->customer->branch_id;
                $cr_branch = $facility->customer->branch_id;
                $cheque_no = '';
                $date = $processDate;
                $created_by = auth()->user()->id ?? 1;

                $gl_transaction = $this->loanGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by);

                if (!$gl_transaction['success']) {
                    // dd($gl_transaction['message']);
                }
            }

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
