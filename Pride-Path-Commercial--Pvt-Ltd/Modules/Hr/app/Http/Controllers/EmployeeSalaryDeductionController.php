<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\EmployeeSalaryDeductionRequest;
use Modules\Hr\app\Models\EmployeeSalaryDeduction;

class EmployeeSalaryDeductionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return EmployeeSalaryDeduction::with('employee')->get();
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
    public function store(EmployeeSalaryDeductionRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['created_by'] = Auth::id();
            $salary = EmployeeSalaryDeduction::create($data);
            DB::commit();
            return response()->json($salary, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(EmployeeSalaryDeduction $salary_deduction)
    {
        return $salary_deduction;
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
    public function update(EmployeeSalaryDeductionRequest $request, EmployeeSalaryDeduction $salary_deduction)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['updated_by'] = Auth::id();
            $salary_deduction->update($data);

            DB::commit();
            return response()->json($salary_deduction, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeSalaryDeduction $salary_deduction)
    {
        try {
            $salary_deduction->update(['deleted_by' => Auth::id()]);
            $salary_deduction->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function salary_deduction($employee_id)
    {
        try {
            $salary_deductions = EmployeeSalaryDeduction::where('employee_id', $employee_id)->get();
            $data = [];
            foreach ($salary_deductions as $key => $salary_deduction) {
                $data[] = [
                    'id' => $salary_deduction->id,
                    'employee_id' => $salary_deduction->employee_id,
                    'salary_deduction_type_id' => $salary_deduction->salary_deduction_type_id,
                    'salary_deduction_type' => $salary_deduction->salary_deduction_type->name,
                    'amount' => $salary_deduction->amount,
                ];
            }

            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
