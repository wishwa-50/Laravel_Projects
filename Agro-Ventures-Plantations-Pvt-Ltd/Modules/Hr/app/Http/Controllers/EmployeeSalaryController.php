<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\EmployeeSalaryRequest;
use Modules\Hr\app\Models\EmployeeSalary;

class EmployeeSalaryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return EmployeeSalary::with('employee')->get();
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
    public function store(EmployeeSalaryRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['created_by'] = Auth::id();
            $salary = EmployeeSalary::create($data);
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
    public function show(EmployeeSalary $salary)
    {
        return $salary;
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
    public function update(EmployeeSalaryRequest $request, EmployeeSalary $salary)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['updated_by'] = Auth::id();
            $salary->update($data);

            DB::commit();
            return response()->json($salary, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeSalary $salary)
    {
        try {
            $salary->update(['deleted_by' => Auth::id()]);
            $salary->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
