<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Company;

class SalaryChangeForPeriod extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'company_id',
        'employee_id',
        'year',
        'month',
        'basic_salary',
        'allowance_per_day',
        'salary_addition_total',
        'salary_deduction_total',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $appends = ['amount'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function salaryAdditions()
    {
        return $this->hasMany(SalaryChangeForPeriodAddition::class, 'salary_change_for_period_id');
    }

    public function salaryDeductions()
    {
        return $this->hasMany(SalaryChangeForPeriodDeduction::class, 'salary_change_for_period_id');
    }

    public function getAmountAttribute()
    {
        return (float) $this->basic_salary + (float) $this->salary_addition_total - (float) $this->salary_deduction_total;
    }

}
