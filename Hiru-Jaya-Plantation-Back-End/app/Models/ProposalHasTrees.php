<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProposalHasTrees extends Model
{
    protected $table = 'proposal_has_trees';

    protected $fillable = [
        'plant_id',
        'proposal_id'
    ];

    public function plant(){
        return $this->belongsTo(Plant::class,'plant_id');
    }

    public function proposal(){
        return $this->belongsTo(Proposal::class,'proposal_id');
    }
}
