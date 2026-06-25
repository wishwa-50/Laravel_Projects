<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\EmployeeSalaryAdditionRequest;
use Modules\Hr\app\Models\EmployeeSalaryAddition;

class EmployeeSalaryAdditionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return EmployeeSalaryAddition::with('employee')->get();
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
    public function store(EmployeeSalaryAdditionRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['created_by'] = Auth::id();
            $salary = EmployeeSalaryAddition::create($data);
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
    public function show(EmployeeSalaryAddition $salary_additon)
    {
        return $salary_additon;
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
    public function update(EmployeeSalaryAdditionRequest $request, EmployeeSalaryAddition $salary_addition)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['updated_by'] = Auth::id();
            $salary_addition->update($data);

            DB::commit();
            return response()->json($salary_addition, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeSalaryAddition $salary_addition)
    {
        try {
            $salary_addition->update(['deleted_by' => Auth::id()]);
            $salary_addition->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function salary_addition($employee_id)
    {
        try {
            $salary_additions = EmployeeSalaryAddition::where('employee_id', $employee_id)->get();
            $data = [];
            foreach ($salary_additions as $key => $salary_addition) {
                $data[] = [
                    'id' => $salary_addition->id,
                    'employee_id' => $salary_addition->employee_id,
                    'salary_addition_type_id' => $salary_addition->salary_addition_type_id,
                    'salary_addition_type' => $salary_addition->salary_addition_type->name,
                    'amount' => $salary_addition->amount,
                ];
            }

            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
