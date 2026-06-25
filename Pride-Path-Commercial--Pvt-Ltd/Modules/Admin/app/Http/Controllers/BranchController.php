<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Admin\app\Http\Requests\BranchRequest;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\Designation;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;
use Modules\Admin\app\Models\UserDetails;
use Modules\Admin\app\Models\Villages;
use Modules\Finance\app\Models\FinanceBranchToBranchGlAccount;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Services\InterBranchCreateService;
use Modules\Hr\app\Models\Location;
use Throwable;
use Yajra\DataTables\DataTables;

class BranchController extends Controller
{
    use CommonCRUDTrait;

    protected $InterBranchCreateService;

    public function __construct(InterBranchCreateService $InterBranchCreateService)
    {
        $this->InterBranchCreateService = $InterBranchCreateService;
        $this->middleware('auth');
        $this->middleware('permission:admin-common-branch-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-branch-view|admin-common-branch-update|admin-common-branch-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-common-branch-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-common-branch-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = Branch::with('province', 'district', 'city', 'manager');
                }else{
                    $data = Branch::with('province', 'district', 'city', 'manager')->where('id',auth()->user()->branch_id??'');
                }
                return Datatables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('action', function ($inquiry) {
                        $buttons = '';
                        if (auth()->user()->can('admin-common-branch-update')) {
                            $buttons .= '<button class=" btn btn-sm btn-warning btnEdit" id="btnEdit" data-id="' . $inquiry->id . '">';
                            $buttons .= '<i class="ri-edit-2-line"></i></button>';
                        }
                        return $buttons;

                    })->rawColumns(['features_list', 'department', 'action', 'inquiryType', 'priority', 'contact_no', 'status'])->make(true);
            }

            $provinces = Province::all();
            $districts = District::all();
            $cities = Cities::all();
            $villages = Villages::all();
            $manager = Designation::select('id')->where('code','BM')->first();
            if ($manager) {
                $manager_ids = UserDetails::where('designation_id', $manager->id)->pluck('user_id')->toArray();
                // dd($manager_ids);
                $branchManagers = User::select('id','name')->whereIn('id', $manager_ids)->get();
            } else {
                $branchManagers = [];
            }
            $branches = Branch::with(
                'province',
                'district',
                'city'
            )->get();
            $gls = FinanceChartOfAccount::doesntHave('branch')->where('name', 'LIKE', '%petty%')->get();
            return view('admin::common.branch', compact('provinces', 'districts', 'cities', 'villages', 'branches', 'branchManagers', 'gls'));
        } catch (Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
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
    public function store(BranchRequest $request)
    {
        try {
            $fieldsToCapitalize = ['name'];
            $input = $this->capitalizeFields($request->all(), $fieldsToCapitalize);
            $branch = $this->commonCreate($input, Branch::class);
            // dd($input);
            $location = $this->commonCreate($input, Location::class);
            if ($branch) {
                $this->InterBranchCreateService->create($branch->id);
                return response()->json(['message' => 'Branch Created Successfully !', 'status' => true], 200);
            }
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
        return Branch::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BranchRequest $request, $id)
    {
        try {
            $fieldsToCapitalize = ['name'];
            $input = $this->capitalizeFields($request->all(), $fieldsToCapitalize);
            $branch = $this->commonUpdate($id, $input, Branch::class);
            $branch = $this->commonUpdate($id, $input, Location::class);
            if ($branch)
                return response()->json(['message' => 'Branch Updated Successfully !', 'status' => true], 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $branch = Branch::findOrFail($id);
        $branch->deleted_by = auth()->user()->id;
        $branch->update();
        $branch->delete();

        Location::findOrFail($id)->delete();

        return response()->json(['message' => 'success', 'status' => true]);
    }

    public function getVillagesByCities($id)
    {
        return Cities::findOrFail($id)->villages;
    }

    public function getOtherBranches($id)
    {
        return Branch::whereNot('id', $id)->get();
    }

    public function getOtherBranchesNotInBranchWiseGlAccount($id)
    {
        $otherBranchesInGlAccount = FinanceBranchToBranchGlAccount::where('from_branch_id', $id)->pluck('to_branch_id')->toArray();
        array_push($otherBranchesInGlAccount, $id);
        return Branch::whereNotIn('id', $otherBranchesInGlAccount)->get();
    }

    public function get_branches()
    {
        try {
            $locations = [];
            // $centers = GroupLoanCenter::with('user')->get();
            // foreach ($centers as $cen) {
            //     $count = $cen->user->where('is_logged', true)
            //         ->whereBetween('last_activity', [now()->startOfDay(), now()->endOfDay()])
            //         ->count();
            //     if ($count > 0) {
            //         $isLoggedUser = true;
            //     } else {
            //         $isLoggedUser = false;
            //     }
            //     $locations [] = [
            //         'lat' => $cen->address_latitude,
            //         'lon' => $cen->address_longitude,
            //         'name' => $cen->center_name,
            //         'count' => $count,
            //         'isLoggedUser' => $isLoggedUser
            //     ];
            // }
            $centers = Branch::all();
            foreach ($centers as $cen) {
                // Populate the locations array with latitude, longitude, and name.
                $locations[] = [
                    'lat' => $cen->latitude,
                    'lon' => $cen->longitude,
                    'name' => $cen->name,
                ];
            }
            return response()->json($locations);
        } catch (Throwable $th) {
            return response()->json($th->getMessage());
        }
    }
}
