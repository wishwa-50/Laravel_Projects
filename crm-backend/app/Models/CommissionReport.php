<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionReport extends Model
{
    protected $fillable = [
        'proposal_id',
        'sales_person_has_hierarchy_id',
        'commission_amount'
    ];

    public function proposal(){
        return $this->belongsTo(Proposal::class,'proposal_id');
    }

    public function sales_person_has_hierarchy(){
        return $this->belongsTo(SalesPersonHasHierarchy::class,'sales_person_has_hierarchy_id');
    }
}
