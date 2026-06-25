<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Branch;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanFdoRequest;
use Modules\BusinessLoan\app\Models\BusinessLoanFdo;
use Modules\BusinessLoan\app\Models\BusinessLoanRoute;
use Yajra\DataTables\DataTables;

class BusinessLoanFdoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:business_loan-operation-add_change_fdo-add_change', ['only' => ['create', 'store']]);
        $this->middleware('permission:business_loan-operation-add_change_fdo-view|business_loan-operation-add_change_fdo-add_change', ['only' => ['index', 'show']]);
    }

    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = BusinessLoanFdo::with('route.branch', 'fdo');
                } else {
                    $data = BusinessLoanFdo::with('route.branch', 'fdo')->whereHas('route.branch', function ($q) {
                        $q->where('branch', auth()->user()->branch_id);
                    });
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('id', function ($data) {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('fdo_status', function ($data) {
                        $status = $data->fdo_status;
                        switch ($status) {
                            case 'active':
                                $badgeClass = 'badge bg-success text-uppercase';
                                break;
                            case 'inactive':
                                $badgeClass = 'badge bg-danger text-uppercase';
                                break;
                        }
                        return '<span class="' . $badgeClass . '  ">' . $status . '</span>';
                    })
                    ->rawColumns(['action', 'fdo_status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branches = Branch::all();
            } else {
                $branches = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::FDO.index', compact('branches'));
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
    public function store(BusinessLoanFdoRequest $request)
    {
        try {
            $fdod = BusinessLoanFdo::where('route_id', $request->route_id)
                ->where('fdo_status', 'active')
                ->latest();
            if ($fdod) {
                $fdod->update([
                    'fdo_status' => 'inactive',
                    'updated_by' => Auth::user()->id,
                    'inactive_date' => now(),
                ]);
            }
            $input = $request->all();
            $input['updated_by'] = Auth::user()->id;
            $input['active_date'] = now();
            $saveFdo = BusinessLoanFdo::create($input);
            $updateFdo = BusinessLoanRoute::where('id', $saveFdo->route_id)->first();
            $updateFdo->update([
                'fdo_id' => $saveFdo->fdo_id,
                'updated_by' => Auth::user()->id,
            ]);
            return response()->json(['message' => 'FDO updated successfully.', 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('businessloan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('businessloan::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function get_route_by_fdos($id)
    {
        try {
            $routes = BusinessLoanRoute::where('branch', $id)->get();
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $fdo = User::with('userDetails.designation')
                    ->whereHas('userDetails.designation', function ($query) {
                        $query->where('code', 'FDO');
                    })
                    ->get();
            } else {
                $fdo = User::with('userDetails.designation')
                    ->whereIn('branch_id', [$user->branch_id])
                    ->whereHas('userDetails.designation', function ($query) {
                        $query->where('code', 'FDO');
                    })
                    ->get();
            }

            return response()->json(['routes' => $routes, 'fdos' => $fdo]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function get_route_by_fdo($id)
    {
        try {
            $fdo_id = BusinessLoanRoute::find($id);
            return response()->json(['fdo_id' => $fdo_id->fdo_id]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
    
}
