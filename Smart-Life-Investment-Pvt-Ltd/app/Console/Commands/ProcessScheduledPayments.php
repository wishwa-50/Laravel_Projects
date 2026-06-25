<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceOtherPaymentHeader;
use Modules\Finance\app\Models\FinanceOtherSupplierPayment;
use Modules\Finance\app\Models\FinanceScheduledPayment;
use Modules\Finance\app\Models\FinanceScheduledPaymentList;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;

class ProcessScheduledPayments extends Command
{
    use FinanceGlTransactionTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'process:scheduled-payments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process scheduled payments';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::now()->toDateString();

        $payments = FinanceScheduledPayment::where('payment_date', $today)
            ->where('approve_status', 1)
            ->whereIn('status', ['pending', 'running'])
            ->get();

        if ($payments->isEmpty()) {
            $this->info('No scheduled payments found for today.');
            return;
        }

        foreach ($payments as $payment) {
            DB::beginTransaction();
            try {
                if ($payment->supplier_id) {
                    $voucher_no = FinanceOtherSupplierPayment::generateVoucherNo();
                } else {
                    $voucher_no = FinanceOtherPaymentHeader::generateVoucherNo();
                }
                FinanceScheduledPaymentList::create([
                    'scheduled_payment_id' => $payment->id,
                    'voucher_no' => $voucher_no,
                    'payment_amount' => $payment->payment_amount,
                    'scheduled_date' => $payment->payment_date,
                    'description' => $payment->description,
                ]);


                // /** Gl Transaction */
                // $ref_no = FinanceGlTransaction::maxReferenceNo()+1;
                // $glArray = [];

                // if ($payment->supplier_id) {
                //     foreach ($payment->details as $detail) {
                //         $glArray[] = [
                //             [
                //                 'gl_account_id' => $detail->debit_gl_id,
                //                 'transaction_type' => 'DR',
                //                 'amount' => $detail->amount,
                //                 'branch' => $detail->to_branch_id,
                //             ],
                //         ];
                //     }

                //     $glArray[] = [
                //         [
                //             'gl_account_id' => $payment->supplier->gl_id,
                //             'transaction_type' => 'CR',
                //             'amount' => $payment->payment_amount,
                //             'branch' => $payment->from_branch_id,
                //         ],
                //     ];
                // }

                // foreach ($glArray as $glGroup) {
                //     foreach ($glGroup as $gl) {
                //         $gl_transaction = $this->storeGlTransaction(
                //             $gl['gl_account_id'],
                //             $gl['branch'],
                //             $ref_no,
                //             $payment->description,
                //             $gl['transaction_type'],
                //             'SPD',
                //             $gl['amount'],
                //             ''
                //         );

                //         if (!$gl_transaction['success']) {
                //             return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                //         }

                //         /* Start Inter Bank Transaction */
                //         $from_branch = $payment->from_branch_id;
                //         $to_branch = $gl['branch'];
                //         $description = $payment->description;
                //         if ($from_branch != $to_branch) {
                //             $from_branch_transaction_type = $gl['transaction_type'];
                //             $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'SPDIT', $gl['amount']);

                //             if (!$interBranchGlTransaction['success']) {
                //                 return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                //             }
                //         }
                //         /* End Inter Bank Transaction */
                //     }
                // }

                // $this->approveOrRejectGlTransaction($ref_no, 1);
                // /** End Gl Transaction */

                $frequency = $payment->frequency;
                $next_date = Carbon::parse($payment->payment_date);

                switch ($frequency) {
                    case 'daily':
                        $next_date->addDay();
                        break;
                    case 'weekly':
                        $next_date->addWeek();
                        break;
                    case 'monthly':
                        $next_date->addMonth();
                        break;
                    case 'yearly':
                        $next_date->addYear();
                        break;
                    default:
                        throw new \Exception("Invalid frequency: $frequency");
                }

                $payment->update([
                    'status' => 'running',
                    'payment_date' => $next_date->toDateString(),
                ]);

                if ($payment->expiry_date <= now()) {
                    $payment->update([
                        'status' => 'expired',
                    ]);
                }

                DB::commit();
                $this->info($payment->description . ' processed successfully.');
            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Payment processing failed: ' . $e->getMessage());
            }
        }
    }
}
