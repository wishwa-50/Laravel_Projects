<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Company;
use Modules\Hr\Database\Factories\LeaveAllocationFactory;

class LeaveAllocation extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'employee_id',
        'company_id',
        'year',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function leaveAllocationDetails()
    {
        return $this->hasMany(LeaveAllocationDetail::class, 'leave_allocation_id');
    }

}
