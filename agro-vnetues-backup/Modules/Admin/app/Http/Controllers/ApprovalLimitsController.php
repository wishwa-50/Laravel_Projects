<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Admin\app\Http\Requests\ApprovalLimitsRequest;
use Modules\Admin\app\Models\ApprovalLimits;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class ApprovalLimitsController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-loan-approval_limitation-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-loan-approval_limitation-view|admin-loan-approval_limitation-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-loan-approval_limitation-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = ApprovalLimits::with('role');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('id', function () {
                    static $id = 1;
                    return $id++;
                })
                ->addColumn('approve_limit',function ($data){
                    $approve = number_format($data->approve_limit, 2, '.', ',');
                    return $approve;
                })
                ->addColumn('action', function ($data) {
                    $buttons = '';
                    if (auth()->user()->can('admin-loan-approval_limitation-update')) {
                    $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-id="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button> ';
                    }
                    return $buttons;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        $roles = Role::all()->whereIn('name', ['HOO', 'RM']);
        return view('admin::Loan.approval_limits', ['roles' => $roles]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ApprovalLimitsRequest $request)
    {
        try {

            $approveLimit = $this->commonCreate($request->all(), ApprovalLimits::class);
            return response()->json(['message' => 'Approval Limit Created Successfully', 'status' => true]);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return ApprovalLimits::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ApprovalLimitsRequest $request, $id)
    {
        try {
            $approveLimit = $this->commonUpdate($id, $request->all(), ApprovalLimits::class);
            return response()->json(['message' => 'Approval Limit Updated Successfully', 'status' => true]);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
