<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Hr\Database\Factories\HolidayCalendarFactory;

class HolidayCalendar extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'holiday_name',
        'from_date',
        'to_date',
        'holiday_type_id',
        'year',
        'no_of_days',
        'company_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function holidayType()
    {
        return $this->belongsTo(HolidayType::class, 'holiday_type_id');
    }

}
