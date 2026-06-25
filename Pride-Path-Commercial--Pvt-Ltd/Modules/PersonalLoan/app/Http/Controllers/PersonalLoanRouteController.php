<?php

namespace Modules\PersonalLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cities;
use Modules\PersonalLoan\app\Http\Requests\PersonalLoanRouteRequest;
use Modules\PersonalLoan\app\Models\PersonalLoanFdo;
use Modules\PersonalLoan\app\Models\PersonalLoanRoute;
use Yajra\DataTables\Facades\DataTables;

class PersonalLoanRouteController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:personal_loan-operation-routes-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:personal_loan-operation-routes-view|personal_loan-operation-routes-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:personal_loan-operation-routes-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = PersonalLoanRoute::with('branch', 'village_from', 'village_to', 'fdo');
                } else {
                    $data = PersonalLoanRoute::with('branch', 'village_from', 'village_to', 'fdo')->where('branch', auth()->user()->branch_id);
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($user) {
                        $buttons = '';
                        if (auth()->user()->can('personal_loan-operation-routes-view')) {
                            $buttons .= '<button class="btn btn-info btn-sm" id="btnShow" data-id="' . $user->id . '">';
                            $buttons .= '<i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-operation-routes-update')) {
                            $buttons .= ' <button class="btn btn-warning btn-sm" id="btnEdit" data-id="' . $user->id . '">';
                            $buttons .= '<i class="ri ri-edit-2-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branches = Branch::all();
            } else {
                $branches = Branch::where('id', $user->branch_id)->get();
            }
            return view('personalloan::Routes.index', compact('branches'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('personalloan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PersonalLoanRouteRequest $request)
    {
        try {
            $route = $this->commonCreate($request->all(), PersonalLoanRoute::class);
            $input = [
                'route_id' => $route->id,
                'created_by' => auth()->user()->id,
                'fdo_id' => $route->fdo_id,
                'active_date' => now()
            ];
            $saveFdo = PersonalLoanFdo::create($input);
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
        $data = PersonalLoanRoute::findOrFail($id);
        return $data;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = PersonalLoanRoute::findOrFail($id);
        return $data;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PersonalLoanRouteRequest $request, $id)
    {
        try {
            $route = $this->commonUpdate($id, $request->all(), PersonalLoanRoute::class);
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
            $route = PersonalLoanRoute::where('branch', $id)->get();
            return $route;
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }

    public function get_fdo(){
        try {
            //code...
            $fdo = PersonalLoanFdo::with('fdo', 'fdo.userDetails')->get();
            return $fdo;
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }
}
