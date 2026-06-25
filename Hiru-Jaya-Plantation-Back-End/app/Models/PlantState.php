<?php

namespace App\Models;

use App\Models\Api\V1\District;
use App\Models\Api\V1\Province;
use Illuminate\Database\Eloquent\Model;

class PlantState extends Model
{
    protected $fillable = [
        'name',
        'address',
        'province_id',
        'district_id',
        'gnd',
        'expected_trees',
        'latitude',
        'longitude',
    ];

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function gn_division()
    {
        return $this->belongsTo(GnDivision::class, 'gnd');
    }

    public function plants()
    {
        return $this->hasMany(Plant::class, 'plant_state_id');
    }

    public function not_owned_plants()
    {
        return $this->hasMany(Plant::class, 'plant_state_id')->where('owned', 0);
    }
}
