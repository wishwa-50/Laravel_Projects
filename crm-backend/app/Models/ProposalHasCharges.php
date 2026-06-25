<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProposalHasCharges extends Model
{
    protected $fillable = [
        'proposal_id',
        'payment_type',
        'total_amount',
        'first_installment',
        'settled_amount',
        'installment_number',
        'next_due_date',
        'status'
    ];

    public function proposal(){
        return $this->belongsTo(Proposal::class,'proposal_id');
    }
}
