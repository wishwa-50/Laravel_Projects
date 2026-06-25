<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesPerson extends Model
{
    protected $table = 'sales_persons';
    protected $fillable = [
        'sales_code',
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
        'branch_id',
        'commision_method',
        'commision_rate',
        'commision_price',
        'Remark',
        'sales_person_photo',
        'nic_front_photo',
        'nic_back_photo',
        'status'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function hierarchy(){
        return $this->hasOne(SalesPersonHasHierarchy::class,'sales_person_id');
    }

    public function generateSalesCode()
    {
        $prefix = "SLSP";
        $namePart = strtoupper(substr(preg_replace('/\s+/', '', $this->full_name), 0, 3));
        $this->sales_code = $prefix . '-' . $this->id . '-' . $namePart;

        $this->save();
    }
}
