<?php

namespace App\Traits;

use App\Models\CommissionRate;
use App\Models\CommissionReport;
use App\Models\Hierarchy;
use App\Models\SalesPersonHasHierarchy;
use Illuminate\Support\Facades\DB;

trait CalculateCommissionTrait_old1
{
    /**
     * Calculate and store commission records for a given proposal.
     *
     * @param  \App\Models\Proposal  $proposal
     * @return array  Commission summary (total + hierarchy breakdown)
     */
    public function calculateAndStoreCommission($proposal)
    {
        $salesPersonHierarchy = $proposal->sales_person->hierarchy;  // salesperson’s current hierarchy record
        $sales_person_order = $salesPersonHierarchy->position->order;
        $branch_id = $proposal->sales_person->branch_id;
        $commissionTypeId = $proposal->commission_type_id;
        $baseAmount = $proposal->proposed_total_paymment;

        $rates = CommissionRate::where('commission_type_id', $commissionTypeId)
            ->with('hierarchy')
            ->get();

        if ($rates->isEmpty()) {
            return ['success' => false, 'message' => 'No commission rates found.'];
        }

        DB::beginTransaction();

        try {
            $raw = [];

            // STEP 1: calculate all level amounts
            foreach ($rates as $rate) {
                $raw[] = [
                    'hierarchy_id' => $rate->hierarchy_id,
                    'order' => $rate->hierarchy->order,
                    'amount' => ($baseAmount * $rate->rate) / 100,
                ];
            }

            // STEP 2: merge lower-level amounts upward
            $merged = [];

            foreach ($raw as $item) {
                if ($item['order'] > $sales_person_order) {
                    // lower level → add to salesperson’s level
                    $merged[$sales_person_order] = ($merged[$sales_person_order] ?? 0) + $item['amount'];
                } else {
                    // valid upper level
                    $merged[$item['order']] = ($merged[$item['order']] ?? 0) + $item['amount'];
                }
            }

            // STEP 3: store commissions
            foreach ($merged as $order => $amount) {

                // find hierarchy record by order
                $hierarchy = Hierarchy::where('order', $order)->first();

                if (!$hierarchy)
                    continue;

                // find a sales person in that branch holding that hierarchy
                $holder = SalesPersonHasHierarchy::where('branch_id', $branch_id)
                    ->where('heirarchy_id', $hierarchy->id)
                    ->first();

                // if nobody holds this position → credit to the salesperson of the proposal
                if (!$holder) {
                    $holder = $proposal->sales_person->hierarchy;
                }

                CommissionReport::create([
                    'proposal_id' => $proposal->id,
                    'sales_person_has_hierarchy_id' => $holder->id,
                    'commission_amount' => $amount,
                ]);
            }

            DB::commit();

            return ['success' => true];

        } catch (\Throwable $e) {
            // dd($e);
            DB::rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }


}
