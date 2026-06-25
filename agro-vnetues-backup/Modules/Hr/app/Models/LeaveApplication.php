<?php

namespace Modules\Hr\app\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Company;
use Modules\Hr\Database\Factories\LeaveApplicationFactory;

class LeaveApplication extends Model
{
    use HasFactory, SoftDeletes;
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'employee_id',
        'company_id',
        'leave_type_id',
        'duration',
        'from_date',
        'to_date',
        'leave_days',
        'leave_hours',
        'apply_date',
        'covering_employee_id',
        'reason',
        'status',
        'cancel_status',
        'created_by',
        'updated_by',
        'deleted_by',
        'approved_by',
        'rejected_by',
        'canceled_by',
    ];

    protected $appends = ['approval_status_name'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

    public function coveringEmployee()
    {
        return $this->belongsTo(Employee::class, 'covering_employee_id');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function canceled_user()
    {
        return $this->belongsTo(User::class, 'canceled_by');
    }

    public function getApprovalStatusNameAttribute()
    {
        if ($this->approved_user) {
            return $this->approved_user->name;
        } elseif ($this->rejected_user) {
            return $this->rejected_user->name;
        }
        return '-';
    }


}
