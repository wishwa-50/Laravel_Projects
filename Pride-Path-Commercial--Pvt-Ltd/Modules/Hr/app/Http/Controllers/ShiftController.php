<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\ShiftRequest;
use Modules\Hr\app\Models\Employee;
use Modules\Hr\app\Models\HrSetting;
use Modules\Hr\app\Models\Shift;
use Modules\Hr\app\Services\HRConfigService;

class ShiftController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-operation-shift-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-operation-shift-create', ['only' => ['store']]);
        $this->middleware('permission:hr-operation-shift-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-operation-shift-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        try {
            return Shift::with('company')->get()->makeHidden('schedule');
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function store(ShiftRequest $request)
    {
        DB::beginTransaction();
        try {
            $hrSetting = HrSetting::where('company_id', $request->company_id)->first();
            $inactiveHours = $hrSetting ? (int)$hrSetting->day_inactive_hours : 1;
            $shift = Shift::create($request->all());
            $days = 0;
            foreach ($request->schedule as $key => $schedule) {
                if ($schedule['start_time'] != '') {
                    $schedule['shift_id'] = $shift->id;
                    $schedule['day'] = $key;
                    $diff = Carbon::parse($schedule['start_time'])->diffInHours(Carbon::parse($schedule['end_time']));
                    $schedule['work_hours'] =  $diff > 5 ? $diff - $inactiveHours : $diff;
                    $shift->schedule()->create($schedule);
                    $days++;
                }
            }
            if ($days == 0) {
                return response()->json('Shift days are empty', 400);
            }
            DB::commit();
            return response()->json($shift, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function show($id)
    {
        return Shift::findOrFail($id);
    }

    public function update(ShiftRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $shift = Shift::findOrFail($id);
            $shift->update($request->all());
            $shift->schedule()->delete();
            $hrSetting = HrSetting::where('company_id', $request->company_id)->first();
            $inactiveHours = $hrSetting ? (int)$hrSetting->day_inactive_hours : 1;
            foreach ($request->schedule as $key => $schedule) {
                if ($schedule['start_time'] != '') {
                    $schedule['shift_id'] = $shift->id;
                    $schedule['day'] = $key;
                    $diff = Carbon::parse($schedule['start_time'])->diffInHours(Carbon::parse($schedule['end_time']));
                    $schedule['work_hours'] =  $diff > 5 ? $diff - $inactiveHours : $diff;
                    $shift->schedule()->create($schedule);
                }
            }

            DB::commit();
            return response()->json($shift, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            $employee = Employee::where('shift_id', $id)->first();
            if ($employee) {
                return response()->json(['message' => 'Shift cannot be deleted because it has employees'], 400);
            }
            Shift::destroy($id);

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
