<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Hr\app\Exports\SampleExport;
use Modules\Hr\app\Http\Requests\AttendanceRequest;
use Modules\Hr\app\Http\Requests\ImportAttendanceRequest;
use Modules\Hr\app\Imports\AttendanceImport;
use Modules\Hr\app\Models\Attendance;
use Modules\Hr\app\Models\Employee;
use Modules\Hr\app\Models\HolidayCalendar;
use Modules\Hr\app\Models\MonthEnd;
use Modules\Hr\app\Models\PayrollList;
use Modules\Hr\app\Services\HRConfigService;
use Modules\Hr\app\Models\HrSetting;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-attendance-attendance-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-attendance-attendance-create', ['only' => ['store']]);
        $this->middleware('permission:hr-attendance-attendance-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-attendance-attendance-delete', ['only' => ['destroy']]);
        $this->middleware('permission:hr-attendance-attendance-approve', ['only' => ['approve']]);
        $this->middleware('permission:hr-attendance-attendance-reject', ['only' => ['reject']]);
        $this->middleware('permission:hr-attendance-attendance-import', ['only' => ['import']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return Attendance::with('company', 'employee')->whereNotIn('status', ['no_pay', 'offday', 'holiday', 'leave'])->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('hr::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AttendanceRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();

            $total_hours = null;
            $sign_in = $request->sign_in_time ? new DateTime($data['start_date'] . ' ' . $data['sign_in_time']) : null;
            $sign_out = $request->sign_out_time ? new DateTime($data['start_date'] . ' ' . $data['sign_out_time']) : null;

            $hrSetting = HrSetting::where('company_id', Auth::user()->company_id)->first();
            $otLowerLimit = $hrSetting->overtime_lower_limit;

            $employee = Employee::with('shift.schedule')->find($data['employee_id']);
            $shiftDays = $employee->shift->schedule;

            $start_time = $shiftDays->where('day', strtolower($sign_in->format('l')))->first()->start_time ?? null;
            if ($start_time) {
                $dateTime = DateTime::createFromFormat('H:i:s', $start_time);
            } else {
                $dateTime = $sign_in;
            }
            $startTime['hours'] = $dateTime->format('H');
            $startTime['minutes'] = $dateTime->format('i');

            $end_time = $shiftDays->where('day', strtolower($sign_in->format('l')))->first()->end_time ?? null;
            if ($end_time) {
                $dateTime = DateTime::createFromFormat('H:i:s', $end_time);
            } else {
                $dateTime = $sign_out;
            }
            $ot_hours = $shiftDays->where('day', strtolower($sign_in->format('l')))->first()->ot_hours ?? null;
            if ($ot_hours > 0) {
                $hours = (int) $ot_hours;
                $minutes = ($ot_hours - $hours) * 60;

                $dateTime->modify("-{$hours} hours");
                $dateTime->modify("-{$minutes} minutes");
            }
            $endTime['hours'] = $dateTime->format('H');
            $endTime['minutes'] = $dateTime->format('i');

            $date = new Carbon($request->start_date);

            $workingHours = $hrSetting->day_working_hours;
            $inactiveHours = (int)$hrSetting->day_inactive_hours;
            $continousWorkingHours = (int)$hrSetting->continous_working_hours;

            $isSaturdayWorkingHours = $shiftDays->where('day', 'saturday')->first();
            if ($isSaturdayWorkingHours) {
                $saturdayWorkingHours = $isSaturdayWorkingHours->work_hours;
            }

            $isSundayWorkingHours = $shiftDays->where('day', 'sunday')->first();
            if ($isSundayWorkingHours) {
                $sundayWorkingHours = $isSundayWorkingHours->work_hours;
            }

            $isHoliday = HolidayCalendar::where('from_date', '<=', $date->toDateString())
                ->where('to_date', '>=', $date->toDateString())
                ->exists();

            $total_hours = !$date->isWeekend() && !$isHoliday ? $workingHours : ($date->isSaturday() && $isSaturdayWorkingHours ? $saturdayWorkingHours : ($date->isSunday() && $isSundayWorkingHours ? $sundayWorkingHours : null));
            $data['work_hours'] = $total_hours;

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
                $data['overtime'] = $ot_hours > $otLowerLimit ? $ot_hours : null;
            }

            if ($sign_in) {
                $start_time_clone = (clone $sign_in)->setTime($startTime['hours'], $startTime['minutes']);
                $data['late_minutes'] = $sign_in > $start_time_clone ? $sign_in->diff($start_time_clone)->i : null;
                $data['late_status'] = $data['late_minutes'] > 0 ? 'late' : null;
            }

            if ($sign_out) {
                $end_time_clone_new = (clone $sign_out)->setTime($endTime['hours'], $endTime['minutes']);
                $data['early_leaving'] = $sign_out < $end_time_clone_new ? $sign_out->diff($end_time_clone_new)->i : null;
            }

            $holiday = HolidayCalendar::where('from_date', '<=', $date->toDateString())->where('to_date', '>=', $date->toDateString())->first();
            if (($holiday) && $sign_out > $sign_in) {
                $data['is_holiday'] = true;
                $data['holiday_id'] = $holiday->id;
                $data['holiday_hours'] = $total_hours;
                $data['work_hours'] = null;
            }

            if ($shiftDays->where('day', strtolower($date->format('l')))->isEmpty()) {
                $data['is_offday'] = true;
                $data['offday_hours'] = $total_hours;
                $data['work_hours'] = null;
            }

            $data['shift_id'] = $employee->shift_id;
            $data['created_by'] = Auth::id();
            $data['attendance_date'] = $date->toDateString();
            $attendance = Attendance::create($data);
            DB::commit();
            return response()->json($attendance, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(Attendance $attendance)
    {
        return $attendance->load('employee');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('hr::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AttendanceRequest $request, Attendance $attendance)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();

            $total_hours = null;
            $sign_in = $request->sign_in_time ? new DateTime($data['start_date'] . ' ' . $data['sign_in_time']) : null;
            $sign_out = $request->sign_out_time ? new DateTime($data['start_date'] . ' ' . $data['sign_out_time']) : null;

            $hrSetting = HrSetting::where('company_id', Auth::user()->company_id)->first();
            $otLowerLimit = $hrSetting->overtime_lower_limit;

            $employee = Employee::with('shift.schedule')->find($data['employee_id']);
            $shiftDays = $employee->shift->schedule;

            $start_time = $shiftDays->where('day', strtolower($sign_in->format('l')))->first()->start_time ?? null;
            if ($start_time) {
                $dateTime = DateTime::createFromFormat('H:i:s', $start_time);
            } else {
                $dateTime = $sign_in;
            }
            $startTime['hours'] = $dateTime->format('H');
            $startTime['minutes'] = $dateTime->format('i');

            $end_time = $shiftDays->where('day', strtolower($sign_in->format('l')))->first()->end_time ?? null;
            if ($end_time) {
                $dateTime = DateTime::createFromFormat('H:i:s', $end_time);
            } else {
                $dateTime = $sign_out;
            }
            $ot_hours = $shiftDays->where('day', strtolower($sign_in->format('l')))->first()->ot_hours ?? null;
            if ($ot_hours > 0) {
                $hours = (int) $ot_hours;
                $minutes = ($ot_hours - $hours) * 60;

                $dateTime->modify("-{$hours} hours");
                $dateTime->modify("-{$minutes} minutes");
            }
            $endTime['hours'] = $dateTime->format('H');
            $endTime['minutes'] = $dateTime->format('i');

            $date = new Carbon($request->start_date);

            $workingHours = $hrSetting->day_working_hours;
            $inactiveHours = (int)$hrSetting->day_inactive_hours;
            $continousWorkingHours = (int)$hrSetting->continous_working_hours;

            $isSaturdayWorkingHours = $shiftDays->where('day', 'saturday')->first();
            if ($isSaturdayWorkingHours) {
                $saturdayWorkingHours = $isSaturdayWorkingHours->work_hours;
            }

            $isSundayWorkingHours = $shiftDays->where('day', 'sunday')->first();
            if ($isSundayWorkingHours) {
                $sundayWorkingHours = $isSundayWorkingHours->work_hours;
            }

            $isHoliday = HolidayCalendar::where('from_date', '<=', $date->toDateString())
                ->where('to_date', '>=', $date->toDateString())
                ->exists();

            $total_hours = !$date->isWeekend() && !$isHoliday ? $workingHours : ($date->isSaturday() && $isSaturdayWorkingHours ? $saturdayWorkingHours : ($date->isSunday() && $isSundayWorkingHours ? $sundayWorkingHours : null));
            $data['work_hours'] = $total_hours;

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
                $data['overtime'] = $ot_hours > $otLowerLimit ? $ot_hours : null;
            }

            if ($sign_in) {
                $start_time_clone = (clone $sign_in)->setTime($startTime['hours'], $startTime['minutes']);
                $data['late_minutes'] = $sign_in > $start_time_clone ? $sign_in->diff($start_time_clone)->i : null;
                $data['late_status'] = $data['late_minutes'] > 0 ? 'late' : null;
            }

            if ($sign_out) {
                $end_time_clone_new = (clone $sign_out)->setTime($endTime['hours'], $endTime['minutes']);
                $data['early_leaving'] = $sign_out < $end_time_clone_new ? $sign_out->diff($end_time_clone_new)->i : null;
            }

            $holiday = HolidayCalendar::where('from_date', '<=', $date->toDateString())->where('to_date', '>=', $date->toDateString())->first();
            if (($holiday) && $sign_out > $sign_in) {
                $data['is_holiday'] = true;
                $data['holiday_id'] = $holiday->id;
                $data['holiday_hours'] = $total_hours;
                $data['work_hours'] = null;
            }

            if ($shiftDays->where('day', strtolower($date->format('l')))->isEmpty()) {
                $data['is_offday'] = true;
                $data['offday_hours'] = $total_hours;
                $data['work_hours'] = null;
            }

            $data['shift_id'] = $employee->shift_id;
            $data['updated_by'] = Auth::id();
            $result = $attendance->update($data);

            DB::commit();
            return response()->json($result, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attendance $attendance)
    {
        try {
            $attendance->update(['deleted_by' => Auth::id()]);
            $attendance->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function approve(Attendance $attendance)
    {
        try {
            $attendance->status = 'approved';
            $attendance->approved_by = Auth::id();
            $attendance->save();

            $data = $attendance->toArray();

            $data['month'] = date('m', strtotime($data['attendance_date']));
            $data['year'] = date('Y', strtotime($data['attendance_date']));

            PayrollList::findOrCreatePayroll($data);

            $hrSetting = HrSetting::where('company_id', Auth::user()->company_id)->first();
            $scheduleDate = $hrSetting ? $hrSetting->month_end_schedule_date : 01;

            MonthEnd::findOrCreateMonthEnd($data, $scheduleDate);

            return response()->json($attendance, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function reject(Attendance $attendance)
    {
        try {
            $attendance->status = 'rejected';
            $attendance->rejected_by = Auth::id();
            $attendance->save();

            return response()->json($attendance, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function bulkApprove(Request $request)
    {
        $attendanceIds = $request->input('attendance_ids');

        if (!$attendanceIds || !is_array($attendanceIds)) {
            return response()->json(['error' => 'Invalid data'], 400);
        }

        Attendance::whereIn('id', $attendanceIds)->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
        ]);

        foreach ($attendanceIds as $attendanceId) {
            $attendance = Attendance::find($attendanceId);
            if (!$attendance) {
                continue;
            }
            $data = $attendance->toArray();

            $data['month'] = date('m', strtotime($data['attendance_date']));
            $data['year'] = date('Y', strtotime($data['attendance_date']));

            PayrollList::findOrCreatePayroll($data);

            $hrSetting = HrSetting::where('company_id', Auth::user()->company_id)->first();
            $scheduleDate = $hrSetting ? $hrSetting->month_end_schedule_date : 01;

            MonthEnd::findOrCreateMonthEnd($data, $scheduleDate);

        }

        return response()->json(['message' => 'Attendances approved successfully']);
    }


    public function downloadSampleFile()
    {
        return Excel::download(new SampleExport, 'attendance_sample.xlsx');
    }

    public function import(ImportAttendanceRequest $request)
    {
        try {
            if ($request->hasFile('file')) {
                $import = Excel::import(new AttendanceImport, $request->file('file'));
                if (!$import) {
                    return response()->json(['error' => ''], 400);
                }
                return response()->json($import, 200);
            } else {
                return response()->json(['error' => 'File not found'], 400);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'File import failed: ' . $e->getMessage()], 500);
        }
    }
}
