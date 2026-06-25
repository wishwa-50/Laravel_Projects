<?php

namespace Modules\Hr\app\Imports;

use DateTime;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToModel;
use Modules\Hr\app\Models\Attendance;
use Modules\Hr\app\Models\Employee;
use Modules\Hr\app\Models\HolidayCalendar;
use Modules\Hr\app\Models\HrSetting;
use Modules\Hr\app\Services\HRConfigService;

class AttendanceImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        try {
            Log::info($row[0]);
            if ($row[0] === 'Employee/ HRIS No') {
                return null;
            }

            $headerRow = [
                'Employee/ HRIS No',
                'Start Date',
                'Sign In Time',
                'End Date',
                'Sign Out Time',
                'Place',
                'Comment',
            ];

            $normalizedRow = array_combine($headerRow, array_map('trim', $row));

            if (!isset($normalizedRow['Employee/ HRIS No']) || empty($normalizedRow['Employee/ HRIS No'])) {
                throw ValidationException::withMessages([
                    'error' => 'Employee HRIS No is required.'
                ]);
            }

            $employee = Employee::with('shift')->where('emp_no', $normalizedRow['Employee/ HRIS No'])->first();

            if (!$employee) {
                throw ValidationException::withMessages([
                    'error' => 'Employee not found for HRIS No: ' . $normalizedRow['Employee/ HRIS No']
                ]);
            }

            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $normalizedRow['Start Date'])) {
                throw ValidationException::withMessages([
                    'error' => 'Invalid Start Date format for employee: ' . $normalizedRow['Employee/ HRIS No']
                ]);
            }
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $normalizedRow['End Date'])) {
                throw ValidationException::withMessages([
                    'error' => 'Invalid End Date format for employee: ' . $normalizedRow['Employee/ HRIS No']
                ]);
            }

            $attendanceExist = Attendance::where([
                ['employee_id', $employee->id],
                ['start_date', Carbon::parse($normalizedRow['Start Date'])]
            ])->first();

            if ($attendanceExist) {
                throw ValidationException::withMessages([
                    'error' => 'Attendance already exists for employee: ' . $normalizedRow['Employee/ HRIS No']
                ]);
            }

            $total_hours = null;
            if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $normalizedRow['Sign In Time'])) {
                throw ValidationException::withMessages([
                    'error' => 'Invalid Sign In Time format for employee: ' . $normalizedRow['Employee/ HRIS No']
                ]);
            }
            if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $normalizedRow['Sign Out Time'])) {
                throw ValidationException::withMessages([
                    'error' => 'Invalid Sign Out Time format for employee: ' . $normalizedRow['Employee/ HRIS No']
                ]);
            }
            $sign_in = new DateTime($normalizedRow['Start Date'] . ' ' . $normalizedRow['Sign In Time']);
            $sign_out = new DateTime($normalizedRow['End Date'] . ' ' . $normalizedRow['Sign Out Time']);

            if ($sign_in > $sign_out) {
                throw ValidationException::withMessages([
                    'error' => 'Sign In time cannot be greater than Sign Out time for employee: ' . $normalizedRow['Employee/ HRIS No']
                ]);
            }

            $hrSetting = HrSetting::where('company_id', $employee->company_id)->first();
            $otLowerLimit = $hrSetting ? $hrSetting->overtime_lower_limit : 0.5;

            $employee = Employee::with('shift.schedule')->find($employee->id);
            $shiftDays = $employee->shift->schedule;

            $start_time = $shiftDays->where('day', strtolower($sign_in->format('l')))->first()->start_time ?? null;

            $dateTime = DateTime::createFromFormat('H:i:s', $start_time);
            if (!$dateTime) {
                $startTime['hours'] = $sign_in->format('H');
                $startTime['minutes'] = $sign_in->format('i');
            }
            $startTime['hours'] = $dateTime->format('H');
            $startTime['minutes'] = $dateTime->format('i');

            $end_time = $shiftDays->where('day', strtolower($sign_in->format('l')))->first()->end_time ?? null;
            $dateTime = DateTime::createFromFormat('H:i:s', $end_time);
            if (!$dateTime) {
                $endTime['hours'] = $sign_out->format('H');
                $endTime['minutes'] = $sign_out->format('i');
            }
            $ot_hours = $shiftDays->where('day', strtolower($sign_in->format('l')))->first()->ot_hours;
            if ($ot_hours > 0) {
                $hours = (int) $ot_hours;
                $minutes = ($ot_hours - $hours) * 60;
            
                $dateTime->modify("-{$hours} hours");
                $dateTime->modify("-{$minutes} minutes");
            }
            $endTime['hours'] = $dateTime->format('H');
            $endTime['minutes'] = $dateTime->format('i');

            $date = new Carbon($normalizedRow['Start Date']);

            $workingHours = $hrSetting ? $hrSetting->day_working_hours : 8;
            $inactiveHours = $hrSetting ? (int)$hrSetting->day_inactive_hours : 1;
            $continousWorkingHours = (int)$hrSetting->continous_working_hours;

            $isSaturdayWorkingHours = $shiftDays->where('day', 'saturday')->isEmpty() ? false : true;
            if ($isSaturdayWorkingHours) {  
                $saturdayStartTime = $shiftDays->where('day', 'saturday')->first()->start_time;
                $saturdayEndTime = $shiftDays->where('day', 'saturday')->first()->end_time;
                $start = DateTime::createFromFormat('H:i:s', $saturdayStartTime);
                $end = DateTime::createFromFormat('H:i:s', $saturdayEndTime);
                $interval = $start->diff($end);
                $saturdayWorkingHours = $interval->h + ($interval->i / 60);
            }

            $isSundayWorkingHours = $shiftDays->where('day', 'sunday')->isEmpty() ? false : true;
            if ($isSundayWorkingHours) {
                $sundayStartTime = $shiftDays->where('day', 'sunday')->first()->start_time;
                $sundayEndTime = $shiftDays->where('day', 'sunday')->first()->end_time;
                $start = DateTime::createFromFormat('H:i:s', $sundayStartTime);
                $end = DateTime::createFromFormat('H:i:s', $sundayEndTime);
                $interval = $start->diff($end);
                $sundayWorkingHours = $interval->h + ($interval->i / 60);
            }

            $isHoliday = HolidayCalendar::where('from_date', '<=', $date->toDateString())
                ->where('to_date', '>=', $date->toDateString())
                ->exists();
             
            $total_hours = !$date->isWeekend() && !$isHoliday ? $workingHours : ($date->isSaturday() && $isSaturdayWorkingHours ? $saturdayWorkingHours : ($date->isSunday() && $isSundayWorkingHours ? $sundayWorkingHours : null));
            $work_hours = $total_hours;

            if ($sign_out) {
                if (!$total_hours) {
                    $start_time_new = $startTime['hours'] + $inactiveHours;
                    $end_time_clone = (clone $sign_out)->setTime($start_time_new, $startTime['minutes']);
                } else if ($date->isSaturday() && $isSaturdayWorkingHours) {
                    $start_time_new = $startTime['hours'] + $saturdayWorkingHours + ($saturdayWorkingHours > $continousWorkingHours ? $inactiveHours : 0);
                    $end_time_clone = (clone $sign_out)->setTime($start_time_new, $startTime['minutes']);
                } else if ($date->isSunday() && $isSundayWorkingHours) {
                    $start_time_new = $startTime['hours'] + $sundayWorkingHours + ($sundayWorkingHours > $continousWorkingHours ? $inactiveHours : 0);
                    $end_time_clone = (clone $sign_out)->setTime($start_time_new, $startTime['minutes']);
                } else {
                    $end_time_clone = (clone $sign_out)->setTime($endTime['hours'], $endTime['minutes']);
                }
                $ot_hours_time = $sign_out->diff($end_time_clone);
                $ot_hours = round($ot_hours_time->h + ($ot_hours_time->i / 60), 1);
                $overtime = $ot_hours > $otLowerLimit ? $ot_hours : null;
            }

            if ($sign_in) {
                $start_time_clone = (clone $sign_in)->setTime($startTime['hours'], $startTime['minutes']);
                $late_minutes = $sign_in > $start_time_clone ? $sign_in->diff($start_time_clone)->i : null;
            }

            if ($sign_out) {
                $end_time_clone_new = (clone $sign_out)->setTime($endTime['hours'], $endTime['minutes']);
                $early_leaving = $sign_out < $end_time_clone_new ? $sign_out->diff($end_time_clone_new)->i : null;
            }

            $holiday = HolidayCalendar::where('from_date', '<=', $date->toDateString())->where('to_date', '>=', $date->toDateString())->first();
            if (($holiday) && $sign_out > $sign_in) {
                $is_holiday = true;
                $holiday_id = $holiday->id;
                $holiday_hours = $total_hours;
                $work_hours = null;
            }
            
            if ($shiftDays->where('day', strtolower($date->format('l')))->isEmpty()) {
                $is_offday = true;
                $offday_hours = $total_hours;
                $work_hours = null;
            }   

            $shift_id = $employee->shift_id;
    
            return new Attendance([
                'employee_id' => $employee->id,
                'attendance_date' => Carbon::parse($normalizedRow['Start Date']),
                'start_date' => Carbon::parse($normalizedRow['Start Date']),
                'sign_in_time' => $normalizedRow['Sign In Time'] ? Carbon::parse($normalizedRow['Sign In Time']) : null,
                'end_date' => Carbon::parse($normalizedRow['End Date']),
                'sign_out_time' => $normalizedRow['Sign Out Time'] ? Carbon::parse($normalizedRow['Sign Out Time']) : null,
                'work_hours' => $work_hours,
                'overtime' => $overtime ?? null,
                'late_minutes' => $late_minutes ?? null,
                'late_status' => $late_minutes > 0 ? 'late' : null,
                'early_leaving' => $early_leaving ?? null,
                'is_holiday' => $is_holiday ?? null,
                'holiday_id' => $holiday_id ?? null,
                'holiday_hours' => $holiday_hours ?? null,
                'is_offday' => $is_offday ?? null,
                'offday_hours' => $offday_hours ?? null,
                'place_id' => $normalizedRow['Place'] == 'office' ? 1 : 2,
                'shift_id' => $shift_id,
                'comment' => $normalizedRow['Comment'],
                'company_id' => $employee->company_id,
                'created_by' => Auth::id(),
            ]);

        } catch (ValidationException $e) {
            dd($e);
            Log::error('Validation Error: ' . json_encode($e->errors()));
            throw $e;
        } catch (\Exception $e) {
            dd($e);
            Log::error('Attendance Import Error: ' . $e->getMessage());
            throw ValidationException::withMessages([
                'error' => 'Something went wrong: ' . $e->getMessage()
            ]);
        }
    }
}
