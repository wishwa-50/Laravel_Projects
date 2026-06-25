<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Company;

class Salary extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'employee_id',
        'company_id',
        'year',
        'month',
        'basic_salary',
        'working_hours',
        'work_hours',
        'fixed_additions_total',
        'variable_additions_total',
        'epf_contribution_employee',
        'epf_contribution_employer',
        'etf_contribution_employer',
        'fixed_deductions_total',
        'variable_deductions_total',
        'no_pay',
        'loan',
        'overtime_pay',
        'bonus',
        'holiday_pay',
        'leave_deduction',
        'attendance_penalty',
        'gross_salary',
        'net_salary',
        'final_salary',
        'status',
        'paid_types',
        'pay_date',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $appends = ['total_addition', 'total_deduction', 'year_month'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function salaryTransactions()
    {
        return $this->hasMany(SalaryTransaction::class, 'salary_id');
    }

    public function payroll()
    {
        return $this->hasOne(PayrollList::class, 'salary_id');
    }

    public function getTotalAdditionAttribute() : float
    {
        return $this->fixed_additions_total + $this->variable_additions_total;
    }

    public function getTotalDeductionAttribute() : float
    {
        return $this->fixed_deductions_total + $this->variable_deductions_total;
    }

    public function getYearMonthAttribute() : string
    {
        return $this->year . '-' . str_pad($this->month, 2, '0', STR_PAD_LEFT);
    }
}
