<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Http\Requests\CommissionForPeriodRequest;
use Modules\Hr\app\Models\CommissionForPeriod;

class CommissionForPeriodController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-payroll-commission_for_the_period-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-payroll-commission_for_the_period-create', ['only' => ['store']]);
        $this->middleware('permission:hr-payroll-commission_for_the_period-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-payroll-commission_for_the_period-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return CommissionForPeriod::with('company', 'employee', 'commissionType')->get();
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
    public function store(CommissionForPeriodRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['created_by'] = Auth::id();
            $commissions_for_the_period = CommissionForPeriod::create($data);

            DB::commit();
            return response()->json($commissions_for_the_period, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(CommissionForPeriod $commissions_for_the_period)
    {
        return $commissions_for_the_period;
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
    public function update(CommissionForPeriodRequest $request, CommissionForPeriod $commissions_for_the_period)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['updated_by'] = Auth::id();
            $commissions_for_the_period->update($data);
            
            DB::commit();
            return response()->json($commissions_for_the_period, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CommissionForPeriod $commissions_for_the_period)
    {
        try {
            $commissions_for_the_period->update(['deleted_by' => Auth::id()]);
            $commissions_for_the_period->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
