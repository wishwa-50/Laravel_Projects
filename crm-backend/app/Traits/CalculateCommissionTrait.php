<?php

namespace App\Traits;

use App\Models\CommissionRate;
use App\Models\CommissionReport;
use App\Models\Hierarchy;
use App\Models\SalesPersonHasHierarchy;
use Illuminate\Support\Facades\DB;

trait CalculateCommissionTrait
{
    public function calculateAndStoreCommission($proposal)
    {
        $branch_id = (int) $proposal->sales_person->branch_id;
        $salesPersonId = (int) $proposal->sales_person->id;

        $commissionTypeId = (int) $proposal->commission_type_id;
        $baseAmount = (float) $proposal->proposed_total_paymment;

        //hamawelema sph ganna
        $salesPersonHierarchy = SalesPersonHasHierarchy::where('sales_person_id', $salesPersonId)
            ->where('branch_id', $branch_id)
            ->with('position')
            ->first();

        if (!$salesPersonHierarchy || !$salesPersonHierarchy->position) {
            return ['success' => false, 'message' => 'SalesPersonHasHierarchy not found for proposal salesperson in this branch.'];
        }

        $sales_person_order = (int) $salesPersonHierarchy->position->order;

        $rates = CommissionRate::where('commission_type_id', $commissionTypeId)
            ->with('hierarchy')
            ->get();

        if ($rates->isEmpty()) {
            return ['success' => false, 'message' => 'No commission rates found.'];
        }

        DB::beginTransaction();

        try {
            // mulinma normal widiht commission eka ganna
            $raw = [];
            foreach ($rates as $rate) {
                if (!$rate->hierarchy) continue;

                $raw[] = [
                    'order'  => (int) $rate->hierarchy->order,
                    'amount' => ($baseAmount * (float) $rate->rate) / 100.0,
                ];
            }

            // merge krnna madin awoth
            $merged = [];
            foreach ($raw as $item) {
                if ($item['order'] > $sales_person_order) {
                    $merged[$sales_person_order] = ($merged[$sales_person_order] ?? 0) + $item['amount'];
                } else {
                    $merged[$item['order']] = ($merged[$item['order']] ?? 0) + $item['amount'];
                }
            }

            /**
             * STEP 3: build [order => sales_person_has_hierarchy_id] by walking:
             * SPH (self) -> SPH (manager) -> SPH (top) using reporting_sales_person column
             */
            $orderToHolderId = [];
            $visitedSalesPersonIds = [];

            $current = $salesPersonHierarchy;

            while ($current && $current->position) {
                $spId = (int) $current->sales_person_id;

                if (isset($visitedSalesPersonIds[$spId])) break;
                $visitedSalesPersonIds[$spId] = true;

                $orderToHolderId[(int) $current->position->order] = (int) $current->id;


                $managerSalesPersonId = $current->reporting_sales_person;

                if (!$managerSalesPersonId) {
                    break; // top reached
                }

                $current = SalesPersonHasHierarchy::where('sales_person_id', (int) $managerSalesPersonId)
                    ->where('branch_id', $branch_id)
                    ->with('position')
                    ->first();

                if (!$current) {
                    break; // broken chain -> fallback later
                }
            }

            // STEP 4: traverse ekata anuwa holder
            foreach ($merged as $order => $amount) {
                $order = (int) $order;

                // keep old behavior: skip if hierarchy record missing
                $hierarchy = Hierarchy::where('order', $order)->first();
                if (!$hierarchy) continue;

                if ($order === $sales_person_order) {
                    $holderId = (int) $salesPersonHierarchy->id; // self
                } else {
                    // upper levels must come from chain; fallback to self if missing
                    $holderId = $orderToHolderId[$order] ?? (int) $salesPersonHierarchy->id;
                }

                CommissionReport::create([
                    'proposal_id' => $proposal->id,
                    'sales_person_has_hierarchy_id' => $holderId,
                    'commission_amount' => $amount,
                ]);
            }

            DB::commit();
            return ['success' => true];

        } catch (\Throwable $e) {
            DB::rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
