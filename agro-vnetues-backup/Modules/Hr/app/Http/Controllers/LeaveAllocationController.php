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
use Modules\Hr\app\Http\Requests\LeaveAllocationRequest;
use Modules\Hr\app\Models\LeaveAllocation;
use Modules\Hr\app\Models\LeaveAllocationDetail;

class LeaveAllocationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-leave-leave_allocation-view|sanctum', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-leave-leave_allocation-create|sanctum', ['only' => ['store']]);
        $this->middleware('permission:hr-leave-leave_allocation-edit|sanctum', ['only' => ['update']]);
        $this->middleware('permission:hr-leave-leave_allocation-delete|sanctum', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return LeaveAllocation::with('company', 'employee', 'leaveAllocationDetails.leave_type')->get();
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
    public function store(LeaveAllocationRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['created_by'] = Auth::id();
            $allocation = LeaveAllocation::create($data);
            if (is_array($request->leave_type_id) && is_array($request->leave_counts) && count($request->leave_type_id) === count($request->leave_counts)) {
                $details = collect($request->leave_type_id)->map(function ($leave_type, $key) use ($request) {
                    return [
                        'leave_type_id' => $leave_type,
                        'leave_counts' => $request->leave_counts[$key],
                    ];
                });
        
                $allocation->leaveAllocationDetails()->createMany($details->toArray());
            } else {
                throw new \Exception("Mismatched or missing leave type IDs and counts.");
                DB::rollBack();
                return response()->json(['error' => 'Mismatched or missing leave type IDs and counts.'], 500);
            }
            DB::commit();
            return response()->json($allocation, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(LeaveAllocation $allocation)
    {
        return $allocation->load('leaveAllocationDetails');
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
    public function update(LeaveAllocationRequest $request, LeaveAllocation $allocation)
    {
        DB::beginTransaction();
        try {
            $data = collect($request->validated())->toArray();
            $data['updated_by'] = Auth::id();
            $allocation->update($data);
            if (is_array($request->leave_type_id) && is_array($request->leave_counts) && count($request->leave_type_id) === count($request->leave_counts)) {
                $existingDetails = $allocation->leaveAllocationDetails()->get();
    
                $details = collect($request->leave_type_id)->map(function ($leave_type, $key) use ($request) {
                    return [
                        'leave_type_id' => $leave_type,
                        'leave_counts' => $request->leave_counts[$key],
                    ];
                });
            
                foreach ($details as $detail) {
                    $existingDetail = $existingDetails->firstWhere('leave_type_id', $detail['leave_type_id']);
                    
                    if ($existingDetail) {
                        $existingDetail->update(['leave_counts' => $detail['leave_counts']]);
                    } else {
                        $allocation->leaveAllocationDetails()->create($detail);
                    }
                }
            
                $incomingLeaveTypeIds = $request->leave_type_id;
                $leaveTypesToDelete = $existingDetails->whereNotIn('leave_type_id', $incomingLeaveTypeIds)->pluck('leave_type_id')->toArray();
                
                if (!empty($leaveTypesToDelete)) {
                    $allocation->leaveAllocationDetails()->whereIn('leave_type_id', $leaveTypesToDelete)->delete();
                }
            }
            DB::commit();
            return response()->json($allocation, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LeaveAllocation $allocation)
    {
        try {
            $allocation->update(['deleted_by' => Auth::id()]);
            $allocation->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
