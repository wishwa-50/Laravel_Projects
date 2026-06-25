<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionRate extends Model
{
    protected $fillable = [
        'commission_type_id',
        'hierarchy_id',
        'rate'
    ];

    public function commission_type(){
        return $this->belongsTo(CommissionType::class,'commission_type_id');
    }

    public function hierarchy(){
        return $this->belongsTo(Hierarchy::class,'hierarchy_id');
    }
}
