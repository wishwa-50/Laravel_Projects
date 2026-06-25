<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Company;

class PayrollList extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'employee_id',
        'company_id',
        'month',
        'year',
        'basic_salary',
        'salary_generated_date',
        'salary_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public static function findOrCreatePayroll(array $data)
    {
        $payroll = self::where('employee_id', $data['employee_id'])
            ->where('month', $data['month'])
            ->where('year', $data['year'])
            ->first();

        if (!$payroll) {
            $employee = Employee::find($data['employee_id']);
            $payroll = self::create([
                'employee_id' => $data['employee_id'],
                'company_id' => $data['company_id'],
                'month' => $data['month'],
                'year' => $data['year'],
                'basic_salary' => $employee->salary->total_salary ?? 0,
                'created_by' => Auth::id(),
            ]);
        }

        return $payroll;
    }

}
