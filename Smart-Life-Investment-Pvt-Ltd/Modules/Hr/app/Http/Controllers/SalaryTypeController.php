<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\SalaryTypeRequest;
use Modules\Hr\app\Models\SalaryType;

class SalaryTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-payroll-salary_type-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-payroll-salary_type-create', ['only' => ['store']]);
        $this->middleware('permission:hr-payroll-salary_type-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-payroll-salary_type-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return SalaryType::with('company')->get();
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
    public function store(SalaryTypeRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['created_by'] = Auth::id();
            $salaryType = SalaryType::create($data);

            DB::commit();
            return response()->json($salaryType, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(SalaryType $salaryType)
    {
        return $salaryType;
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
    public function update(SalaryTypeRequest $request, SalaryType $salaryType)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['updated_by'] = Auth::id();
            $salaryType->update($data);

            DB::commit();
            return response()->json($salaryType, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SalaryType $salaryType)
    {
        try {
            $salaryType->update(['deleted_by' => Auth::id()]);
            $salaryType->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
