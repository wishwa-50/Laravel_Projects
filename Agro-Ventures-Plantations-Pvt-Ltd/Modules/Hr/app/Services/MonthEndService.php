<?php

namespace Modules\Hr\app\Services;

use Carbon\Carbon;
use Modules\Hr\app\Models\Attendance;
use Modules\Hr\app\Models\Employee;
use Modules\Hr\app\Models\HolidayCalendar;
use Modules\Hr\app\Models\LeaveApplication;
use Modules\Hr\app\Models\MonthEnd;

class MonthEndService
{
    /**
     * Mark leave attendance for the previous month if records are missing.
     */
    public function markLeaveForMissingAttendance()
    {
        $startOfMonth = Carbon::now()->subMonthNoOverflow()->startOfMonth();
        $endOfMonth = Carbon::now()->subMonthNoOverflow()->endOfMonth();

        $monthEnd = MonthEnd::where('month', $startOfMonth->month)->where('year', $startOfMonth->year)->where('status', 'pending')->first();

        if (!$monthEnd) {
            echo "No month end record found for the previous month.\n";
            return;
        }

        foreach ($this->getDatesInRange($startOfMonth, $endOfMonth) as $date) {

            $employees = Employee::where('status', 1)
                ->whereDoesntHave('attendance', function ($query) use ($date) {
                    $query->whereDate('start_date', $date);
                })
                ->where('doj', '<=', $date)
                ->get();

            foreach ($employees as $employee) {

                $status = 'no_pay';
                $noPayHours = null;
                $leaveHours = null;

                if ($this->isHoliday($date)) {
                    $status = 'holiday';
                } elseif ($this->isOffday($date, $employee)) {
                    $status = 'offday';
                } elseif ($this->isLeaveDay($date, $employee)) {
                    $status = 'leave';
                    $leaveHours = $this->calculateLeaveHours($date, $employee);
                } else {
                    $noPayHours = $this->calculateNoPayHours($date, $employee);
                }

                Attendance::create([
                    'employee_id' => $employee->id,
                    'attendance_date' => $date,
                    'company_id' => $employee->company_id,
                    'status' => $status,
                    'no_pay_hours' => $noPayHours,
                    'leave_hours' => $leaveHours,
                ]);

            }
        }

        $monthEnd->update(['status' => 'by_system']);
        echo "month end run previous month.\n";
    }

    /**
     * Check if the given date is a holiday.
     *
     * @param Carbon $date
     * @return bool
     */
    private function isHoliday(Carbon $date): bool
    {
        return HolidayCalendar::where('from_date', '<=', $date->toDateString())
            ->where('to_date', '>=', $date->toDateString())
            ->exists();
    }

    /**
     * Check if the given date is a non-working weekend.
     *
     * @param Carbon $date
     * @return bool
     */
    private function isOffday(Carbon $date, Employee $employee): bool
    {
        $shiftDays = $employee->shift->schedule;
        $date = strtolower($date->format('l'));
        $isWorkingDay = $shiftDays->where('day', $date)->first();
        
        if (!$isWorkingDay) {
            return true;
        }

        return false;
    }
        /**
     * Check if the given date is a leave date.
     *
     * @param Carbon $date
     * @param Employee $employee
     * @return bool
     */
    private function isLeaveDay(Carbon $date, Employee $employee): bool
    {
        return LeaveApplication::where('employee_id', $employee->id)
            ->where('from_date', '<=', $date->toDateString())
            ->where('to_date', '>=', $date->toDateString())
            ->exists();
    }


    /**
     * Calculate no pay hours for the given date.
     *
     * @param Carbon $date
     * @return int|null
     */
    private function calculateNoPayHours(Carbon $date, Employee $employee): ?int
    {
        $shiftDays = $employee->shift->schedule->where('day', strtolower($date->format('l')))->first();
        $workingHours = $shiftDays ? $shiftDays->work_hours : 0;
        return $workingHours;
    }

    /**
     * Calculate leave hours for the given date.
     *
     * @param Carbon $date
     * @param Employee $employee
     * @return int|null
     */
    private function calculateLeaveHours(Carbon $date, Employee $employee): ?int
    {

        $leaveApplication = LeaveApplication::where('employee_id', $employee->id)
            ->where('from_date', '<=', $date->toDateString())
            ->where('to_date', '>=', $date->toDateString())
            ->first();

        return $leaveApplication ? $leaveApplication->leave_hours : null;
    }

    /**
     * Get all dates in the given range.
     * Lazily generates one date at a time.
     * Is more memory-efficient, especially for large ranges.
     *
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return \Generator
     */
    private function getDatesInRange(Carbon $startDate, Carbon $endDate): \Generator
    {
        while ($startDate->lte($endDate)) {
            yield $startDate->copy();
            $startDate->addDay();
        }
    }
}
