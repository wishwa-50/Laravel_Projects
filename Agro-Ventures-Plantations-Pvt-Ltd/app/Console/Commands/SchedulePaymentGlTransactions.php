<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceScheduledPaymentList;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;

class SchedulePaymentGlTransactions extends Command
{
    use FinanceGlTransactionTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gl-transactions:schedule-payment';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Starting Schedule Payment GL Transaction Process...........';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::beginTransaction();
        try {
            $this->info($this->description);
            // Fetch schedule payments to process
            $scheduledPayments = FinanceScheduledPaymentList::with('details')
                ->where('sync_status', '0')
                ->take(100)
                ->get();
            $this->output->progressStart(count($scheduledPayments));
            // Iterate through each payment
            foreach ($scheduledPayments as $payment) {
                $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
                foreach ($payment->details as $detail) {
                    $glArray[] = [
                        [
                            'gl_account_id' => $detail->debit_gl_id,
                            'transaction_type' => 'DR',
                            'amount' => $detail->amount,
                            'branch' => $detail->to_branch_id,
                        ],
                    ];
                }

                if ($payment->payment_method == 'cash') {
                    $branch = $payment->scheduled_payment->from_branch_id;
                } else {
                    $branch = $payment->bank_account->branch_id;
                }

                $glArray[] = [
                    [
                        'gl_account_id' => $payment->credit_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $payment->paid_amount,
                        'branch' => $branch ?? 1,
                    ]
                ];

                foreach ($glArray as $glGroup) {
                    foreach ($glGroup as $gl) {
                        $gl_transaction = $this->storeMigrationGlTransaction(
                            $gl['gl_account_id'],
                            $gl['branch'],
                            $ref_no,
                            $payment->description,
                            $gl['transaction_type'],
                            'SCP',
                            $gl['amount'],
                            '',
                            $payment->payment_date,
                            $payment->created_by
                        );

                        if (!$gl_transaction['success']) {
                            throw new \Exception('GL Transaction Failed');
                        }
                    }
                }

                $this->approveOrRejectGlTransaction($payment->ref_no, 1);

                DB::commit();
                $payment->update([
                    'sync_status' => '1',
                    'ref_no' => $ref_no,
                ]);
                $this->output->progressAdvance();
            }
            // Finish the progress bar
            $this->output->progressFinish();
            $this->info('Processing complete!');
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
        }
    }
}
