<?php

namespace App\Services\Api\V1;

use App\Enums\PolicyStatus;
use App\Models\Plant;
use App\Models\PlantState;
use App\Models\Policy;


use App\Models\ProposalHasTrees;
use App\Services\FilterService\QueryFilter;
use App\Traits\CalculateCommissionTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Throwable;


class PolicyService
{
    use CalculateCommissionTrait;
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = Policy::query();
            $policyService = new QueryFilter();
            $policies = $policyService->apply($query, $filters)->get();

            return $policies;
        } catch (\Throwable $th) {
            Log::error('policies filter failed', ['error' => $th]);
            throw $th;
        }
    }

    // public function create(array $data): Policy
    // {

    //     try {
    //         $policy = new Policy();
    //         $policy->name = $data['name'];
    //         $policy->code = $data['code'];
    //         $policy->save();
    //         return $policy;
    //     } catch (\Throwable $th) {
    //         Log::error('Policy creation failed', ['error' => $th]);
    //         throw $th;
    //     }
    // }

    public function update(Policy $policy, array $data): Policy
    {
        try {

            $policy->update($data);
            $policy = Policy::find($policy->id);

            return $policy;
        } catch (\Throwable $th) {
            Log::error('Policy update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(Policy $policy): bool
    {
        try {
            return $policy->delete();
        } catch (\Throwable $th) {
            Log::error('Policy deletion failed', ['error' => $th]);
            throw $th;
        }
    }

    public function issue_agreement(Policy $policy)
    {
        $today = Carbon::today()->format('Y-m-d');
        $policy->agreement_issue_date = $today;
        $policy->policy_status = PolicyStatus::AGREEMENT_ISSUED->value;
        $policy->save();
    }

    public function approve_agreement(Policy $policy): bool
    {
        $policy->policy_status = PolicyStatus::AGREEMENT_APPROVED->value;
        $policy->agreement_status = 1;
        $proposal = $policy->proposal;
        $commission = $this->calculateAndStoreCommission($proposal);
        if ($commission['success']) {
            $policy->save();
            return true;
        } else {
            return false;
        }
    }

    public function issue_ownership_certificate(Policy $policy): int
    {
        $agreementDate = Carbon::parse($policy->agreement_issue_date);
        $allowedDate = $agreementDate->addDays(120);

        if ($policy->policy_status != PolicyStatus::AGREEMENT_APPROVED->value) {
            return 1;
        }
        if (Carbon::now()->lt($allowedDate)) {
            return 2;
        }

        $policy->policy_status = PolicyStatus::OWNERSHIP_CERTIFICATE_ISSUED->value;
        $policy->save();
        return 200;
    }

    public function approve_ownership_certificate(Policy $policy, array $data): int
    {
        $plant_state_id = $data['plant_state_id'];
        $proposal = $policy->proposal;
        $tree_count = $proposal->tree_quantity;

        if ($policy->policy_status != PolicyStatus::OWNERSHIP_CERTIFICATE_ISSUED->value) {
            return 1;
        }
        // Use transaction with row locking to prevent race conditions
        $trees = Plant::where('plant_state_id', $plant_state_id)
            ->where('owned', 0)
            ->lockForUpdate()
            ->take($tree_count)
            ->get();

        if ($trees->count() < $tree_count) {
            return 2;
        }

        // Assign trees to proposal and mark as owned
        $proposalHasTreesData = $trees->map(function ($tree) use ($proposal) {
            return [
                'proposal_id' => $proposal->id,
                'plant_id' => $tree->id,
            ];
        })->toArray();

        ProposalHasTrees::insert($proposalHasTreesData);

        Plant::whereIn('id', $trees->pluck('id'))->update(['owned' => 1]);

        $policy->policy_status = PolicyStatus::OWNERSHIP_CERTIFICATE_APPROVED->value;
        $policy->ownership_cerificate_status = 1;
        $policy->save();

        return 200;
    }

    public function reject_policy(Policy $policy){
        $policy->policy_status = PolicyStatus::REJECTED->value;
        $policy->save();
        return 200;
    }

}
