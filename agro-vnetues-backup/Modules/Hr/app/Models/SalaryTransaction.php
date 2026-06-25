<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalaryTransaction extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'salary_id',
        'transaction_type',
        'salary_addition_id',
        'name',
        'amount',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function salary()
    {
        return $this->belongsTo(Salary::class, 'salary_id');
    }

    public function salaryAddition()
    {
        return $this->belongsTo(SalaryAddition::class, 'salary_addition_id');
    }
}
