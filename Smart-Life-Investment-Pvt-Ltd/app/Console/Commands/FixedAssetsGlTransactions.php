<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Models\FinanceFixedAsset;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceGoodsReceivedNoteDetail;
use Modules\Finance\app\Models\FinanceGoodsReceivedNoteHeader;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;

class FixedAssetsGlTransactions extends Command
{
    use FinanceGlTransactionTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gl-transactions:fixed-assets';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Starting Fixed Assets GL Transaction Process...........';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::beginTransaction();
        try {
            $this->info($this->description);
            // Fetch schedule payments to process
            $fixedAssets = FinanceFixedAsset::where('status', '0')
                // ->take(100)
                ->get();
            $this->output->progressStart(count($fixedAssets));
            // Iterate through each payment
            foreach ($fixedAssets as $fixedAsset) {
                $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
                $itemId = $fixedAsset->item_id;
                $grnDetails = FinanceGoodsReceivedNoteDetail::where('item_id', $itemId)->first();
                $glArray = [];
                if ($grnDetails) {
                    $grn_id = $grnDetails->grn_id;
                    $grn = FinanceGoodsReceivedNoteHeader::with('goods_received_note_details')->find($grn_id);

                    foreach ($grn->goods_received_note_details as $goods_received_note_detail) {
                        $glArray[] = [
                            [
                                'gl_account_id' => $goods_received_note_detail->item->inventory_gl_id,
                                'transaction_type' => 'DR',
                                'amount' => $goods_received_note_detail->gross_amount + (float)$goods_received_note_detail->tax_amount,
                            ],
                        ];
                    }

                    if ($grn->tax_gl_id && $grn->tax > 0) {
                        $glArray[] = [
                            [
                                'gl_account_id' => $grn->tax_gl_id,
                                'transaction_type' => 'CR',
                                'amount' => $grn->tax,
                            ],

                        ];
                    }

                    if ($grn->shipping_gl_id && $grn->shipping_cost > 0) {
                        $glArray[] = [
                            [
                                'gl_account_id' => $grn->shipping_gl_id,
                                'transaction_type' => 'DR',
                                'amount' => $grn->shipping_cost,
                            ],
                        ];
                    }

                    $glArray[] = [
                        [
                            'gl_account_id' => $grn->supplier->gl_id,
                            'transaction_type' => 'CR',
                            'amount' => $grn->total_amount,
                        ],
                    ];

                    // Supplier Payment GL Transaction
                    // $glArray[] = [
                    //     [
                    //         'gl_account_id' => $grn->supplier->gl_id,
                    //         'transaction_type' => 'DR',
                    //         'amount' => $grn->total_amount,
                    //     ],
                    //     [
                    //         'gl_account_id' => $request->gl_id,
                    //         'transaction_type' => 'CR',
                    //         'amount' => $grn->total_amount,
                    //     ]
                    // ];

                    foreach ($glArray as $glGroup) {
                        foreach ($glGroup as $gl) {
                            $gl_transaction = $this->storeMigrationGlTransaction(
                                $gl['gl_account_id'],
                                $grn->branch_id,
                                $ref_no,
                                $grn->reference,
                                $gl['transaction_type'],
                                'GRN',
                                $gl['amount'],
                                '',
                                $grn->approved_date,
                                $grn->approved_by
                            );

                            if (!$gl_transaction['success']) {
                                throw new \Exception('GL Transaction Failed');
                            }
                        }
                    }


                    $gl_transaction_approve = $this->approveOrRejectGlTransaction($ref_no, 1);

                    if (!$gl_transaction_approve['success']) {
                        return response()->json(['message' => $gl_transaction_approve['message'], 'status' => false], 500);
                    }

                    $grn->update([
                        'ref_no' => $ref_no,
                    ]);
                    
                }

                $this->scheduleDepreciation($fixedAsset);

                DB::commit();
                $fixedAsset->update([
                    'status' => '1',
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

        /**
     * Schedule Depreciation Calculation and Post GL Transaction.
     */
    private function scheduleDepreciation($fixedAsset)
    {
        $depreciationMethod = $fixedAsset->depreciation_method;
        $depreciationAmount = $this->calculateDepreciation($depreciationMethod, $fixedAsset);

        $lastDepreciationDate = $fixedAsset->last_depreciation_date ?? $fixedAsset->purchase_date;
        $nextDepreciationDate = Carbon::parse($lastDepreciationDate)->addMonth();

        $maxCatchUpMonths = 24;
        $monthsRun = 0;

        $glArray = [];
        while (Carbon::now()->gte($nextDepreciationDate) && $monthsRun < $maxCatchUpMonths) {

            $glArray = [
                [
                    'gl_account_id' => $fixedAsset->depreciation_id,
                    'transaction_type' => 'DR',
                    'amount' => $depreciationAmount,
                ],
                [
                    'gl_account_id' => $fixedAsset->accumilated_depreciation_id,
                    'transaction_type' => 'CR',
                    'amount' => $depreciationAmount,
                ],
            ];

            foreach ($glArray as $gl) {
                $gl_transaction = $this->storeMigrationGlTransaction(
                    $gl['gl_account_id'],
                    $fixedAsset->branch_id,
                    $fixedAsset->ref_no,
                    "Depreciation for {$fixedAsset->name} using method {$depreciationMethod}",
                    $gl['transaction_type'],
                    'FDE',
                    $gl['amount'],
                    '',
                    $nextDepreciationDate->format('Y-m-d'),
                    $fixedAsset->created_by
                );

                if (!$gl_transaction['success']) {
                    throw new \Exception('GL Transaction Failed');
                }

                $gl_transaction_approve = $this->approveOrRejectGlTransaction($fixedAsset->ref_no, 1);

                if (!$gl_transaction_approve['success']) {
                    return response()->json(['message' => $gl_transaction_approve['message'], 'status' => false], 500);
                }
            }

            $fixedAsset->increment('accumilated_depreciation_amount', $depreciationAmount, [
                'last_depreciation_date' => $nextDepreciationDate->format('Y-m-d'),
            ]);

            // $this->info("Depreciation posted for asset: {$fixedAsset->name} on {$nextDepreciationDate->format('Y-m-d')}");
            $nextDepreciationDate = $nextDepreciationDate->addMonth();
            $monthsRun++;
        }
    }

    /**
     * Calculate Depreciation based on Method.
     */
    public function calculateDepreciation($depreciationMethod, $fixedAsset)
    {
        $purchasePrice = $fixedAsset->cost_amount;
        $salvageValue = $fixedAsset->depreciation_amount;
        $usefulLife = $fixedAsset->life_time;
        $accumilatedDepreciation = $fixedAsset->accumilated_depreciation_amount;

        switch ($depreciationMethod) {
            case "1": // Declining Balance
                $bookValue = $purchasePrice - $accumilatedDepreciation;
                return $this->calculateDecliningBalanceDepreciation($bookValue, $salvageValue, $usefulLife);
            case "2": // Straight-Line
                return $this->calculateStraightLineDepreciation($purchasePrice, $salvageValue, $usefulLife);
            default:
                throw new \Exception("Unknown depreciation method.");
        }
    }

    /**
     * Calculate Straight-Line Depreciation.
     */
    public function calculateStraightLineDepreciation($purchasePrice, $salvageValue, $usefulLife)
    {
        $depreciableAmount = $purchasePrice - $salvageValue;
        return $depreciableAmount / $usefulLife;
    }

    /**
     * Calculate Declining Balance Depreciation.
     */
    public function calculateDecliningBalanceDepreciation($bookValue, $salvageValue, $usefulLife)
    {
        // Calculate declining balance rate
        $ratio = $salvageValue / $bookValue;
        $nthRoot = pow($ratio, 1 / $usefulLife);
        $rate = (1 - $nthRoot);

        // Depreciation for the current period
        $depreciation = $bookValue * $rate;
        $bookValue -= $depreciation;

        // Ensure book value does not drop below salvage value
        if ($bookValue < $salvageValue) {
            return $bookValue - $salvageValue;
        }

        return $depreciation;
    }
}
