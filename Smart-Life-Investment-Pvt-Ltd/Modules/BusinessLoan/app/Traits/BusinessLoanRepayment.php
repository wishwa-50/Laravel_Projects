<?php
namespace Modules\BusinessLoan\app\Traits;

use Carbon\Carbon;
use Modules\Admin\app\Models\HolidayCalender;
use Modules\BusinessLoan\app\Models\BusinessLoanPaymentTransactionSummery;
use Throwable;

trait BusinessLoanRepayment
{

    use BusinessLoanScheduleForSettlement , BusinessLoanPaymentTransaction, BusinessLoanCalulateDebitRundOverPayment;

    public function business_loan_repayment($paymnet, $facility)
    {
        try {
            if ($paymnet) {

                if ($facility->repayment_type == "weekly") {
                    $transaction_category = "weekly_installment";
                } elseif ($facility->repayment_type == "monthly") {
                    $transaction_category = "monthly_installment";
                } elseif ($facility->repayment_type == "by_weekly") {
                    $transaction_category = "by_weekly_installment";
                } elseif ($facility->repayment_type == "daily") {
                    $transaction_category = 'daily_installment';
                }
                $interest_due_amount = 0;
                $capital_due_amount = 0;
                if ($paymnet->paid_amount >= $facility->current_balance) {
                    $get_last_transaction = BusinessLoanPaymentTransactionSummery::where('facility_code', $facility->facility_code)
                    ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment', 'by_weekly_installment', 'daily_installment'])
                    ->where('status', 'confirm')
                    // ->where('installment_status', 'pending')
                    ->latest('id')->first();
                    
                    $dueSheduleData = $this->businessLoanScheduleForSettlement($facility);
                   
                    foreach ($dueSheduleData as $due) {
                        if ($due['period'] > $facility->due_installment_count) {
                            $interest_due_amount +=  $due['interest_due_amount'];
                            $capital_due_amount +=  $due['capital_due_amount'];
                        }
                    }
                    $schedule = [
                        'installment_amount' => round($interest_due_amount + $capital_due_amount, 2, PHP_ROUND_HALF_UP),
                        'intrest_due_amount' => round($interest_due_amount, 2, PHP_ROUND_HALF_UP),
                        'capital_due_amount' => round($capital_due_amount, 2, PHP_ROUND_HALF_UP),
                        'total_due_amount' => round($interest_due_amount + $capital_due_amount, 2, PHP_ROUND_HALF_UP),
                        'remaining_balance' => 0,
                    ];
                    $transaction = $this->BusinessLoanPayment_transaction($facility, $schedule, $get_last_transaction, now(), $transaction_category);
                }
                

                $transaction_summery = BusinessLoanPaymentTransactionSummery::where('facility_id', $facility->id)
                    ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment', 'by_weekly_installment', 'daily_installment', 'payment_cancel'])
                    ->where('status', 'confirm')
                    ->latest('id')->first();
                    $debit_run = $this->BusinessLoanCalulateDebitRundOverPayment($transaction_summery, null, $paymnet, $transaction_category, $facility);
                $totalPayments = $facility->total_payments;
                $totalPaidCapital = $facility->total_paid_capital;
                $totalPaidInterest = $facility->total_paid_interest;
                $arrears_amount = 0;
                $arrears_count = 0;
                $default_arrears = 0;
                $over_payment = 0;
                $interest_balance = ($facility->agreed_amount - $facility->facility_amount) - $totalPaidInterest;
                $capital_balance = $facility->facility_amount - $totalPaidCapital;
                $current_balance = ($facility->agreed_amount + $facility->total_debit_note) - $totalPayments;

                if ($debit_run) {
                    if ($debit_run->balance > 0) {
                        $arrears_amount = $debit_run->balance;
                    } else {
                        $default_arrears = 0;
                        $interest_balance = 0;
                        $capital_balance = 0;
                        // $current_balance = 0;
                        $over_payment = abs($debit_run->balance);
                    }
                    $default_arrears = $debit_run->default_balance;
                }
                $facility_data = [
                    'arrears_amount' => $arrears_amount + $default_arrears,
                    'arrears_count' => $arrears_count,
                    'grace_period_arrears' => $arrears_amount + $default_arrears,
                    'default_arrears' => $default_arrears,
                    'interest_balance' => $interest_balance,
                    'capital_balance' => $capital_balance,
                    'current_balance' => $current_balance,
                    'over_payment' => $over_payment,
                ];
                $facility->update($facility_data);
                $this->updateFinalData($facility);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    public function updateFinalData($facility)
    {
        try {
            if ($facility->current_balance == 0 || $facility->current_balance < 0) {
                $facility_data = [
                    'arrears_amount' => 0,
                    'arrears_count' => 0,
                    'grace_period_arrears' => 0,
                    'default_arrears' => 0,
                    'interest_balance' => 0,
                    'capital_balance' => 0,
                    'current_balance' => 0,
                    'facility_status' => 'settled'
                ];
                $facility->update($facility_data);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}

