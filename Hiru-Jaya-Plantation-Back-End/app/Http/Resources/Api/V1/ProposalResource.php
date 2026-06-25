<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProposalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        if($this->plant_plan->id == 1){ // plant plan
                return [
                'id' => $this->id,
                'policy_code' => $this->policyCode(),
                'customer' => $this->customer,
                'sales_person' => $this->sales_person,
                'plant_plan' => $this->plant_plan,
                'commission_type' => $this->commission_type,
                'plant_type' => $this->plant_type,
                'plant_state' => $this->plant_state,
                'plant_quantity' => $this->plant_quantity,
                // 'tree_quantity' => $this->tree_quantity,
                // 'land_acres' => $this->land_acres,
                'proposed_total_paymment' => $this->proposed_total_paymment,
                'payment_type' => $this->payment_type,
                'no_of_installments' => $this->no_of_installments,
                'first_installment' => $this->first_installment,
                'monthly_installment' => $this->monthly_installment,
                'nominee_full_name' => $this->nominee_full_name,
                'nominee_dob' => $this->nominee_dob,
                'nominee_relationship' => $this->nominee_relationship,
                'nominee_nic' => $this->nominee_nic,
                'customer_signature' => $this->customer_signature,
                'status' => $this->status,
            ];
        }elseif($this->plant_plan->id == 2){ //tree plan
             return [
                'id' => $this->id,
                'policy_code' => $this->policyCode(),
                'customer' => $this->customer,
                'sales_person' => $this->sales_person,
                'plant_plan' => $this->plant_plan,
                'commission_type' => $this->commission_type,
                'plant_type' => $this->plant_type,
                'plant_state' => $this->plant_state,
                'trees' => $this->trees,
                // 'plant_quantity' => $this->plant_quantity,
                'tree_quantity' => $this->tree_quantity,
                // 'land_acres' => $this->land_acres,
                'proposed_total_paymment' => $this->proposed_total_paymment,
                'payment_type' => $this->payment_type,
                'no_of_installments' => $this->no_of_installments,
                'first_installment' => $this->first_installment,
                'monthly_installment' => $this->monthly_installment,
                'nominee_full_name' => $this->nominee_full_name,
                'nominee_dob' => $this->nominee_dob,
                'nominee_relationship' => $this->nominee_relationship,
                'nominee_nic' => $this->nominee_nic,
                'customer_signature' => $this->customer_signature,
                'status' => $this->status,
            ];
        }else{ //land plan
            return [
                'id' => $this->id,
                'customer' => $this->customer,
                'sales_person' => $this->sales_person,
                'plant_plan' => $this->plant_plan,
                'commission_type' => $this->commission_type,
                'plant_type' => $this->plant_type,
                'plant_state' => $this->plant_state,
                // 'plant_quantity' => $this->plant_quantity,
                // 'tree_quantity' => $this->tree_quantity,
                'land_acres' => $this->land_acres,
                'proposed_total_paymment' => $this->proposed_total_paymment,
                'payment_type' => $this->payment_type,
                'no_of_installments' => $this->no_of_installments,
                'first_installment' => $this->first_installment,
                'monthly_installment' => $this->monthly_installment,
                'nominee_full_name' => $this->nominee_full_name,
                'nominee_dob' => $this->nominee_dob,
                'nominee_relationship' => $this->nominee_relationship,
                'nominee_nic' => $this->nominee_nic,
                'customer_signature' => $this->customer_signature,
                'status' => $this->status,
            ];
        }




    }
}
