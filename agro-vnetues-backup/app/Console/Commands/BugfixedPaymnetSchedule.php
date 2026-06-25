<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanOverPayment;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;

class BugfixedPaymnetSchedule extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:bugfixed-paymnet-Schedule';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Starting Schedule Process...........';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::beginTransaction();
        try {
            $this->info($this->description);
            $facilities = GroupLoanFacilityDetail::whereIn('facility_status', ['settled'])
                // ->where('id', 1300)
                ->get();
            $this->output->progressStart(count($facilities));
            foreach ($facilities as $facility) {
                $interest_amount = $facility->agreed_amount - $facility->facility_amount;
                $capital_amount = $facility->facility_amount;
                $paymnet_transaction = PaymentTransactionSummery::where('facility_id', $facility->id)->whereIn('payment_type', ['debit'])->get();
                $transaction_due_interest = $paymnet_transaction->sum('interest');
                $transaction_due_capital = $paymnet_transaction->sum('capital');

                $diff_interest = round($interest_amount - $transaction_due_interest, 2, 0);
                $diff_capital = round($capital_amount -  $transaction_due_capital, 2, 0);

                $update_last_record = PaymentTransactionSummery::where('facility_id', $facility->id)
                    ->whereIn('payment_type', ['debit'])
                    ->latest('id')
                    ->first();
                $total_debit = $update_last_record->interest + $update_last_record->capital;
                $diff_toatal = round($update_last_record->debit - $total_debit, 2.0);
                $balance = $update_last_record->balance -  $diff_toatal;
                // dd($balance);
                if ($update_last_record) {
                    $update_last_record->update([
                        'interest' => $update_last_record->interest + $diff_interest,
                        'capital' => $update_last_record->capital + $diff_capital,
                        'debit' => $total_debit,
                        'balance' => $balance,
                    ]);
                }
                if ($balance < 0) {
                    $facility->update([
                        'over_payment' => abs($balance),
                    ]);
                    $overPayment = GroupLoanOverPayment::where('facility_id', $facility->id)->latest('id')->first();
                    $overPayment->update([
                        'amount' => abs($balance),
                    ]);
                }
                $this->output->progressAdvance();
            }
            $this->output->progressFinish();
            $this->info('Processing complete!');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
    }
}
