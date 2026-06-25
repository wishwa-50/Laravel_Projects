<?php

namespace Modules\GroupLoan\app\Traits;

use Illuminate\Support\Facades\Auth;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;

trait GroupLoanRepaymnetTrait
{
    use CalulateDebitRundOverPayment, GetLoanScheduleForSettlement , PaymentTransaction;


    public function group_loan_repayment($paymnet, $facility, $bySavingAcc = null)
    {
        try {
            if ($paymnet) {

                if ($facility->repayment_type == 'weekly') {
                    $transaction_category = 'weekly_installment';
                } else if ($facility->repayment_type == 'monthly') {
                    $transaction_category = 'monthly_installment';
                }
                $interest_due_amount =0;
                $capital_due_amount =0;

                if($paymnet->paid_amount >=$facility->current_balance){

                    $get_last_transaction = PaymentTransactionSummery::where('facility_code', $facility->facility_code)
                        ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment','by_weekly_installment'])
                        ->where('status', 'confirm')
                        // ->where('installment_status', 'pending')
                        ->latest('id')->first();
                    $dueSheduleData=$this->loanScheduleForSettlement($facility);
                    foreach($dueSheduleData as $due){
                        if($due['period'] > $facility->due_installment_count){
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

                    $transaction = $this->payment_transaction($facility, $schedule, $get_last_transaction, $paymnet->created_at, $transaction_category, true);
                }

                $transaction_summery = PaymentTransactionSummery::where('facility_id', $facility->id)
                ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment', 'payment_cancel'])
                ->where('status', 'confirm')
                ->latest('id')->first();
                $debitRun = $this->CalulateDebitRundOverPayment($transaction_summery, null, $paymnet, $transaction_category, $facility, $bySavingAcc);
                if (!$debitRun['success']) {
                    return ['success' => false, 'message' => $debitRun['message']];
                }
                $debit_run = $debitRun['data'];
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
                $finale = $this->updateFinalData($facility);
                if ($finale) {
                    return ['success' => true, 'message' => 'Payment Successfully'];
                } else {
                    return ['success' => false, 'message' => 'Payment Failed'];
                }
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function updateFinalData($facility)
    {
        try {
            if($facility->current_balance <= 0){
                $facility_data = [
                    'arrears_amount' => 0,
                    'arrears_count' =>0,
                    'grace_period_arrears' => 0,
                    'default_arrears' => 0,
                    'interest_balance' => 0,
                    'capital_balance' => 0,
                    'current_balance' => 0,
                    'facility_status' =>'settled'
                ];
                $facility->update($facility_data);
            }
            return true;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
