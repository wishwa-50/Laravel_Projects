<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'name',
        'code',
        'address',
        'telephone',
        'branch_manager_id',
    ];

    public function branchManager()
    {
        return $this->belongsTo(BranchManager::class, 'branch_manager_id');
    }

    public function sales_persons(){
        return $this->hasMany(SalesPerson::class,'branch_id');
    }

    public function hierarchy_persons(){
        return $this->hasMany(SalesPersonHasHierarchy::class,'branch_id');
    }

    public function customers(){
        return $this->hasMany(Customer::class,'branch_id');
    }

    public function users(){
        return $this->hasMany(User::class,'branch_id');
    }
}
