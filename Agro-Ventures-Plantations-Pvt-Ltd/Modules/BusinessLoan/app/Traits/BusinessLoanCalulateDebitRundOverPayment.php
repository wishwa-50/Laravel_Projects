<?php

namespace Modules\BusinessLoan\app\Traits;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\BusinessLoan\app\Models\BusinessLoanOverPayment;
use Modules\BusinessLoan\app\Models\BusinessLoanPaidCapitalInterest;
use Modules\BusinessLoan\app\Models\BusinessLoanPaymentTransactionSummery;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;

trait BusinessLoanCalulateDebitRundOverPayment
{
    use FinanceGlTransactionTrait;

    public function BusinessLoanCalulateDebitRundOverPayment($paymentTransaction, $over_ayments, $payments, $transaction_category, $facility, $bySavingAcc = null)
    {
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            $transactions = BusinessLoanPaymentTransactionSummery::where('facility_id', $facility->id)
                ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment', 'by_weekly_installment', 'daily_installment'])
                ->where('status', 'confirm')
                ->where('installment_status', 'pending')
                ->orderBy('id', 'asc')
                ->get();
            if ($over_ayments) {
                $payment_amount = $over_ayments->amount;
            } elseif ($payments) {
                $payment_amount = $payments->paid_amount;
            }
            $total_redeemed_default = 0;
            $total_redeemed_saving = 0;
            $total_redeemed_interest = 0;
            $total_redeemed_capital = 0;

            foreach ($transactions as $transaction) {
                // Variables to track the redeemed amounts
                $redeemed_default = 0;
                $redeemed_saving = 0;
                $redeemed_interest = 0;
                $redeemed_capital = 0;

                // Redeem default_amount
                if ($payment_amount > 0) {
                    $redeemed_default = min($transaction->line_default_balance, $payment_amount);
                    $payment_amount -= $redeemed_default;
                    $transaction->line_default_balance -= $redeemed_default;
                }

                // Redeem compulsory_saving
                if ($payment_amount > 0) {
                    $redeemed_saving = min($transaction->line_compulsory_saving_balance, $payment_amount);
                    $payment_amount -= $redeemed_saving;
                    $transaction->line_compulsory_saving_balance -= $redeemed_saving;
                }

                // Redeem interest
                if ($payment_amount > 0) {
                    $redeemed_interest = min($transaction->line_interest_balance, $payment_amount);
                    $payment_amount -= $redeemed_interest;
                    $transaction->line_interest_balance -= $redeemed_interest;
                }

                // Redeem capital
                if ($payment_amount > 0) {
                    $redeemed_capital = min($transaction->line_capital_balance, $payment_amount);
                    $payment_amount -= $redeemed_capital;
                    $transaction->line_capital_balance -= $redeemed_capital;
                }
                // Check if all fields are fully redeemed and update status
                if (
                    $transaction->line_default_balance == 0 &&
                    $transaction->line_compulsory_saving_balance == 0 &&
                    $transaction->line_interest_balance == 0 &&
                    $transaction->line_capital_balance == 0
                ) {
                    $transaction->installment_status = 'completed';
                    $transaction->save();
                }

                $total_redeemed_default += $redeemed_default;
                $total_redeemed_saving += $redeemed_saving;
                $total_redeemed_interest += $redeemed_interest;
                $total_redeemed_capital += $redeemed_capital;

                $transaction->save();
                // If all payment amount is redeemed, break out of the loop
                if ($payment_amount <= 0) {
                    break;
                }
            }
            $total_redeeem = $total_redeemed_default + $total_redeemed_saving + $total_redeemed_interest + $total_redeemed_capital;
            if ($total_redeeem > 0) {
                BusinessLoanPaidCapitalInterest::create([
                    'facility_id' => $transaction->facility_id,
                    'paid_default' => $total_redeemed_default,
                    // 'savings' => $total_redeemed_saving,
                    'paid_interest' => $total_redeemed_interest,
                    'paid_capital' => $total_redeemed_capital,
                    'receipt_no' => $over_ayments ? $over_ayments->receipt_no : $payments->recipt_no,

                ]);
            }

            if ($over_ayments) {
                /* ** multi gl transaction ** */
                $debit_entry = ['Excessly paid than cumulative due rental'];
                $dramount = [$total_redeeem];

                $credit_entry = [];
                $cramount = [];
                if ($total_redeemed_default > 0) {
                    $credit_entry[] = 'Penalty income (Other income)';
                    $cramount[] = $total_redeemed_default;
                }

                if ($total_redeemed_saving > 0) {
                    $credit_entry[] = 'Compulsory Saving (Other income)';
                    $cramount[] = $total_redeemed_saving;
                }

                if ($total_redeemed_interest > 0) {
                    $credit_entry[] = 'Due Interest income Receivable (Curr Asset)';
                    $cramount[] = $total_redeemed_interest;
                }

                if ($total_redeemed_capital > 0) {
                    $credit_entry[] = 'Due Capital (Curr Asset)';
                    $cramount[] = $total_redeemed_capital;
                }

                $model = 'Modules\BusinessLoan\app\Models\BusinessLoanProductGlMapping';
                $description = 'Payment ' . $facility->facility_code;
                $category = 'BOP';
                $ref_no = $ref_no;
                $dr_branch = $facility->customer->branch_id;
                $cr_branch = $facility->customer->branch_id;
                $cheque_no = null;
                $date = $paymentTransaction->date;
                $created_by = $paymentTransaction->created_by;

                $gl_transaction = $this->loanMultiGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $dramount, $cramount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by);

                if (!$gl_transaction['success']) {
                    return ['success' => false, 'message' => $gl_transaction['message']];
                }
                /* ********************** */
            }
            // Check for any remaining balance and handle as overpayment
            $payment_transaction_summary = BusinessLoanPaymentTransactionSummery::where('facility_id', $facility->id)->latest('id')->first();

            if ($payments) {
                $payment_data = [
                    'facility_code' => $facility->facility_code,
                    'facility_id' => $facility->id,
                    'amount' => $payments->paid_amount,
                    'default_amount' => $total_redeemed_default,
                    'compulsory_saving' => $total_redeemed_saving,
                    'interest' => $total_redeemed_interest,
                    'capital' => $total_redeemed_capital,
                    'credit' => $payments->paid_amount,
                    'receipt_no' => $payments->recipt_no,
                    'receipt_no_id' => $payments->id,
                    'payment_type' => $payments->payment_type,
                    'transaction_category' => $transaction_category,
                    'cheque_no' => $payments->cheque_no,
                    'balance' => $payment_transaction_summary->balance - $payments->paid_amount,
                    'status' => 'confirm',
                    'installment_status' => 'pending',
                    'remark' => $payments->remark,
                    'date' => $payments->created_at,
                    'default_balance' => $payment_transaction_summary->default_balance,
                    'compulsory_saving_balance' => $payment_transaction_summary->compulsory_saving_balance,
                    'interest_balance' => $payment_transaction_summary->interest_balance,
                    'capital_balance' => $payment_transaction_summary->capital_balance,
                    'line_default_balance' => $payment_transaction_summary->line_default_balance,
                    'line_compulsory_saving_balance' => $payment_transaction_summary->line_compulsory_saving_balance,
                    'line_interest_balance' => 0,
                    'line_capital_balance' => 0,
                    'ref_no' => $ref_no,
                ];
                $insert_transaction =  BusinessLoanPaymentTransactionSummery::create($payment_data);

                /* ** multi gl transaction ** */
                $debit_entry = [];
                if ($bySavingAcc) {
                    $dr_gl_id = [$bySavingAcc->gl_id];
                } else {
                    if ($payments->payment_type == 'transfer') {
                        $dr_gl_id = [$payments->bankAccount->gl_id];
                    } else {
                        $dr_gl_id = [CashierHasUser::getActiveCashier()->gl_id];
                    }
                }

                $dramount = [$payments->paid_amount];

                $credit_entry = [];
                $cramount = [];
                if ($total_redeemed_default > 0) {
                    $credit_entry[] = 'Penalty income (Other income)';
                    $cramount[] = $total_redeemed_default;
                }

                if ($total_redeemed_saving > 0) {
                    $credit_entry[] = 'Compulsory Saving (Other income)';
                    $cramount[] = $total_redeemed_saving;
                }

                if ($total_redeemed_interest > 0) {
                    $credit_entry[] = 'Due Interest income Receivable (Curr Asset)';
                    $cramount[] = $total_redeemed_interest;
                }

                if ($total_redeemed_capital > 0) {
                    $credit_entry[] = 'Due Capital (Curr Asset)';
                    $cramount[] = $total_redeemed_capital;
                }

                if ($payment_amount > 0) {
                    $credit_entry[] = 'Excessly paid than cumulative due rental';
                    $cramount[] = $payment_amount;
                }

                $dramountsum = collect($dramount)->sum();
                $cramountsum = collect($cramount)->sum();

                if (round($dramountsum, 2) !== round($cramountsum, 2)) {
                    return ['success' => false, 'message' => 'Debit and Credit amount does not match'];
                }

                if (empty($credit_entry)) {
                    return ['success' => false, 'message' => 'No credit entry found'];
                }

                $model = 'Modules\BusinessLoan\app\Models\BusinessLoanProductGlMapping';
                $description = 'Re-Payment ' . $facility->facility_code;
                $category = 'BLP';
                $ref_no = $ref_no;
                $dr_branch = Auth::user()->branch_id;
                // $dr_branch = $facility->customer->branch_id; // migrations
                $cr_branch = $facility->customer->branch_id;
                $cheque_no = $payments->cheque_no;
                $date = now()->format('Y-m-d');
                // $date = $insert_transaction->date->format('Y-m-d'); // migrations
                $created_by = Auth::user()->id;
                // $created_by = 1; // migrations

                $gl_transaction = $this->loanMultiGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $dramount, $cramount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, $dr_gl_id);

                if (!$gl_transaction['success']) {
                    return ['success' => false, 'message' => $gl_transaction['message']];
                }

                /* Inter Bank Transaction */
                $from_branch = Auth::user()->branch_id;
                // $from_branch = $facility->customer->branch_id; // migrations
                $to_branch = $facility->customer->branch_id;
                $description = $description . ' (IBT)';
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = 'CR';
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category . 'IT', $dramount[0], 1);

                    if (!$interBranchGlTransaction['success']) {
                        return ['success' => false, 'message' => $interBranchGlTransaction['message']];
                    }
                }
                /* ********************** */
            }
            $payment_transaction_summary2 = BusinessLoanPaymentTransactionSummery::where('facility_id', $facility->id)->latest('id')->first();
            if ($payment_transaction_summary2->balance < 0) {
                BusinessLoanOverPayment::create([
                    'facility_id' => $facility->id,
                    'amount' => abs($payment_transaction_summary2->balance),
                    'receipt_no' => $over_ayments ? $over_ayments->receipt_no : $payments->recipt_no,
                    'date' => now(),
                ]);
            } else {
                BusinessLoanOverPayment::create([
                    'facility_id' => $facility->id,
                    'amount' => 0,
                    'receipt_no' => $over_ayments ? $over_ayments->receipt_no : $payments->recipt_no,
                    'date' => now(),
                ]);
            }
            return $payment_transaction_summary2;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
