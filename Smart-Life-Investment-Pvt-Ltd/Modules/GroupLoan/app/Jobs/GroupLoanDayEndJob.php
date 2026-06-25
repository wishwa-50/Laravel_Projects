<?php

namespace Modules\GroupLoan\app\Jobs;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Admin\app\Models\HolidayCalender;
use Modules\GroupLoan\app\Models\GroupLoanDayEnd;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanOverPayment;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;
use Modules\GroupLoan\app\Traits\AmortizationScheduleTrait;
use Modules\GroupLoan\app\Traits\CalulateDebitRundOverPayment;
use Modules\GroupLoan\app\Traits\CompulsorySavings;
use Modules\GroupLoan\app\Traits\DefaultCalculationTrait;
use Modules\GroupLoan\app\Traits\GetLoanDueBlance;
use Modules\GroupLoan\app\Traits\PaymentTransaction;
use Modules\GroupLoan\app\Traits\PaymnetCalaculation;

class GroupLoanDayEndJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, AmortizationScheduleTrait, PaymnetCalaculation, DefaultCalculationTrait, CompulsorySavings, PaymentTransaction, CalulateDebitRundOverPayment, GetLoanDueBlance;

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
        Log::info("GroupLoanDayEndJob executed on date: {$this->processDate} at " . now()->toDateTimeString());
        DB::beginTransaction();
        try {
            // dd($this->processDate);
            $today = Carbon::now();
            $due_date = $this->processDate;
            $last_transaction_balance = 0;
            $transaction_category = "";
            $due_date_month = Carbon::parse($this->processDate)->addMonth()->toDateString();
            $due_date_week = Carbon::parse($this->processDate)->addWeek()->toDateString();
            $due_date_two_weeks = Carbon::parse($this->processDate)->addDays(14)->toDateString();
            $due_date_one_day = Carbon::parse($this->processDate)->addDay()->toDateString();
            $facilitys = GroupLoanFacilityDetail::whereIn('facility_status', ['activated'])
            ->where('due_date', '<=', $this->processDate)
            // ->take(150)
            ->get();
            foreach ($facilitys as $facility) {
                // if ($facility->arrears_amount > 0) {
                //     $this->processDefaultCalculation($facility);
                // }
                if ($facility->due_date == $this->processDate) {
                    $dueShedule = $this->MigrationDueBalance($facility, $facility->due_installment_count + 1);
                    if ($facility->repayment_type == "weekly") {
                        $transaction_category = "weekly_installment";
                    } elseif ($facility->repayment_type == "monthly") {
                        $transaction_category = "monthly_installment";
                    } elseif ($facility->repayment_type == "by_weekly") {
                        $transaction_category = "by_weekly_installment";
                    } elseif ($facility->repayment_type == "daily") {
                        $transaction_category = 'daily_installment';
                    }
                    $current_balance = ($facility->agreed_amount + $facility->total_debit_note) - $facility->total_payments;
                    if (intval($current_balance) <= 0) {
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
                        $get_last_transaction = PaymentTransactionSummery::where('facility_code', $facility->facility_code)
                            ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment','by_weekly_installment'])
                            ->where('status', 'confirm')
                            // ->where('installment_status', 'pending')
                            ->latest('id')->first();

                        $transaction = $this->payment_transaction($facility, $dueShedule, $get_last_transaction, $this->processDate, $transaction_category, true);

                        $debit_run = null;
                        $get_over_payments = GroupLoanOverPayment::where('facility_id', $facility->id)->latest('id')->first();
                        if ($get_over_payments !== null && $get_over_payments->amount > 0) {
                            $debitRun = $this->CalulateDebitRundOverPayment($transaction, $get_over_payments, null, $transaction_category, $facility);
                            $debit_run = $debitRun['data'];
                            if (!$debitRun['success']) {
                                return ['success' => false, 'message' => $debitRun['message']];
                            }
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
                        $arrears_count = intval($arrears_amount / $facility->installment);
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
            }
            $dayEndData = [];
            $dayEndData['date'] = $this->processDate;
            $dayEndData['status'] = 'processed';
            $dayEndData['created_by'] = auth()->user()->id ?? 1;
            GroupLoanDayEnd::create($dayEndData);
            Log::info("GroupLoanDayEndJob completed on date: {$this->processDate} at " . now()->toDateTimeString());
            DB::commit();
            return response()->json(['message' => 'processed'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            $dayEndData['status'] = 'faild';
            $dayEndData['date'] = now();
            $dayEndData['error_message'] = $th->getMessage();
            GroupLoanDayEnd::create($dayEndData);
            Log::info("GroupLoanDayEndJob Error on date: {$this->processDate} at " . now()->toDateTimeString());
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }
}
