<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesPersonHasHierarchy extends Model
{
    protected $table = 'sales_person_has_hierarchy';
    protected $fillable = [
        'sales_person_id',
        'heirarchy_id',
        'branch_id',
        'reporting_sales_person'
    ];

    public function sales_person()
    {
        return $this->belongsTo(SalesPerson::class, 'sales_person_id');
    }

    public function child_sales_persons(){
        return $this->hasMany(SalesPerson::class,'reporting_sales_person_hierarchy_id');
    }

    public function position(){
        return $this->belongsTo(Hierarchy::class,'heirarchy_id');
    }

    public function branch(){
        return $this->belongsTo(Branch::class,'branch_id');
    }

    public function commission_reports(){
        return $this->hasMany(CommissionReport::class,'sales_person_has_hierarchy_id');
    }

    public function reporting_sales_person(){
        return $this->belongsTo(SalesPerson::class,'reporting_sales_person');
    }
}
