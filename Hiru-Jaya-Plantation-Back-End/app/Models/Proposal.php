<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    protected $fillable = [
        'customer_id',
        'sales_person_id',
        'plant_plan_id',
        'commission_type_id',
        'plant_type_id',
        'plant_state_id',
        'plant_quantity',
        'tree_quantity',
        'land_acres',
        'proposed_total_paymment',
        'payment_type',
        'no_of_installments',
        'first_installment',
        'monthly_installment',
        'nominee_full_name',
        'nominee_dob',
        'nominee_relationship',
        'nominee_nic',
        'customer_signature',
        'status'
    ];

    //relations
    public function customer(){
        return $this->belongsTo(Customer::class,'customer_id');
    }

    public function sales_person(){
        return $this->belongsTo(SalesPerson::class,'sales_person_id');
    }

    public function plant_plan(){
        return $this->belongsTo(PlantPlan::class,'plant_plan_id');
    }

    public function commission_type(){
        return $this->belongsTo(CommissionType::class,'commission_type_id');
    }

    public function plant_type(){
        return $this->belongsTo(PlantType::class,'plant_type_id');
    }

    public function plant_state(){
        return $this->belongsTo(PlantState::class,'plant_state_id');
    }

    public function trees(){
        return $this->hasMany(ProposalHasTrees::class,'proposal_id');
    }

    public function commission_reports(){
        return $this->hasMany(CommissionReport::class,'proposal_id');
    }

    public function policy(){
        return $this->hasOne(Policy::class,'proposal_id');
    }

    //methods
    public function policyCode(){
        $policy = Policy::where('proposal_id' , $this->id)->first();
        return $policy->policy_code ?? null;
    }
}
