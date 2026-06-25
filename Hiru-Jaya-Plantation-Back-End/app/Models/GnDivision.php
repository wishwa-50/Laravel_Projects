<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Api\V1\Province;
use App\Models\Api\V1\District;

class GnDivision extends Model
{
     protected $fillable = [
        'province_id',
        'district_id',
        'gnd_name',
        'gnd_code',
    ];

    public function province(){
        return $this->belongsTo(Province::class,'province_id');
    }

    public function district(){
        return $this->belongsTo(District::class,'district_id');
    }

    public function customers(){
        return $this->hasMany(Customer::class,'gnd');
    }
}
