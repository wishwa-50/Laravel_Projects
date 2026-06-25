<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\HolidayCalender;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\GroupLoan\app\Jobs\GroupLoanDayEndJob;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanOverPayment;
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
    use AmortizationScheduleTrait, PaymnetCalaculation, DefaultCalculationTrait, CompulsorySavings, PaymentTransaction, CalulateDebitRundOverPayment, PaymnetMigrationTrait, GetLoanDueBlance;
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
        try {
            $this->info($this->description);
            // Define initial variables
            $last_transaction_balance = 0;
            $transaction_category = "";
            // Fetch facilities to process
            $facilities = GroupLoanFacilityDetail::where('sync_status', '0')
                // ->where('id', 3178)
                // ->orderBy('id','desc')
                ->take(100)
                ->get();
            $this->output->progressStart(count($facilities));
            // Iterate through each facility
            foreach ($facilities as $facility) {
                // add ref_no to facilty details table
                $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
                $facility->ref_no = $ref_no;
                $facility->save();
                // document fee and services charges
                $charges = PaymentTransactionSummery::where('facility_code', $facility->facility_code)
                    ->whereIn('transaction_category', ['service_charges', 'document_fees'])
                    ->where('payment_type', 'cash')
                    ->get();
                foreach ($charges as $key => $charge) {
                    /* ** gl transaction ** */
                    $debit_entry = 'Installment Payment to Cashier (Curr Asset)';

                    $credit_entry = '';
                    $description = '';
                    $category = '';
                    switch ($charge->transaction_category) {
                        case 'document_fees':
                            $credit_entry = 'Document Fee';
                            $description = 'document charges for ' . $charge->facility_code;
                            $category = 'MLDC';
                            break;

                        case 'service_charges':
                            $credit_entry = 'Service Charge';
                            $description = 'service charge for ' . $charge->facility_code;
                            $category = 'MLSC';
                            break;

                        default:
                            return response()->json(['message' => 'Invalid transaction category.', 'status' => false], 400);
                    }

                    $model = 'Modules\GroupLoan\app\Models\GroupLoanProductGlMapping';
                    $amount = $charge->amount;
                    $dr_branch = $facility->customer->branch_id;
                    $cr_branch = $facility->customer->branch_id;
                    $cheque_no = NULL;
                    $date = $charge->date;
                    $created_by = 1;

                    $gl_transaction = $this->loanGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by);
                    if (!$gl_transaction['success']) {
                        // dd($gl_transaction['message']);
                    }

                    /* Inter Bank Transaction */
                    $from_branch = $facility->customer->branch_id;
                    $to_branch = $facility->customer->branch_id;
                    $description = $description . ' (IBT)';
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = 'DR';
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category . 'IT', $amount);

                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* ********************** */
                }

                // loan activation
                /* ** gl transaction ** */
                $debit_entry = 'Loan Stock (Curr Asset)';
                $credit_entry = 'Loan Activation';

                $model = 'Modules\GroupLoan\app\Models\GroupLoanProductGlMapping';
                $description = 'Loan Activation ' . $facility->facility_code;
                $category = 'MLLA';
                $amount = $facility->facility_amount;
                $dr_branch = $facility->customer->branch_id;
                $cr_branch = $facility->customer->branch_id;
                $cheque_no = '';
                $date = $facility->grunting_date;
                $created_by = 1;

                $gl_transaction = $this->loanGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by);

                if (!$gl_transaction['success']) {
                    // dd($gl_transaction['message']);
                }

                /* Inter Bank Transaction */
                $from_branch = $facility->customer->branch_id;
                $to_branch = $facility->customer->branch_id;
                $description = $description . ' (IBT)';
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = 'DR';
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category . 'IT', $amount);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */

                $no_of_periods = $facility->period;
                $due_date = $facility->grunting_date;
                $startDate = Carbon::parse($facility->grunting_date);
                $endDate = Carbon::parse('2024-10-11');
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
                    $this->SyncPaymentMigration($facility, $due_date, $i + 1);
                    $dueShedule = $this->MigrationDueBalance($facility, $i + 1);
                    if (intval($facility->current_balance) <= 0) {
                        $facility->update([
                            'arrears_amount' => 0,
                            'default_arrears' => 0,
                            'settled_date' => $due_date,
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
                    // Fetch overpayments and last transaction
                    $get_over_payments = GroupLoanOverPayment::where('facility_id', $facility->id)->latest('id')->first();
                    $get_last_transaction = PaymentTransactionSummery::where('facility_code', $facility->facility_code)
                        ->whereIn('transaction_category', ['weekly_installment', 'monthly_installment','by_weekly_installment'])
                        ->latest('id')->first();

                    if ($get_last_transaction) {
                        $last_transaction_balance = $get_last_transaction->balance;
                    }

                    // Calculate compulsory savings and default amounts
                    $compulsorySavings = $this->compulsorySavings($facility, 0, $get_last_transaction);
                    $default_amount = $this->defaultCalculation($facility, $compulsorySavings);
                    // Determine total amount, balances, and transaction data
                    if ($default_amount['default_amount'] > 0) {
                        $total_amount = $dueShedule['installment_amount'] + $compulsorySavings['latest_balance'] + $default_amount['default_amount'];
                        $default_balance = $default_amount['default_balance'];
                        $compulsory_saving_balance = $default_amount['compulsory_saving_balance'];
                        $interest_balance = $default_amount['interest_balance'];
                        $capital_balance = $default_amount['capital_balance'];
                        $last_transaction_balance = $default_amount['latest_balance'];
                    } else {
                        $total_amount = $dueShedule['installment_amount'] + $compulsorySavings['latest_balance'];
                        $default_balance = $compulsorySavings['default_balance'] ?? 0;
                        $compulsory_saving_balance = $compulsorySavings['compulsory_saving_balance'] ?? 0;
                        $interest_balance = $compulsorySavings['interest_balance'] ?? 0;
                        $capital_balance = $compulsorySavings['capital_balance'] ?? 0;
                        $last_transaction_balance = $compulsorySavings['latest_balance'];
                    }

                    // Create or update the payment transaction
                    $transaction = $this->payment_transaction(
                        $facility,
                        $dueShedule,
                        $last_transaction_balance,
                        $due_date,
                        $default_balance,
                        $compulsory_saving_balance,
                        $interest_balance,
                        $capital_balance,
                        $transaction_category
                    );

                    // Update arrears and due dates
                    $arrears_count = $total_amount / $dueShedule['installment_amount'];
                    $now_due_date = $facility->repayment_type == 'weekly' ? $due_date_week : $due_date_month;

                    $facility->update([
                        'due_date' => $now_due_date,
                        'arrears_amount' => $facility->arrears_amount + ($dueShedule['installment_amount'] + $compulsorySavings['compulsory_saving'] + $default_amount['default_amount']),
                        'arrears_count' => $facility->arrears_count + $arrears_count,
                        'grace_period_arrears' => $facility->grace_period_arrears + ($dueShedule['installment_amount'] + $compulsorySavings['compulsory_saving'] + $default_amount['default_amount']),
                        'default_arrears' => $facility->default_arrears + $default_amount['default_amount'],
                        'due_installment_count' => $facility->due_installment_count + 1,
                        'current_balance' => $facility->current_balance + $compulsorySavings['compulsory_saving'],
                    ]);

                    // Process overpayments if available
                    if ($get_over_payments !== null && $get_over_payments->amount > 0) {
                        $paymentData = $this->paymnetCalaculation($facility, $get_over_payments->amount, null);
                        $data = $this->CalulateDebitRundOverPayment($paymentData, $facility, $get_over_payments);
                    }
                }
                $paidAmount = $facility->total_payments;
                $interest = $facility->agreed_amount - $facility->facility_amount;
                $capital = $facility->facility_amount;
                // Deduct interest first
                if ($paidAmount >= $interest) {
                    $paidAmount -= $interest;
                    $interest = 0;
                } else {
                    $interest -= $paidAmount;
                    $paidAmount = 0;
                }

                // Deduct remaining amount from capital
                if ($paidAmount > 0) {
                    if ($paidAmount >= $capital) {
                        $paidAmount -= $capital;
                        $capital = 0;
                    } else {
                        $capital -= $paidAmount;
                        $paidAmount = 0;
                    }
                }
                // $overPaymentAmount = GroupLoanOverPayment::latest('id')->first();
                $facility->update([
                    'sync_status' => '1',
                    'capital_balance' => $capital,
                    'interest_balance' => $interest,
                    // 'over_payment' => $overPaymentAmount->amount ?? 0,
                ]);
                $this->balance_cal($facility->id, $facility->id, $due_date);
                $this->output->progressAdvance();
            }

            // Finish the progress bar
            $this->output->progressFinish();
            $this->info('Processing complete!');
        } catch (\Throwable $th) {
            // Handle errors
            dd($th);
        }
    }

    public function balance_cal($f_id, $id, $due_date)
    {
        PaymentTransactionSummery::where('facility_id', $f_id)->where('transaction_category', 'compulsory_saving')
            ->where('payment_type', 'debit')
            ->where('amount', 0)
            ->delete();

        PaymentTransactionSummery::where('facility_id', $f_id)->whereNotNull('receipt_no')
            ->update(['payment_type' => 'cash']);

        $facility = GroupLoanFacilityDetail::find($id);
        $paidAmount = $facility->total_payments;
        $arrears_amount = $facility->total_due - $paidAmount;
        if ($arrears_amount <= 0) {
            $arrears_amount = 0;
        }
        $current_balance = ($facility->agreed_amount + $facility->total_debit_note) - $facility->total_payments;
        if ($current_balance <= 0) {
            $current_balance = 0;
        }
        $records = PaymentTransactionSummery::where('facility_id', $f_id)
            ->whereNotIn('transaction_category', ['document_fees', 'service_charges'])
            ->orderBy('date', 'asc')
            ->get();
        $balance = 0;
        foreach ($records as $record) {
            if ($record->receipt_no) {
                if ($record->debit > 0) {
                    $balance -= $record->debit;
                }
                if ($record->credit > 0) {
                    $balance -= $record->credit;
                }
            } else {
                if ($record->debit > 0) {
                    $balance += $record->debit;
                }
                if ($record->credit > 0) {
                    $balance -= $record->credit;
                }
            }
            $record->balance = $balance;
            $record->save();
        }
        if ($facility->interest_balance == 0) {
            if ($facility->capital_balance == 0) {
                $facility->update([
                    'arrears_amount' => 0,
                    'default_arrears' => 0,
                    'settled_date' => $due_date,
                    'arrears_count' => 0,
                    // 'facility_status' => "settled",
                    'capital_balance' => 0,
                    'current_balance' => 0,
                    'interest_balance' => 0,
                ]);
            } else {
                $facility->update([
                    'arrears_amount' => $arrears_amount,
                    'grace_period_arrears' => $arrears_amount,
                    'current_balance' =>  $current_balance,
                ]);
            }
        } else {
            $facility->update([
                'arrears_amount' => $arrears_amount,
                'grace_period_arrears' => $arrears_amount,
                'current_balance' =>  $current_balance,
            ]);
        }
        $last_transaction_balance = PaymentTransactionSummery::where('facility_id', $f_id)
            ->whereNotIn('transaction_category', ['document_fees', 'service_charges'])
            ->latest('id')
            ->first();

        // if ($facility->period == $facility->due_installment_count) {
            if ($last_transaction_balance) {
                if ($last_transaction_balance->balance < 0) {
                    $facility->update([
                        'arrears_amount' => 0,
                        'default_arrears' => 0,
                        'over_payment' => abs($last_transaction_balance->balance),
                        'grace_period_arrears' => 0,
                        'arrears_count' => 0,
                        'capital_balance' => 0,
                        'interest_balance' => 0
                    ]);
                    $overPaymentAmount = GroupLoanOverPayment::latest('id')->first();
                    $overPaymentAmount->update([
                        'amount' => abs($last_transaction_balance->balance)
                    ]);
                }
            } else {
                $facility->update([
                    'over_payment' => 0,
                ]);
            }
        // }
    }
}
