<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\SalaryChangeForPeriodRequest;
use Modules\Hr\app\Models\SalaryChangeForPeriod;

class SalaryChangeForPeriodController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-payroll-salary_changes_for_the_period-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-payroll-salary_changes_for_the_period-create', ['only' => ['store']]);
        $this->middleware('permission:hr-payroll-salary_changes_for_the_period-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-payroll-salary_changes_for_the_period-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return SalaryChangeForPeriod::with('company', 'employee.bank_account.bank', 'employee.bank_account.bank_branch', 'salaryAdditions', 'salaryDeductions')->get();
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
    public function store(SalaryChangeForPeriodRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->except(['salary_additions', 'salary_deductions'])->toArray();
            $data['created_by'] = Auth::id();
            $salary_changes_for_the_period = SalaryChangeForPeriod::create($data);

            $totalSalaryAddition = 0;
            foreach ($request->salary_additions as $salaryAddition) {
                $totalSalaryAddition += $salaryAddition['addition_amount'];
                $salaryAddition['salary_change_for_period_id'] = $salary_changes_for_the_period->id;
                $salary_changes_for_the_period->salaryAdditions()->create($salaryAddition);
            }

            $totalSalaryDeduction = 0;
            foreach ($request->salary_deductions as $salaryDeduction) {
                $totalSalaryDeduction += $salaryDeduction['deduction_amount'];
                $salaryDeduction['salary_change_for_period_id'] = $salary_changes_for_the_period->id;
                $salary_changes_for_the_period->salaryDeductions()->create($salaryDeduction);
            }

            $salary_changes_for_the_period->salary_addition_total =  $totalSalaryAddition;
            $salary_changes_for_the_period->salary_deduction_total = $totalSalaryDeduction;
            $salary_changes_for_the_period->save();

            DB::commit();
            return response()->json($salary_changes_for_the_period, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(SalaryChangeForPeriod $salary_changes_for_the_period)
    {
        return $salary_changes_for_the_period->load('company', 'employee');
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
    public function update(SalaryChangeForPeriodRequest $request, SalaryChangeForPeriod $salary_changes_for_the_period)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->except(['salary_additions', 'salary_deductions'])->toArray();
            $data['updated_by'] = Auth::id();
            $salary_changes_for_the_period->update($data);

            $totalSalaryAddition = 0;
            foreach ($request->salary_additions as $salaryAddition) {
                $totalSalaryAddition += $salaryAddition['addition_amount'];
                $salaryAddition['salary_change_for_period_id'] = $salary_changes_for_the_period->id;
                $salary_changes_for_the_period->salaryAdditions()->updateOrCreate(['salary_addition_id' => $salaryAddition['salary_addition_id']], $salaryAddition);
            }

            $totalSalaryDeduction = 0;
            foreach ($request->salary_deductions as $salaryDeduction) {
                $totalSalaryDeduction += $salaryDeduction['deduction_amount'];
                $salaryDeduction['salary_change_for_period_id'] = $salary_changes_for_the_period->id;
                $salary_changes_for_the_period->salaryDeductions()->updateOrCreate(['salary_deduction_id' => $salaryDeduction['salary_deduction_id']], $salaryDeduction);
            }

            $salary_changes_for_the_period->salary_addition_total =  $totalSalaryAddition;
            $salary_changes_for_the_period->salary_deduction_total = $totalSalaryDeduction;
            $salary_changes_for_the_period->save();

            DB::commit();
            return response()->json($salary_changes_for_the_period, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SalaryChangeForPeriod $salary_changes_for_the_period)
    {
        try {
            $salary_changes_for_the_period->update(['deleted_by' => Auth::id()]);
            $salary_changes_for_the_period->salaryAdditions()->delete();
            $salary_changes_for_the_period->salaryDeductions()->delete();
            $salary_changes_for_the_period->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
