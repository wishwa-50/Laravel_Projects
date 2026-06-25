<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\Finance\app\Models\FinanceFixedAsset;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;

class FixedAssetDepreciation extends Command
{
    use FinanceGlTransactionTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fixed-asset:depreciation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate and post monthly depreciation for fixed assets';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $fixedAssets = FinanceFixedAsset::where('status', 1)->get();

        foreach ($fixedAssets as $asset) {
            try {
                $this->scheduleDepreciation($asset);
            } catch (\Throwable $th) {
                $this->error("Error calculating depreciation for asset: {$asset->name}. Error: {$th->getMessage()}");
            }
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

        if (Carbon::now()->gte($nextDepreciationDate)) {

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
                $gl_transaction = $this->storeGlTransaction(
                    $gl['gl_account_id'],
                    $fixedAsset->branch_id,
                    $fixedAsset->ref_no,
                    "Depreciation for {$fixedAsset->name} using method {$depreciationMethod}",
                    $gl['transaction_type'],
                    'FDE',
                    $gl['amount'],
                    ''
                );

                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }

                $gl_transaction_approve = $this->approveOrRejectGlTransaction($fixedAsset->ref_no, 1);

                if (!$gl_transaction_approve['success']) {
                    return response()->json(['message' => $gl_transaction_approve['message'], 'status' => false], 500);
                }
            }

            $fixedAsset->increment('accumilated_depreciation_amount', $depreciationAmount, [
                'last_depreciation_date' => now(),
            ]);

            $this->info("Depreciation posted for asset: {$fixedAsset->name}");
        } else {
            $this->info("No depreciation due for asset: {$fixedAsset->name}");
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
        return round(($depreciableAmount / $usefulLife),2);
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

        return round($depreciation,2);
    }
}
