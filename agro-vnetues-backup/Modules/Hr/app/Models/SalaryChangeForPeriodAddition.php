<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalaryChangeForPeriodAddition extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'salary_change_for_period_id',
        'salary_addition_id',
        'addition_amount',
    ];

    public function salaryChangeForPeriod()
    {
        return $this->belongsTo(SalaryChangeForPeriod::class);
    }

    public function salaryAddition()
    {
        return $this->belongsTo(SalaryAddition::class);
    }
}
