<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HrSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'company_id',
        'site_logo',
        'site_title',
        'site_description',
        'copyright',
        'contact_no',
        'currency',
        'currency_symbol',
        'address',
        'day_working_hours',
        'continous_working_hours',
        'monthly_working_days',
        'month_working_hours',
        'day_inactive_hours',
        'overtime_lower_limit',
        'late_lower_limit',
        'overtime_rate',
        'holiday_rate',
        'offday_rate',
        'month_end_schedule_date',
        'salary_cal_date',
    ];
}
