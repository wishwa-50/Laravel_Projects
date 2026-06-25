<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Hr\Database\Factories\EmployeeSalaryFactory;

class EmployeeSalary extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    
    protected $fillable = [
        'employee_id',
        'salary_type_id',
        'total_salary',
        'epf_etf_liable',
        'compulsory_attendance_days',
        'attendance_allowance_per_day',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = ['epf_etf_liable' => 'boolean'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

}
