<?php

namespace App\Models;

use App\Models\Api\V1\District;
use App\Models\Api\V1\Province;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
     protected $fillable = [
        'title',
        'full_name',
        'name_with_initials',
        'nic',
        'passport',
        'mobile_no',
        'landline',
        'email',
        'permanent_address',
        'residential_address',
        'province_id',
        'district_id',
        'gnd',
        'branch_id',
        'remark',
        'customer_photo',
        'nic_front_photo',
        'nic_back_photo',
    ];

    public function province(){
        return $this->belongsTo(Province::class,'branch_id');
    }

    public function district(){
        return $this->belongsTo(District::class,'district_id');
    }

    public function gn_division(){
        return $this->belongsTo(GnDivision::class,'gnd');
    }

    public function branch(){
        return $this->belongsTo(Branch::class,'branch_id');
    }
}
