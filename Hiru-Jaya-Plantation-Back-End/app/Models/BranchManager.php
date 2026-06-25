<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BranchManager extends Model
{
     protected $fillable = [
        'name',
        'email',
        'mobile_no',
        'nic',
        'address',
        'status',
        'created_by',
    ];

    public function branches()
    {
        return $this->hasMany(Branch::class, 'branch_manager_id');
    }


}
