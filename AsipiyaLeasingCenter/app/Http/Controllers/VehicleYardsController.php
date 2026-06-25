<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AccountCenterService;
use App\Models\VehicleYards;
use App\Http\Requests\UpdateVehicleYardsRequest;
use App\Http\Requests\StoreVehicleYardsRequest;

class VehicleYardsController extends Controller
{
    protected $accountCenterService;
    protected $loanScheduleService;

    public function __construct(AccountCenterService $accountCenterService, \App\Services\LoanScheduleService $loanScheduleService)
    {
        $this->accountCenterService = $accountCenterService;
        $this->loanScheduleService = $loanScheduleService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $yards = VehicleYards::orderBy('created_at', 'desc');
            return \Yajra\DataTables\Facades\DataTables::of($yards)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $editBtn = '<button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-circle me-1" onclick=\'editVehicleYard(' . json_encode($row) . ')\'><i class="bi bi-pencil"></i></button>';
                    $deleteBtn = '<button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle" onclick=\'deleteVehicleYard(' . $row->id . ')\'><i class="bi bi-trash"></i></button>';
                    return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
                })
                ->addColumn('contact_info', function ($row) {
                    $html = '<div><i class="bi bi-telephone-fill me-1 text-muted"></i>' . ($row->yard_contact_no ?: 'N/A') . '</div>';
                    if ($row->mobile_no) {
                        $html .= '<small class="text-muted"><i class="bi bi-phone me-1"></i>' . $row->mobile_no . '</small>';
                    }
                    return $html;
                })
                ->addColumn('status', function ($row) {
                    return $row->status 
                        ? '<span class="badge bg-success">Active</span>' 
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->rawColumns(['action', 'contact_info', 'status'])
                ->make(true);
        }
        return view('pages.VehicleYards.VehicleYardsCreate');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.VehicleYards.VehicleYardsCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVehicleYardsRequest $request)
    {
        VehicleYards::create($request->all());

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Vehicle yard created successfully.']);
        }

        return redirect()->back()->with('success', 'Vehicle yard created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVehicleYardsRequest $request, VehicleYards $vehicle_yard)
    {
        $vehicle_yard->update($request->all());

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Vehicle yard updated successfully.']);
        }

        return redirect()->back()->with('success', 'Vehicle yard updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VehicleYards $vehicle_yard)
    {
        $vehicle_yard->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Vehicle yard deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Vehicle yard deleted successfully.');
    }
}
