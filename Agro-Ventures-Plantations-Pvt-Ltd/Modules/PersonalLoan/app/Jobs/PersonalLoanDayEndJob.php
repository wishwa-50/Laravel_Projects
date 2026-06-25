<?php

namespace Modules\PersonalLoan\app\Jobs;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Admin\app\Models\HolidayCalender;
use Modules\GroupLoan\app\Models\GroupLoanPayment;
use Modules\GroupLoan\app\Traits\AmortizationScheduleTrait;
use Modules\GroupLoan\app\Traits\GetLoanDueBlance;
use Modules\PersonalLoan\app\Models\PersonalLoanDayEnd;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Modules\PersonalLoan\app\Models\PersonalLoanOverPayment;
use Modules\PersonalLoan\app\Models\PersonalLoanPaymentTransactionSummery;
use Modules\PersonalLoan\app\Traits\GetPersonalLoanDueBalance;
use Modules\PersonalLoan\app\Traits\PersonalLoanCalulateDebitRundOverPayment;
use Modules\PersonalLoan\app\Traits\PersonalLoanCompulsorySavings;
use Modules\PersonalLoan\app\Traits\PersonalLoanDefaultCalculation;
use Modules\PersonalLoan\app\Traits\PersonalLoanPaymentTransaction;
use Modules\PersonalLoan\app\Traits\PersonalLoanPaymnetCalaculation;

class PersonalLoanDayEndJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, GetPersonalLoanDueBalance, PersonalLoanPaymentTransaction, PersonalLoanCalulateDebitRundOverPayment;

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
        Log::info("PersonalLoanDayEndJob executed on date: at " . now()->toDateTimeString());
        DB::beginTransaction();
        try {
            $due_date = $this->processDate;
            $last_transaction_balance = 0;
            $transaction_category = "";
            $due_date_month = Carbon::parse($this->processDate)->addMonth()->toDateString();
            $due_date_week = Carbon::parse($this->processDate)->addWeek()->toDateString();
            $due_date_two_weeks = Carbon::parse($this->processDate)->addDays(14)->toDateString();
            $due_date_one_day = Carbon::parse($this->processDate)->addDay()->toDateString();

            $facilitys = PersonalLoanFacilityDetails::whereIn('facility_status',['activated'])
                ->where('due_date',$due_date)
                ->get();
            foreach ($facilitys as $facility) {
                $dueShedule = $this->getPersonalLoanDueBalance($facility, $facility->due_installment_count+1);
                if ($facility->repayment_type == "weekly") {
                    $transaction_category = "weekly_installment";
                } elseif ($facility->repayment_type == "monthly") {
                    $transaction_category = "monthly_installment";
                } elseif ($facility->repayment_type == "by_weekly") {
                    $transaction_category = "by_weekly_installment";
                } elseif ($facility->repayment_type == "daily") {
                    $transaction_category = 'daily_installment';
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
                }
                $is_holiday = HolidayCalender::where('holiday_date', $this->processDate)->first();
                if ($is_holiday) {
                    if ($is_holiday->type == "all" || $is_holiday->branch_id == $facility->customer->branch_id || $is_holiday->product == $facility->product_id) {
                        if ($facility->repayment_type == 'weekly') {
                            $due_date = $due_date_week;
                        } elseif ($facility->repayment_type == "by_weekly") {
                            $due_date = $due_date_two_weeks;
                        } elseif ($facility->repayment_type == "daily") {
                            $due_date = $due_date_one_day;
                        }
                        $facility->update(['due_date' => $due_date]);
                    }
                } else {
                    $get_last_transaction =PersonalLoanPaymentTransactionSummery::where('facility_code', $facility->facility_code)
                        ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment', 'by_weekly_installment', 'daily_installment'])
                        ->where('status', 'confirm')
                        ->latest('id')->first();
                    $debit_run = null;
                    $get_over_payments = PersonalLoanOverPayment::where('facility_id', $facility->id)->latest('id')->first();
                    $transaction = $this->PersonalLoanPayment_transaction($facility, $dueShedule, $get_last_transaction, $this->processDate, $transaction_category);
                    if ($get_over_payments !== null && $get_over_payments->amount > 0) {
                        $debit_run = $this->PersonalLoanCalulateDebitRundOverPayment($transaction, $get_over_payments, null, $transaction_category, $facility);
                    }
                    $totalPayments = $facility->total_payments;
                    $totalPaidCapital = $facility->total_paid_capital;
                    $totalPaidInterest = $facility->total_paid_interest;
                    //$totalPaidDefault = $facility->total_paid_default;
                    // $totalPaidSavings = $facility->total_paid_savings;

                    if ($facility->repayment_type == 'weekly') {
                        $now_due_date = $due_date_week;
                    } elseif ($facility->repayment_type == 'monthly') {
                        $now_due_date = $due_date_month;
                    } elseif ($facility->repayment_type == "by_weekly") {
                        $now_due_date = $due_date_two_weeks;
                    } elseif ($facility->repayment_type == "daily") {
                        $now_due_date = $due_date_one_day;
                    }
                    $due_date = $now_due_date;
                    $arrears_amount = 0;
                    $arrears_count = 0;
                    $grace_period_arrears = 0;
                    $default_arrears = 0;
                    $due_installment_count = $facility->due_installment_count + 1;
                    $compulsory_saving = 0;
                    $over_payment = 0;
                    $interest_balance = ($facility->agreed_amount - $facility->facility_amount) - $totalPaidInterest;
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
                        'due_date' => $now_due_date,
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
            PersonalLoanDayEnd::create($dayEndData);
            DB::commit();
            return response()->json(['message' => 'processed'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            $dayEndData['status'] = 'faild';
            $dayEndData['date'] = now();
            $dayEndData['error_message'] = $th->getMessage();
            PersonalLoanDayEnd::create($dayEndData);
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }
}
