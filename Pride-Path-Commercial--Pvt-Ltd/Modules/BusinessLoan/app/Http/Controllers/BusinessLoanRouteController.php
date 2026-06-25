<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\Route;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanRouteRequest;
use Modules\BusinessLoan\app\Models\BusinessLoanFdo;
use Modules\BusinessLoan\app\Models\BusinessLoanRoute;
use Yajra\DataTables\Facades\DataTables;

class BusinessLoanRouteController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:business_loan-operation-routes-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:business_loan-operation-routes-view|business_loan-operation-routes-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:business_loan-operation-routes-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = BusinessLoanRoute::with('branch', 'village_from', 'village_to', 'fdo');
                } else {
                    $data = BusinessLoanRoute::with('branch', 'village_from', 'village_to', 'fdo')->where('branch', auth()->user()->branch_id);
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('branch_name', function ($data) {
                        $branchname = Branch::find($data->branch);
                        return $branchname ? $branchname->name : '';
                        // return $data->branch ?? '';
                    })
                    ->addColumn('village', function ($data) {
                        return  $data->village_from2->village_name ?? '';
                    })
                    ->addColumn('village_name_to', function ($data) {
                        return $data->village_to2->village_name ?? '';
                    })
                    ->addColumn('fdo_name', function ($data) {
                        return $data->fdo->name ?? '';
                    })
                    ->addColumn('action', function ($user) {
                        $buttons = '';
                        if (auth()->user()->can('business_loan-operation-routes-view')) {
                            $buttons .= '<button class="btn btn-info btn-sm" id="btnShow" data-id="' . $user->id . '">';
                            $buttons .= '<i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-operation-routes-update')) {
                            $buttons .= ' <button class="btn btn-warning btn-sm" id="btnEdit" data-id="' . $user->id . '">';
                            $buttons .= '<i class="ri ri-edit-2-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'route_name', 'branch_name', 'village_from_display', 'village_name_to', 'fdo_name'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branches = Branch::all();
            } else {
                $branches = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Routes.index', compact('branches'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('businessloan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BusinessLoanRouteRequest $request)
    {
        try {
            $route = $this->commonCreate($request->all(), BusinessLoanRoute::class);
            $input = [
                'route_id' => $route->id,
                'created_by' => auth()->user()->id,
                'fdo_id' => $route->fdo_id,
                'active_date' => now()
            ];
            $saveFdo = BusinessLoanFdo::create($input);
            if ($route) {
                return response()->json(['message' => 'Route Created Successfully ', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $data = BusinessLoanRoute::findOrFail($id);
        return $data;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = BusinessLoanRoute::findOrFail($id);
        return $data;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BusinessLoanRouteRequest $request, $id)
    {
        try {
            $route = $this->commonUpdate($id, $request->all(), BusinessLoanRoute::class);
            //            dd($route);
            if ($route) {
                return response()->json(['message' => 'Route updated successfully.', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function get_cities($id)
    {
        try {
            $branch = Branch::with('villages')->find($id);
            $villages = $branch->villages;
            $fdo = User::with('userDetails.designation')
                ->where('branch_id', $id)
                ->whereHas('userDetails.designation', function ($query) {
                    $query->where('code', 'FDO');
                })->get();
            return response()->json(['data' => $villages, 'fdos' => $fdo]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_branch_wise_routes($id)
    {
        try {
            $route = BusinessLoanRoute::where('branch', $id)->get();
            return $route;
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }
}
