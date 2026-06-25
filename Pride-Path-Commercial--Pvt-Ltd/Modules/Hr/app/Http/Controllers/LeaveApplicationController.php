<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\LeaveApplicationRequest;
use Modules\Hr\app\Models\Employee;
use Modules\Hr\app\Models\HrSetting;
use Modules\Hr\app\Models\LeaveApplication;
use Modules\Hr\app\Models\LeaveApproval;
use Modules\Hr\app\Models\Shift;
use Modules\Hr\app\Services\HRConfigService;

class LeaveApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-leave-leave_application-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-leave-leave_application-create', ['only' => ['store']]);
        $this->middleware('permission:hr-leave-leave_application-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-leave-leave_application-delete', ['only' => ['destroy']]);
        $this->middleware('permission:hr-leave-leave_application-approve', ['only' => ['approve']]);
        $this->middleware('permission:hr-leave-leave_application-reject', ['only' => ['reject']]);
        $this->middleware('permission:hr-leave-leave_application-cancel', ['only' => ['cancel']]);
        $this->middleware('permission:hr-leave-leave_application-cancel_approve', ['only' => ['cancel_approve']]);
        $this->middleware('permission:hr-leave-leave_application-cancel_reject', ['only' => ['cancel_reject']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return LeaveApplication::with('company', 'employee', 'leaveType', 'coveringEmployee', 'approved_user', 'rejected_user')->get();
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
    public function store(LeaveApplicationRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['created_by'] = Auth::id();
            
            $fromDate = new Carbon($request->from_date);
            $toDate = new Carbon($request->to_date);

            $hrSetting = HrSetting::where('company_id', Auth::user()->company_id)->first();
            $workingHours = $hrSetting ? $hrSetting->day_working_hours : 8;

            $totalLeaveHours = 0;
            $period = CarbonPeriod::create($fromDate, $toDate);
            $employee = Employee::find($data['employee_id']);
            $shiftDays = $employee->shift->schedule;

            foreach ($period as $date) {
                $day = $date->format('l');
                $shift = $shiftDays->where('day', strtolower($day))->first();
                if ($shift) {
                    $totalLeaveHours += $shift->work_hours;
                }
            }

            if ($data['duration'] === 'First Half' || $data['duration'] === 'Second Half') {
                $leaveHours = $totalLeaveHours / 2;
            } else {
                $leaveHours = $totalLeaveHours;
            }
            $data['leave_days'] = $fromDate->diffInDays($toDate) + 1;
            $data['leave_hours'] = $leaveHours;
            $application = LeaveApplication::create($data);
            DB::commit();
            return response()->json($application, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(LeaveApplication $application)
    {
        return $application;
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
    public function update(LeaveApplicationRequest $request, LeaveApplication $application)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['updated_by'] = Auth::id();
            
            
            $fromDate = new Carbon($request->from_date);
            $toDate = new Carbon($request->to_date);

            $hrSetting = HrSetting::where('company_id', Auth::user()->company_id)->first();
            $workingHours = $hrSetting ? $hrSetting->day_working_hours : 8;

            $totalLeaveHours = 0;
            $period = CarbonPeriod::create($fromDate, $toDate);
            $employee = Employee::find($data['employee_id']);
            $shiftDays = $employee->shift->schedule;

            foreach ($period as $date) {
                $day = $date->format('l');
                $shift = $shiftDays->where('day', strtolower($day))->first();
                if ($shift) {
                    $totalLeaveHours += $shift->work_hours;
                }
            }

            if ($data['duration'] === 'First Half' || $data['duration'] === 'Second Half') {
                $leaveHours = $totalLeaveHours / 2;
            } else {
                $leaveHours = $totalLeaveHours;
            }
            $data['leave_days'] = $fromDate->diffInDays($toDate) + 1;
            $data['leave_hours'] = $leaveHours;
            $application->update($data);
            DB::commit();
            return response()->json($application, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LeaveApplication $application)
    {
        try {
            $application->update(['deleted_by' => Auth::id()]);
            $application->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function approve(LeaveApplication $application)
    {
        try {
            $approval =  LeaveApproval::create([
                'leave_application_id' => $application->id,
                'status' => 'approved',
                'status_by' => Auth::id(),
            ]);
            $application->cancel_status = null;
            $application->status = 'approved';
            $application->approved_by = Auth::id();
            $application->save();

            return response()->json($application, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function reject(LeaveApplication $application)
    {
        try {
            $approval =  LeaveApproval::create([
                'leave_application_id' => $application->id,
                'status' => 'rejected',
                'status_by' => Auth::id(),
            ]);
            $application->cancel_status = null;
            $application->status = 'rejected';
            $application->rejected_by = Auth::id();
            $application->save();

            return response()->json($application, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function cancel(LeaveApplication $application)
    {
        try {
            $approval =  LeaveApproval::create([
                'leave_application_id' => $application->id,
                'status' => 'pending cancel',
                'status_by' => Auth::id(),
            ]);
            $application->cancel_status = 'pending';
            $application->canceled_by = Auth::id();
            $application->save();

            return response()->json($application, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function cancel_approve(LeaveApplication $application)
    {
        try {
            $approval =  LeaveApproval::create([
                'leave_application_id' => $application->id,
                'status' => 'approved cancel',
                'status_by' => Auth::id(),
            ]);
            $application->status = 'pending';
            $application->cancel_status = 'approved';
            $application->canceled_by = Auth::id();
            $application->save();

            return response()->json($application, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }


    public function cancel_reject(LeaveApplication $application)
    {
        try {
            $approval =  LeaveApproval::create([
                'leave_application_id' => $application->id,
                'status' => 'rejected cancel',
                'status_by' => Auth::id(),
            ]);
            $application->cancel_status = 'rejected';
            $application->canceled_by = Auth::id();
            $application->save();

            return response()->json($application, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
