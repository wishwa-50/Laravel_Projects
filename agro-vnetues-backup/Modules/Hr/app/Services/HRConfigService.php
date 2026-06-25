<?php
namespace Modules\Hr\app\Services;

use Illuminate\Support\Facades\Config;

class HRConfigService
{
    public function getInactiveHours(): float
    {
        return $this->getConfig('day_inactive_hours');
    }

    public function getContinusWorkingHours(): float
    {
        return $this->getConfig('continous_working_hours');
    }

    public function getWorkingHours(): float
    {
        return $this->getConfig('day_working_hours');
    }

    public function getMonthWorkingHours(): float
    {
        return $this->getConfig('month_working_hours');
    }

    public function getDaysInMonth(): int
    {
        return $this->getConfig('monthly_working_days');
    }

    public function getOvertimeLowerLimit(): float
    {
        return $this->getConfig('overtime_lower_limit');
    }

    public function getLateLowerLimit(): float
    {
        return $this->getConfig('late_lower_limit');
    }

    public function getOTRate(): float
    {
        return $this->getConfig('overtime_rate');
    }

    public function getHolidayRate(): float
    {
        return $this->getConfig('holiday_rate');
    }

    public function getOffdayRate(): float
    {
        return $this->getConfig('offday_rate');
    }

    public function getsalaryCalDate(): int
    {
        return $this->getConfig('salary_cal_date');
    }

    public function getMonthEndScheduleDate(): string
    {
        return $this->getConfig('month_end_schedule_date');
    }

    public function getAttendanceBonus(): bool
    {
        return true;
    }

    private function getConfig(string $key)
    {
        return Config::get("common.hr.$key");
    }
}
