<?php

namespace App\Services\Api\V1;

use App\Enums\PolicyStatus;
use App\Enums\ProposalStatus;
use App\Models\CommissionType;
use App\Models\Plant;
use App\Models\PlantPlan;
use App\Models\Policy;
use App\Models\Proposal;


use App\Models\ProposalHasCharges;
use App\Models\ProposalHasTrees;
use App\Services\FilterService\QueryFilter;
use App\Traits\CalculateCommissionTrait;
use App\Traits\SaveImageTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class ProposalService
{
    use CalculateCommissionTrait;
    use SaveImageTrait;
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = Proposal::query();
            $proposalService = new QueryFilter();
            $proposal = $proposalService->apply($query, $filters)->get();

            return $proposal;
        } catch (\Throwable $th) {
            Log::error('proposal filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data)
    {

        try {
            $plant_plan = PlantPlan::findOrFail($data['plant_plan_id']);
            $commission_type = CommissionType::findOrFail($data['commission_type_id']);
            $plant_price = PlantPlan::findOrFail($data['plant_plan_id'])->price_per_plant;

            if ($data['plant_quantity'] == null) {
                $total_amount = $plant_price * $data['tree_quantity'];
            } else {
                $total_amount = $plant_price * $data['plant_quantity'];
            }

            if ($plant_plan->name === 'Plant Plan' && $commission_type->name !== 'Plant') {
                return 1;
            }
            if ($plant_plan->name === 'Tree Plan' && $commission_type->name === 'Plant') {
                return 2;
            }
            if ($plant_plan->name === 'Land Plan') {
                return 3;
            }
            if ($data['first_installment'] >= $data['proposed_total_paymment']) {
                return 4;
            }
            if ($total_amount != $data['proposed_total_paymment']) {
                return 5;
            }
            if ($plant_plan->name === 'Plant Plan') {

                if ($data['tree_quantity'] != null) {
                    return 6;
                }
            }
            if ($plant_plan->name === 'Tree Plan') {

                if ($data['plant_quantity'] != null) {
                    return 7;
                }
            }

            $signature_photo_Url = $this->saveBase64Image($data['customer_signature'], 'signature_photo');

            $proposal = new Proposal();
            $proposal->customer_id = $data['customer_id'];
            $proposal->sales_person_id = $data['sales_person_id'];
            $proposal->plant_plan_id = $data['plant_plan_id'];
            $proposal->plant_type_id = $data['plant_type_id'];
            $proposal->commission_type_id = $data['commission_type_id'];
            // $proposal->plant_state_id = $data['plant_state_id'];
            $proposal->plant_quantity = $data['plant_quantity'];
            $proposal->tree_quantity = $data['tree_quantity'];
            $proposal->land_acres = $data['land_acres'];
            $proposal->proposed_total_paymment = $data['proposed_total_paymment'];
            $proposal->payment_type = $data['payment_type'];
            $proposal->no_of_installments = $data['no_of_installments'];
            $proposal->first_installment = $data['first_installment'];
            $proposal->monthly_installment = $data['monthly_installment'];
            $proposal->nominee_full_name = $data['nominee_full_name'];
            $proposal->nominee_dob = $data['nominee_dob'];
            $proposal->nominee_relationship = $data['nominee_relationship'];
            $proposal->nominee_nic = $data['nominee_nic'];
            $proposal->customer_signature = $signature_photo_Url;
            $proposal->save();


            $policy = new Policy();
            $policy->policy_code = Policy::generateCode($data['plant_plan_id']);
            $policy->proposal_id = $proposal->id;
            $policy->save();

            $charge = new ProposalHasCharges();
            $charge->proposal_id = $proposal->id;
            $charge->payment_type = $data['payment_type'];
            $charge->total_amount = $data['proposed_total_paymment'];
            $charge->first_installment = $data['first_installment'];
            $charge->save();

            return $proposal;
        } catch (\Throwable $th) {
            Log::error('Proposal creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(Proposal $proposal, array $data)
    {
        try {
            $plant_plan = PlantPlan::findOrFail($data['plant_plan_id']);
            $commission_type = CommissionType::findOrFail($data['commission_type_id']);
            $plant_price = PlantPlan::findOrFail($data['plant_plan_id'])->price_per_plant;

            if ($data['plant_quantity'] == null) {
                $total_amount = $plant_price * $data['tree_quantity'];
            } else {
                $total_amount = $plant_price * $data['plant_quantity'];
            }

            if ($plant_plan->name === 'Plant Plan' && $commission_type->name !== 'Plant') {
                return 1;
            }
            if ($plant_plan->name === 'Tree Plan' && $commission_type->name === 'Plant') {
                return 2;
            }
            if ($plant_plan->name === 'Land Plan') {
                return 3;
            }
            if ($data['first_installment'] >= $data['proposed_total_paymment']) {
                return 4;
            }
            if ($total_amount != $data['proposed_total_paymment']) {
                return 5;
            }
            if ($plant_plan->name === 'Plant Plan') {

                if ($data['tree_quantity'] != null) {
                    return 6;
                }
            }
            if ($plant_plan->name === 'Tree Plan') {

                if ($data['plant_quantity'] != null) {
                    return 7;
                }
            }

            $data['customer_signature'] = $this->saveBase64Image($data['customer_signature'], 'signature_photo');
            $proposal->update($data);
            $proposal = Proposal::find($proposal->id);

            $charge = ProposalHasCharges::where('proposal_id', $proposal->id)->first();
            $charge->payment_type = $data['payment_type'];
            $charge->total_amount = $data['proposed_total_paymment'];
            $charge->first_installment = $data['first_installment'];
            $charge->save();

            return $proposal;
        } catch (\Throwable $th) {
            Log::error('Proposal update failed', ['error' => $th]);
            throw $th;
        }
    }

    public function approve(Proposal $proposal): Proposal
    {

        $proposal->status = ProposalStatus::APPROVED->value;
        $policy = Policy::where('proposal_id', $proposal->id)->first();
        $policy->policy_status = PolicyStatus::PROPOSAL_APPROVED->value;
        $proposal->save();
        $policy->save();
        // $this->calculateAndStoreCommission($proposal);
        return $proposal;
    }
    public function delete(Proposal $proposal): bool
    {
        try {
            return $proposal->delete();
        } catch (\Throwable $th) {
            Log::error('Proposal deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
