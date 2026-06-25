<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\GroupLoan\app\Models\GroupLoanCharges;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;

class ChargesPaymentBusinessLoan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:charges-payment-business-loan';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $this->info('Processing charges payment...');

            $facilities = BusinessLoanFacilityDetails::whereIn('product_id',[4,5])->get();

            // get last inserted id from payment_transaction_summaries
            $lastId = DB::table('business_loan_payment_transaction_summeries')->max('id') ?? 0;

            foreach ($facilities as $facility) {
                $charges = [
                    [
                        'transaction_category' => 'document_charge',
                        'amount' => 400.00,
                        'debit' => 400.00,
                        'credit' => 0.00,
                        'receipt_no' => false,
                    ],
                    [
                        'transaction_category' => 'insurance_charge',
                        'amount' => $facility->facility_amount * 0.01,
                        'debit' => $facility->facility_amount * 0.01,
                        'credit' => 0.00,
                        'receipt_no' => false,
                    ],
                    [
                        'transaction_category' => 'document_charge',
                        'amount' => 400.00,
                        'debit' => 0.00,
                        'credit' => 400.00,
                        'receipt_no' => true,
                    ],
                    [
                        'transaction_category' => 'insurance_charge',
                        'amount' => $facility->facility_amount * 0.01,
                        'debit' => 0.00,
                        'credit' => $facility->facility_amount * 0.01,
                        'receipt_no' => true,
                    ],
                ];

                // track cumulative balance per facility
                $balance = 0;

                foreach ($charges as $charge) {
                    $receiptNo = null;

                    if ($charge['receipt_no']) {
                        $lastId++;
                        $receiptNo = 'BL/CH/' . str_pad($lastId, 7, '0', STR_PAD_LEFT);
                    }

                    // update balance first
                    $balance += $charge['debit'];
                    $balance -= $charge['credit'];

                    DB::table('business_loan_payment_transaction_summeries')->insert([
                        'facility_code'   => $facility->facility_code,
                        'facility_id'     => $facility->id,
                        'amount'          => $charge['amount'],
                        'receipt_no'      => $receiptNo,
                        'compulsory_saving' => 0,
                        'default_amount'  => 0,
                        'interest'        => 0,
                        'capital'         => 0,
                        'debit'           => $charge['debit'],
                        'credit'          => $charge['credit'],
                        'payment_type'    => $charge['debit'] ? 'debit' : 'cash',
                        'transaction_category' => $charge['transaction_category'],
                        'balance'         => $balance, // now cumulative
                        'status'          => 'confirm',
                        'date'            => $facility->inspection_date,
                        'created_by'      => 1,
                        'created_ip'      => request()->ip() ?? '127.0.0.1',
                        'created_at'      => $facility->inspection_date,
                        'updated_at'      => $facility->inspection_date,
                    ]);
                }
            }


            $this->info('Charges payment processed successfully.');
        } catch (\Throwable $th) {
            dd($th);
        }
    }
}
