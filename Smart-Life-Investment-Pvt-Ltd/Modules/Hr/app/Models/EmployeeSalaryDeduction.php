<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeSalaryDeduction extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    
    protected $fillable = [
        'employee_id',
        'salary_deduction_type_id',
        'amount',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = ['epf_etf_liable' => 'boolean'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function salary_deduction_type()
    {
        return $this->belongsTo(SalaryAddition::class, 'salary_deduction_type_id');
    }
}
