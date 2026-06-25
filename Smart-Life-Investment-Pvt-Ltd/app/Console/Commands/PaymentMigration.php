<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\HolidayCalender;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\GroupLoan\app\Jobs\GroupLoanDayEndJob;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanOverPayment;
use Modules\GroupLoan\app\Models\PaidCapitalInterest;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;
use Modules\GroupLoan\app\Traits\AmortizationScheduleTrait;
use Modules\GroupLoan\app\Traits\CalulateDebitRundOverPayment;
use Modules\GroupLoan\app\Traits\CompulsorySavings;
use Modules\GroupLoan\app\Traits\DefaultCalculationTrait;
use Modules\GroupLoan\app\Traits\GetLoanDueBlance;
use Modules\GroupLoan\app\Traits\GetLoanScheduleForMigration;
use Modules\GroupLoan\app\Traits\PaymentTransaction;
use Modules\GroupLoan\app\Traits\PaymnetCalaculation;
use Modules\GroupLoan\app\Traits\PaymnetMigrationTrait;

class PaymentMigration extends Command
{
    use AmortizationScheduleTrait, PaymnetCalaculation, DefaultCalculationTrait, CompulsorySavings, PaymentTransaction, CalulateDebitRundOverPayment, PaymnetMigrationTrait, GetLoanDueBlance, FinanceGlTransactionTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:payment-migration';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Starting Payment Migration Process...........';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::beginTransaction();
        try {
            $this->info($this->description);
            // Define initial variables
            $last_transaction_balance = 0;
            $transaction_category = "";
            // Fetch facilities to process
            $facilities = GroupLoanFacilityDetail::where('sync_status', '0')
                // ->where('id',)
                // ->orderBy('id','desc')
                ->take(100)
                ->get();
            $this->output->progressStart(count($facilities));
            // Iterate through each facility
            foreach ($facilities as $facility) {

                /* ** gl transaction ** */
                $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
                $debit_entry = 'Loan Stock (Curr Asset)';
                $credit_entry = '';

                $branch_id = $facility->customer->branch_id;
                if ($branch_id == 1) {
                    $cr_gl_id = 2;
                } else if ($branch_id == 2) {
                    $cr_gl_id = 3;
                } else if ($branch_id == 3) {
                    $cr_gl_id = 4;
                } else if ($branch_id == 4) {
                    $cr_gl_id = 5;
                } else if ($branch_id == 5) {
                    $cr_gl_id = 6;
                } else if ($branch_id == 6) {
                    $cr_gl_id = 7;
                } else if ($branch_id == 7) {
                    $cr_gl_id = 1;
                }

                $model = 'Modules\GroupLoan\app\Models\GroupLoanProductGlMapping';
                $description = 'Loan Activation ' . $facility->facility_code;
                $category = 'MLA';
                $amount = $facility->facility_amount;
                $dr_branch = $facility->customer->branch_id;
                $cr_branch = $facility->customer->branch_id;
                $cheque_no = '';
                $date = $facility->grunting_date;
                $created_by = 1;

                $gl_transaction = $this->loanGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, null, $cr_gl_id);

                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }
                /*** gl transaction end ***/

                $due_date = $facility->grunting_date;
                $granting_date = Carbon::parse($facility->grunting_date);
                $center_day = $facility->center->center_day;
                if ($center_day) {
                    if ($facility->repayment_type == "weekly") {
                       $due_date = $granting_date->next($center_day)->toDateString();
                    }
                } else {
                    $due_date = $facility->grunting_date;
                }
                $no_of_periods = $facility->period;
                $startDate = Carbon::parse($facility->grunting_date);
                   $endDate = Carbon::parse('2025-08-18');
                if ($facility->repayment_type == "weekly") {
                    $transaction_category = "weekly_installment";
                    $periodCount = $startDate->diffInWeeks($endDate);
                } elseif ($facility->repayment_type == "monthly") {
                    $transaction_category = "monthly_installment";
                    $periodCount = $startDate->diffInMonths($endDate);
                }
                if ($periodCount > $no_of_periods) {
                    $periods = $no_of_periods;
                } else {
                    $periods = $periodCount;
                }

                for ($i = 0; $i < $periods; $i++) {
                    if ($facility->repayment_type == "weekly") {
                        $due_date = Carbon::parse($due_date)->addWeek()->toDateString();
                        $due_date_week = $due_date;
                    } elseif ($facility->repayment_type == "monthly") {
                        $due_date = Carbon::parse($due_date)->addMonth()->toDateString();
                        $due_date_month = $due_date;
                    } elseif ($facility->repayment_type == "by_weekly") {
                        $due_date = Carbon::parse($due_date)->addweek(2)->toDateString();
                        $due_date_by_weekly = $due_date;
                    } elseif ($facility->repayment_type == "daily") {
                        $due_date = Carbon::parse($due_date)->addDay()->toDateString();
                        $due_date_daily = $due_date;
                    }
                    $is_holiday = HolidayCalender::where('holiday_date', $due_date)->first();
                    if ($is_holiday) {
                        if ($is_holiday->type == "all" || $facility->customer->branch_id) {
                            if ($facility->repayment_type == 'weekly') {
                                $due_date = Carbon::parse($due_date)->addWeek()->toDateString();
                                $due_date_week = $due_date;
                            }
                        }
                    }
                    // if ($i + 1 <= 32) {
                        $this->SyncPaymentMigration($facility, $due_date, $i + 1);
                        $dueShedule = $this->MigrationDueBalance($facility, $i+1);

                        $get_last_transaction = PaymentTransactionSummery::where('facility_id', $facility->id)
                        ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment','by_weekly_installment'])
                        ->where('status', 'confirm')
                        ->latest('id')->first();
                        $transaction = $this->payment_transaction($facility, $dueShedule, $get_last_transaction, $due_date, $transaction_category, true);
                        $debit_run = null;
                        if ($transaction) {
                            $get_over_payments = GroupLoanOverPayment::where('facility_id', $facility->id)->latest('id')->first();
                            if ($get_over_payments !== null && $get_over_payments->amount > 0) {
                                $debit_run = $this->CalulateDebitRundOverPayment($transaction, $get_over_payments, null, $transaction_category, $facility);
                                $debit_run = $debit_run['data'];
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
                            $now_due_date = $due_date_by_weekly;
                        } elseif ($facility->repayment_type == "daily") {
                            $now_due_date = $due_date_daily;
                        }
                        $final_due_date = $now_due_date;
                        $arrears_amount = 0;
                        $arrears_count = 0;
                        $default_arrears = 0;
                        $due_installment_count = $facility->due_installment_count + 1;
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
                            'due_date' => $final_due_date,
                            'arrears_amount' => $arrears_amount + $default_arrears,
                            'arrears_count' => $arrears_count,
                            'grace_period_arrears' => $arrears_amount + $default_arrears,
                            'default_arrears' => $default_arrears,
                            'interest_balance' => $interest_balance,
                            'capital_balance' => $capital_balance,
                            'current_balance' => $current_balance,
                            'over_payment' => $over_payment,
                            'due_installment_count' => $due_installment_count,
                        ];
                        $facility->update($facility_data);
                    // }
                }

                if (intval($facility->current_balance) <= 0) {
                    $facility->update([
                        'arrears_amount' => 0,
                        'default_arrears' => 0,
                        'settled_date' => $final_due_date,
                        'arrears_count' => 0,
                        'facility_status' => "settled",
                        'capital_balance' => 0,
                        'current_balance' => 0,
                        'interest_balance' => 0,
                        // 'due_installment_count' => 0
                    ]);
                } elseif ($facility->period == $facility->due_installment_count) {
                    $facility->update([
                        'maturity_date' => $final_due_date,
                        'facility_status' => "matured",
                    ]);
                }
                //latest_payments
                $this->calculate_late_payments($facility);
                DB::commit();
                $this->updateFacilityData($facility->id);
                $this->output->progressAdvance();
            }
            // Finish the progress bar
            $this->output->progressFinish();
            $this->info('Processing complete!');
        } catch (\Throwable $th) {
            DB::rollBack();
        }
    }

    public function updateFacilityData($id)
    {
        try {
            $facilitydata = GroupLoanFacilityDetail::where('id', $id)->get();
            foreach ($facilitydata as $facility) {
                $get_last_transaction = PaymentTransactionSummery::where('facility_id', $facility->id)
                    ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment','by_weekly_installment'])
                    ->where('status', 'confirm')
                    ->latest('id')->first();
                $get_last_transaction2 = PaymentTransactionSummery::where('facility_id', $facility->id)
                    ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment','by_weekly_installment'])
                    ->where('status', 'confirm')
                    ->where('payment_type', 'debit')
                    ->latest('id')->first();
                $due_date = $get_last_transaction2?$get_last_transaction2->date : $facility->due_date;
                if ($facility->repayment_type == "weekly") {
                    $due_date = Carbon::parse($due_date)->addWeek()->toDateString();
                } elseif ($facility->repayment_type == "monthly") {
                    $due_date = Carbon::parse($due_date)->addMonth()->toDateString();
                } elseif ($facility->repayment_type == "by_weekly") {
                    $due_date = Carbon::parse($due_date)->addweek(2)->toDateString();
                } elseif ($facility->repayment_type == "daily") {
                    $due_date = Carbon::parse($due_date)->addDay()->toDateString();
                }

                $totalPayments = $facility->total_payments;
                $totalPaidCapital = $facility->total_paid_capital;
                $totalPaidInterest = $facility->total_paid_interest;
                $default_arrears = 0;
                $over_payment = 0;
                $interest_balance = ($facility->agreed_amount - $facility->facility_amount) - $totalPaidInterest;
                $capital_balance = $facility->facility_amount - $totalPaidCapital;
                $current_balance = $get_last_transaction->balance;
                if ($current_balance <= 0) {
                    $over_payment = abs($current_balance);
                    $arrears_amount = 0;
                    $current_balance = 0;
                    $interest_balance = 0;
                    $capital_balance = 0;
                } else {
                    $arrears_amount = $get_last_transaction->balance;
                    $current_balance = ($facility->agreed_amount + $facility->total_debit_note) - $totalPayments;
                }
                $facility_data = [
                    'arrears_amount' => $arrears_amount,
                    'grace_period_arrears' => $arrears_amount,
                    'interest_balance' => $interest_balance,
                    'capital_balance' => $capital_balance,
                    'current_balance' => $current_balance,
                    'over_payment' => $over_payment,
                    'sync_status' => '1',
                    'due_date'=> $due_date,
                ];
                $facility->update($facility_data);

                $interest_balance = ($facility->agreed_amount - $facility->facility_amount) - $totalPaidInterest;
                $capital_balance = $facility->facility_amount - $totalPaidCapital;
                $total_balance = $interest_balance + $capital_balance;
                if ($current_balance > 0) {
                    if ($current_balance != $total_balance) {
                        $bal_amount = $current_balance - $total_balance;
                        if ($bal_amount > 0) {
                            $records = PaidCapitalInterest::where('facility_id', $facility->id)
                                ->orderBy('id', 'desc')
                                ->get();
                            $balanceAmount = $bal_amount;
                            foreach ($records as $record) {
                                if ($balanceAmount > 0) {
                                    if ($balanceAmount >= $record->paid_capital) {
                                        $balanceAmount -= $record->paid_capital;
                                        $record->paid_capital = 0;
                                    } else {
                                        $record->paid_capital -= $balanceAmount;
                                        $balanceAmount = 0;
                                    }
                                }
                                if ($balanceAmount > 0) {
                                    if ($balanceAmount >= $record->paid_interest) {
                                        $balanceAmount -= $record->paid_interest;
                                        $record->paid_interest = 0;
                                    } else {
                                        $record->paid_interest -= $balanceAmount;
                                        $balanceAmount = 0;
                                    }
                                }
                                PaidCapitalInterest::where('id', $record->id)
                                    ->update([
                                        'paid_capital' => $record->paid_capital,
                                        'paid_interest' => $record->paid_interest
                                    ]);
                                if ($balanceAmount <= 0) {
                                    break;
                                }
                            }
                        }
                    }
                }
            }
            $this->updateAfterBalance($id);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function updateAfterBalance($id)
    {
        try {
            $facilitydata = GroupLoanFacilityDetail::where('id', $id)->get();
            foreach ($facilitydata as $facility) {

                $get_last_transaction = PaymentTransactionSummery::where('facility_id', $facility->id)
                    ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment','by_weekly_installment'])
                    ->where('status', 'confirm')
                    ->latest('id')->first();
                $totalPayments = $facility->total_payments;
                $totalPaidCapital = $facility->total_paid_capital;
                $totalPaidInterest = $facility->total_paid_interest;
                $default_arrears = 0;
                $over_payment = 0;
                $interest_balance = ($facility->agreed_amount - $facility->facility_amount) - $totalPaidInterest;
                $capital_balance = $facility->facility_amount - $totalPaidCapital;
                $current_balance = $get_last_transaction->balance;
                if ($current_balance <= 0) {
                    $over_payment = abs($current_balance);
                    $arrears_amount = 0;
                    $current_balance = 0;
                    $interest_balance = 0;
                    $capital_balance = 0;
                } else {
                    $arrears_amount = $get_last_transaction->balance;
                    $current_balance = ($facility->agreed_amount + $facility->total_debit_note) - $totalPayments;
                }
                $facility_data = [
                    'arrears_amount' => $arrears_amount,
                    'grace_period_arrears' => $arrears_amount,
                    'interest_balance' => $interest_balance,
                    'capital_balance' => $capital_balance,
                    'current_balance' => $current_balance,
                    'over_payment' => $over_payment,
                    'sync_status' => '1'
                ];
                $facility->update($facility_data);
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
