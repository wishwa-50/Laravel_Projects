<?php

namespace Modules\Leasings\app\Jobs;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Admin\app\Models\HolidayCalender;
use Modules\Leasings\app\Models\LeasingDayEnd;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingOverPayment;
use Modules\Leasings\app\Models\LeasingPaymentTransactionSummery;
use Modules\Leasings\app\Traits\LeasingInstallmentCalculationTrait;
use Modules\Leasings\app\Traits\LeasingInstallmentDueBalance;
use Modules\Leasings\app\Traits\LeasingLoanCalulateDebitRundOverPayment;
use Modules\Leasings\app\Traits\LeasingLoanCompulsorySavings;
use Modules\Leasings\app\Traits\LeasingLoanDefaultCalculation;
use Modules\Leasings\app\Traits\LeasingLoanPaymentTransaction;
use Modules\Leasings\app\Traits\LeasingLoanPaymnetCalaculation;

class LeasingDayEndJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, LeasingInstallmentDueBalance,LeasingLoanPaymentTransaction , LeasingLoanCalulateDebitRundOverPayment;

    /**
     * Create a new job instance.
     */

    protected $processDate;

    public function __construct($processDate)
    {
        $this->processDate = $processDate;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        // Log::info("LeasingDayEndJob executed on date: at " . now()->toDateTimeString());
        DB::beginTransaction();
        try {
            $today = Carbon::now();
            $due_date = $this->processDate;
            $last_transaction_balance = 0;
            $transaction_category = "";
            $due_date_month = Carbon::parse($this->processDate)->addMonth()->toDateString();
            $facilitys = LeasingFacilityDetail::whereIn('facility_status', ['activated'])
                ->where('due_date', $due_date)
                ->get();
            foreach ($facilitys as $facility) {
                $dueShedule = $this->leasing_installment_due_balane($facility, $facility->due_installment_count + 1);
                if ($facility->repayment_type == "monthly") {
                    $transaction_category = "monthly_installment";
                }else{
                    $transaction_category = "monthly_installment";
                }
                if (intval($facility->current_balance) <= 0) {
                    $facility->update([
                        'arrears_amount' => 0,
                        'default_arrears' => 0,
                        'settled_date' => $this->processDate,
                        'arrears_count' => 0,
                        'facility_status' => "settled",
                        'capital_balance' => 0,
                        'current_balance' => 0,
                        'interest_balance' => 0,
                        'due_installment_count' => 0
                    ]);
                } elseif ($facility->period == $facility->due_installment_count) {
                    $facility->update([
                        'facility_status' => "matured",
                    ]);
                }else{
                    $get_last_transaction = LeasingPaymentTransactionSummery::where('facility_id', $facility->facility_id)
                        ->whereIn('transaction_category', ['monthly_installment'])
                        ->where('status', 'confirm')
                        // ->where('installment_status', 'pending')
                        ->latest('id')->first();
                    $transaction = $this->LeasingLoanPayment_transaction($facility, $dueShedule, $get_last_transaction, $this->processDate, $transaction_category);
                    $debit_run = null;
                    $get_over_payments = LeasingOverPayment::where('facility_id', $facility->id)->latest('id')->first();
                    if ($get_over_payments !== null && $get_over_payments->amount > 0) {
                        $debit_run = $this->LeasingLoanCalulateDebitRundOverPayment($transaction, $get_over_payments, null, $transaction_category, $facility);
                    }
                    $totalPayments = $facility->total_payments;
                    $totalPaidCapital = $facility->total_paid_capital;
                    $totalPaidInterest = $facility->total_paid_interest;
                    //$totalPaidDefault = $facility->total_paid_default;
                    // $totalPaidSavings = $facility->total_paid_savings;
                    $due_date = $due_date_month;
                    $arrears_amount = 0;
                    $arrears_count = 0;
                    $grace_period_arrears = 0;
                    $default_arrears = 0;
                    $due_installment_count = $facility->due_installment_count + 1;
                    $compulsory_saving = 0;
                    $over_payment = 0;
                    $interest_balance = $facility->interest_amount - $totalPaidInterest;
                    $capital_balance = $facility->facility_amount - $totalPaidCapital;
                    $current_balance = ($facility->agreed_amount + $facility->total_debit_note) - $totalPayments;

                    if ($debit_run) {
                        if ($debit_run->balance > 0) {
                            $arrears_amount = $debit_run->balance;
                        } else {
                            $over_payment = abs($debit_run->balance);
                        }
                        $default_arrears = $debit_run->default_balance;
                    } else {
                        if ($transaction->balance > 0) {
                            $arrears_amount = $transaction->balance;
                        } else {
                            $over_payment = abs($transaction->balance);
                        }
                        $default_arrears = $transaction->default_balance;
                    }
                    $facility_data = [
                        'due_date' =>$due_date,
                        'arrears_amount' => round($arrears_amount + $default_arrears, 2, PHP_ROUND_HALF_UP),
                        'arrears_count' => $arrears_count,
                        'grace_period_arrears' =>  round($arrears_amount + $default_arrears, 2, PHP_ROUND_HALF_UP),
                        'default_arrears' =>  round($default_arrears, 2, PHP_ROUND_HALF_UP),
                        'interest_balance' => round($interest_balance, 2, PHP_ROUND_HALF_UP),
                        'capital_balance' => round($capital_balance, 2, PHP_ROUND_HALF_UP),
                        'current_balance' =>  round($current_balance, 2, PHP_ROUND_HALF_UP),
                        'over_payment' =>  round($over_payment, 2, PHP_ROUND_HALF_UP),
                        'due_installment_count' => $due_installment_count,
                    ];
                    $facility->update($facility_data);
                }
            }
            $dayEndData = [];
            $dayEndData['date'] = $this->processDate;
            $dayEndData['status'] = 'processed';
            $dayEndData['created_by'] = auth()->user()->id ?? 1;
            LeasingDayEnd::create($dayEndData);
            DB::commit();
            return response()->json(['message' => 'processed'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            $dayEndData['status'] = 'faild';
            $dayEndData['date'] = now();
            $dayEndData['error_message'] = $th->getMessage();
            LeasingDayEnd::create($dayEndData);
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }
}
