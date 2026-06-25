<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionType extends Model
{
    protected $fillable = [
        'name'
    ];

    public function commission_rates(){
        return $this->hasMany(CommissionRate::class,'commission_type_id');
    }
}
