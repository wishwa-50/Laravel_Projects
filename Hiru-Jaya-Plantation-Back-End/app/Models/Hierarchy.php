<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hierarchy extends Model
{
    protected $table = 'hierarchical_positions';
     protected $fillable = [
        'name',
        'code',
        'order',
    ];

    public function hierarchy_persons(){
        return $this->hasMany(SalesPersonHasHierarchy::class,'heirarchy_id');
    }

    public function commission_rates(){
        return $this->hasMany(CommissionRate::class,'hierarchy_id');
    }
}
