<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Company;
use Modules\Hr\Database\Factories\AttendanceFactory;

class Attendance extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'employee_id',
        'attendance_date',
        'start_date',
        'sign_in_time',
        'end_date',
        'sign_out_time',
        'work_hours',
        'overtime',
        'late_minutes',
        'late_status',
        'early_leaving',
        'is_holiday',
        'holiday_id',
        'holiday_hours',
        'is_offday',
        'offday_hours',
        'no_pay_hours',
        'place_id',
        'shift_id',
        'comment',
        'company_id',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $appends = ['place', 'late'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function getPlaceAttribute()
    {
        return $this->place_id == 1 ? 'Office' : ($this->place_id == 2 ? 'Field' : '-');
    }

    public function getLateAttribute()
    {
        return $this->late_status ?? 'on time';
    }

}
