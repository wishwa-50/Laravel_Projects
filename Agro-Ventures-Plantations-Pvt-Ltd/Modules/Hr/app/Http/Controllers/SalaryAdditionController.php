<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\SalaryAdditionRequest;
use Modules\Hr\app\Models\EmployeeSalaryAddition;
use Modules\Hr\app\Models\SalaryAddition;

class SalaryAdditionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-operation-salary_addition-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-operation-salary_addition-create', ['only' => ['store']]);
        $this->middleware('permission:hr-operation-salary_addition-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-operation-salary_addition-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        try {
            return SalaryAddition::with('company')->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function store(SalaryAdditionRequest $request)
    {

        DB::beginTransaction();
        try {
            $salary_addition = SalaryAddition::create($request->all());

            DB::commit();
            return response()->json($salary_addition, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function show($id)
    {
        return SalaryAddition::findOrFail($id);
    }

    public function update(SalaryAdditionRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $salary_addition = SalaryAddition::findOrFail($id);
            $salary_addition->update($request->all());

            DB::commit();
            return response()->json($salary_addition, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            $employee = EmployeeSalaryAddition::where('salary_addition_type_id', $id)->first();
            if ($employee) {
                return response()->json(['message' => 'This salary addition is used in employee salary'], 422);
            }
            SalaryAddition::destroy($id);

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function salary_addition_types()
    {
        try {
            return SalaryAddition::whereIn('type', [1, 2])->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function salary_deduction_types()
    {
        try {
            return SalaryAddition::whereIn('type', [3, 4])->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
