<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Hr\Database\Factories\LeaveAllocationDetailFactory;

class LeaveAllocationDetail extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'leave_allocation_id',
        'leave_type_id',
        'leave_counts',
        'remaining_leave',
    ];

    public function leave_allocation()
    {
        return $this->belongsTo(LeaveAllocation::class, 'leave_allocation_id');
    }

    public function leave_type()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

}
