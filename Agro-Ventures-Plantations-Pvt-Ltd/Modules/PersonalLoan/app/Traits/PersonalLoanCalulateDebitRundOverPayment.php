<?php

namespace Modules\PersonalLoan\app\Traits;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\PersonalLoan\app\Models\PersonalLoanOverPayment;
use Modules\PersonalLoan\app\Models\PersonalLoanPaidCapitalInterest;
use Modules\PersonalLoan\app\Models\PersonalLoanPaymentTransactionSummery;

trait PersonalLoanCalulateDebitRundOverPayment
{
    public function PersonalLoanCalulateDebitRundOverPayment($paymentTransaction, $over_ayments, $payments, $transaction_category, $facility)
    {
        try {
            $transactions = PersonalLoanPaymentTransactionSummery::where('facility_id', $facility->id)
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
                PersonalLoanPaidCapitalInterest::create([
                    'facility_id' => $transaction->facility_id,
                    'paid_default' => $total_redeemed_default,
                    // 'savings' => $total_redeemed_saving,
                    'paid_interest' => $total_redeemed_interest,
                    'paid_capital' => $total_redeemed_capital,
                    'receipt_no' => $over_ayments ? $over_ayments->receipt_no : $payments->recipt_no,

                ]);
            }
            // Check for any remaining balance and handle as overpayment
            $payment_transaction_summary = PersonalLoanPaymentTransactionSummery::where('facility_id', $facility->id)->latest('id')->first();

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
                ];
                $insert_transaction =  PersonalLoanPaymentTransactionSummery::create($payment_data);
            }
            $payment_transaction_summary2 = PersonalLoanPaymentTransactionSummery::where('facility_id', $facility->id)->latest('id')->first();
            if ($payment_transaction_summary2->balance < 0) {
                PersonalLoanOverPayment::create([
                    'facility_id' => $facility->id,
                    'amount' => abs($payment_transaction_summary2->balance),
                    'receipt_no' => $over_ayments ? $over_ayments->receipt_no : $payments->recipt_no,
                    'date' => now(),
                ]);
            } else {
                PersonalLoanOverPayment::create([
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
