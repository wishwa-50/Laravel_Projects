<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalaryChangeForPeriodDeduction extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'salary_change_for_period_id',
        'salary_deduction_id',
        'deduction_amount',
    ];

    public function salaryChangeForPeriod()
    {
        return $this->belongsTo(SalaryChangeForPeriod::class);
    }

    public function salaryDeduction()
    {
        return $this->belongsTo(SalaryAddition::class, 'salary_deduction_id');
    }
}
