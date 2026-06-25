<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    protected $fillable = [
        'name',
        'plant_code',
        'plant_type_id',
        'plant_state_id',
        'remark',
        'owned',
    ];

    public function plant_type()
    {
        return $this->belongsTo(PlantType::class, 'plant_type_id');
    }

    public function plant_state()
    {
        return $this->belongsTo(PlantState::class, 'plant_state_id');
    }

    public function proposalHasTrees()
    {
        return $this->hasMany(ProposalHasTrees::class, 'plant_id');
    }
}
