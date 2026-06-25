<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\EmployeeFacilityRequest;
use Modules\Hr\app\Models\EmployeeFacilitate;
use Modules\Hr\app\Models\EmployeeFacility;

class EmployeeFacilityController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-operation-employee_facility-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-operation-employee_facility-create', ['only' => ['store']]);
        $this->middleware('permission:hr-operation-employee_facility-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-operation-employee_facility-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        try {
            return EmployeeFacility::with('company')->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function store(EmployeeFacilityRequest $request)
    {

        DB::beginTransaction();
        try {
            $employee_facility = EmployeeFacility::create($request->all());

            DB::commit();
            return response()->json($employee_facility, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function show($id)
    {
        return EmployeeFacility::findOrFail($id);
    }

    public function update(EmployeeFacilityRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $employee_facility = EmployeeFacility::findOrFail($id);
            $employee_facility->update($request->all());

            DB::commit();
            return response()->json($employee_facility, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            $employee = EmployeeFacilitate::where('facilitate_id', $id)->first();
            if ($employee) {
                return response()->json(['message' => 'Employee Facility is used in Employee Facilitate'], 422);
            }
            EmployeeFacility::destroy($id);

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
