<?php

namespace Modules\Hr\app\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Company;
use Modules\Hr\Database\Factories\ShiftFactory;

class Shift extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'name',
        'type',
        'company_id',
        'status',
    ];

    protected $appends = ['formatted_schedule'];

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function schedule()
    {
        return $this->hasMany(ShiftDay::class);
    }

    public function getFormattedScheduleAttribute()
    {
        $defaultSchedule = [
            'monday'    => ['start_time' => '', 'end_time' => '', 'ot_hours' => ''],
            'tuesday'   => ['start_time' => '', 'end_time' => '', 'ot_hours' => ''],
            'wednesday' => ['start_time' => '', 'end_time' => '', 'ot_hours' => ''],
            'thursday'  => ['start_time' => '', 'end_time' => '', 'ot_hours' => ''],
            'friday'    => ['start_time' => '', 'end_time' => '', 'ot_hours' => ''],
            'saturday'  => ['start_time' => '', 'end_time' => '', 'ot_hours' => ''],
            'sunday'    => ['start_time' => '', 'end_time' => '', 'ot_hours' => ''],
        ];

        $scheduleData = $this->schedule->mapWithKeys(function ($item) {
            return [
                $item->day => [
                    'start_time' => $item->start_time ?: '',
                    'end_time' => $item->end_time ?: '',
                    'ot_hours' => $item->ot_hours ?: '',
                ],
            ];
        })->toArray();

        return array_merge($defaultSchedule, $scheduleData);
    }
}
