<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkingDay extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'company_id',
        'year',
        'month',
        'date',
        'day',
        'working_hours',
        'is_offday',
        'is_holiday',
        'holiday_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
