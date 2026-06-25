<?php

namespace Modules\Hr\app\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Models\HolidayCalendar;
use Modules\Hr\app\Models\WorkingDay;

class WorkingDayService
{
    public function populateWorkingDays()
    {
        DB::transaction(function () {
            $thisMonth = Carbon::now()->startOfMonth();
            $endOfThisMonth = $thisMonth->copy()->endOfMonth();

            for ($date = $thisMonth; $date->lte($endOfThisMonth); $date->addDay()) {
                $day = strtolower($date->format('l'));
                $isHoliday = HolidayCalendar::where('from_date', '<=', $date->toDateString())->where('to_date', '>=', $date->toDateString())->first();
      
                WorkingDay::updateOrCreate([
                    'company_id' => 1,
                    'year' => $date->year,
                    'month' => $date->month,
                    'date' => $date->toDateString(),
                ], [
                    'day' => $day,
                    'working_hours' => $isSunday || $isHoliday || ( $isSaturday && !$isSaturdayWorking )  ? null : ( $isSaturday && $isSaturdayWorking ? $saturdayHours : 8 ),
                    'is_offday' => $isSunday,
                    'is_holiday' => $isHoliday ? true : false,
                    'holiday_id' => $isHoliday ? $isHoliday->id : null,
                    'created_by' => 1,
                ]);
            }
        });
    }
}
