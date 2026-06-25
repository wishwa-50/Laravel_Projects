<?php

namespace App\Traits;

use App\Models\CommissionRate;
use App\Models\CommissionReport;
use App\Models\SalesPersonHasHierarchy;
use Illuminate\Support\Facades\DB;

trait CalculateCommissionTrait_old
{
    /**
     * Calculate and store commission records for a given proposal.
     *
     * @param  \App\Models\Proposal  $proposal
     * @return array  Commission summary (total + hierarchy breakdown)
     */
    public function calculateAndStoreCommission($proposal)
    {
        $sales_person_order = $proposal->sales_person->hierarchy->position->order;
        // dd($sales_person_order);
        // dd('here');
        $commissionTypeId = $proposal->commission_type['id'] ?? null;
        $salesPerson = $proposal->sales_person ?? null;
        // dd($salesPerson);
        $branch_id = $salesPerson->branch_id ?? null;
        $baseAmount = $proposal->proposed_total_paymment ?? 0;

        // dd($branch_id);
        if (!$commissionTypeId || !$salesPerson) {
            return [
                'success' => false,
                'message' => 'Commission type or sales person not found.',
            ];
        }

        // Load all commission rates for this type
        $rates = CommissionRate::where('commission_type_id', $commissionTypeId)->get();
        // dd($rates);

        if ($rates->isEmpty()) {
            return [
                'success' => false,
                'message' => 'No commission rates found for this type.',
            ];
        }

        DB::beginTransaction();

        try {
            $hierarchyCommissions = [];
            $total = 0;

            foreach ($rates as $rate) {
                $amount = ($baseAmount * $rate->rate) / 100;
                // dd($baseAmount);
                // Get hierarchy relation (optional)
                $salesPersonHierarchy = SalesPersonHasHierarchy::where('heirarchy_id', $rate->hierarchy_id)
                ->where('branch_id', $branch_id)
                ->first();

                // dd($proposal->id);
                // dd($salesPersonHierarchy);
                // dd($amount);
                // Store in CommissionReport
                CommissionReport::create([
                    'proposal_id' => $proposal->id,
                    'sales_person_has_hierarchy_id' => $salesPersonHierarchy->id ?? null,
                    'commission_amount' => $amount,
                ]);

                $hierarchyCommissions[] = [
                    'hierarchy_id' => $rate->hierarchy_id,
                    'rate' => $rate->rate,
                    'amount' => number_format($amount, 2, '.', ''),
                ];

                $total += $amount;
            }

            DB::commit();

            return [
                'success' => true,
                'total_commission' => number_format($total, 2, '.', ''),
                'hierarchy_commissions' => $hierarchyCommissions,
            ];

        } catch (\Throwable $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
