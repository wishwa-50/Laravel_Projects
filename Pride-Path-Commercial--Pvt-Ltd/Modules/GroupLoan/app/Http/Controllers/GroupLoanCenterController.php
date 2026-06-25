<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;
use Modules\Admin\app\Models\Villages;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Http\Requests\GroupLoanCenterRequest;
use Modules\GroupLoan\app\Models\GroupLoanCenter;
use Modules\GroupLoan\app\Models\GroupLoanCenterHasFDO;
use Modules\GroupLoan\app\Models\GroupLoanCustomerFamilyDetail;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class GroupLoanCenterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-operation-centers-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:micro_loan-operation-centers-view|micro_loan-operation-centers-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:micro_loan-operation-centers-update', ['only' => ['edit', 'update']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = GroupLoanCenter::with('branch', 'village', 'has_fdo', 'leader');
                } else {
                    $data = GroupLoanCenter::with('branch', 'village', 'has_fdo', 'leader')->where('branch_id', auth()->user()->branch_id);
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('branch', function ($data) {
                        return $data->branch->name ?? '' . ' - ' . $data->branch->code ?? '';
                    })
                    ->addColumn('village', function ($data) {
                        return ($data->village->village_name ?? '') . ' - ' .
                            ($data->village ? $data->village->village_code : '-');
                    })
                    ->addColumn('fdo', function ($data) {
                        $latestFdo = $data->has_fdo()->where('fdo_status', 'active')->with('fdo')->latest()->first();
                        return $latestFdo->fdo->name ?? '-';
                    })
                    ->addColumn('leader', function ($data) {
                        return $data->leader->name_with_initial ?? '';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        //                        if (!empty($data->roles[0]) && $data->roles[0]->id != 1) {
                        if (auth()->user()->can('micro_loan-operation-centers-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show m-1 btnView" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-operation-centers-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit m-1 btnEdit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-2-fill"></i></button> ';
                        }
                        // if (auth()->user()->can('delete-user')) {
                        //                        $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('group_loan.centers.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                        // }
                        //                        }
                        return $buttons;
                    })
                    ->rawColumns(['branch', 'fdo', 'leader', 'village', 'action'])
                    ->make(true);
            }
            $exist_leader_list = GroupLoanCenter::pluck('leader_id')->toArray();
            if (auth()->user()->hasRole('super_admin')) {
                $branches = Branch::all();
                $customers = Customer::whereNotIn('id', $exist_leader_list)->get();
            } else {
                $branches = Branch::where('id', auth()->user()->branch_id ?? '')->get();
                $customers = Customer::whereNotIn('id', $exist_leader_list)->where('branch_id', auth()->user()->branch_id ?? '')->get();
            }
            $provinces = Province::all();
            $districts = District::all();
            $cities = Cities::all();
            $cros = User::with('userDetails.designation')
                ->whereHas('userDetails.designation', function ($q) {
                    $q->whereIn('code', ['FDO', 'fdo']);
                })
                ->get();
            if (auth()->user()->hasRole('super_admin')) {
                $villages = Villages::all();
            } else {
                $villages = [];
            }
            return view('grouploan::Centers.index', compact('branches', 'villages', 'cros', 'provinces', 'districts', 'cities', 'customers'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupLoanCenterRequest $request)
    {
        $request->merge([
            'created_date' => now(),
            'created_by' => auth()->user()->id,
        ]);
        try {
            DB::beginTransaction();
            $center = GroupLoanCenter::create($request->all());

            $request->merge([
                'center_id' => $center->id
            ]);
            $fdo = new GroupLoanCenterHasFDO();
            $fdo->center_id = $center->id;
            $fdo->fdo_id = $request->fdo_id;
            $fdo->active_date = Carbon::now();
            $fdo->created_by = $request->created_by;
            $fdo->save();

            DB::commit();
            if ($center) {
                return response()->json(['message' => 'Center Created Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grouploan::create');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('grouploan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('grouploan::edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $center = GroupLoanCenter::findOrFail($id);
            $center->deleted_by = auth()->user()->id;
            $center->update();
            $center->delete();
            return response()->json(['message' => 'Center Successfully Deleted', 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => "Something went wrong", 'status' => false], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): \Illuminate\Http\JsonResponse
    {

        $request->merge([
            'updated_by' => auth()->user()->id,
        ]);
        try {
            $center = GroupLoanCenter::findOrFail($id);
            $center->update($request->all());
            if ($center) {
                return response()->json(['message' => 'Center Updated Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function center_code(Request $request)
    {
        try {
            $centerCount = GroupLoanCenter::where('branch_id', $request->branch_id)->withTrashed()->latest()->count();
            if ($centerCount) {
                $center = $centerCount + 1;
            } else {
                $center = 1;
            }
            $centerCode = $center;
            return response()->json(['code' => $centerCode, 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function villages(Request $request, $id)
    {
        try {
            // Fetch all villages
            $villages = DB::select("SELECT * FROM villages");

            $fdosQuery = User::with('userDetails', 'userDetails.designation')
                ->whereHas('branches', function ($query) use ($id) {
                    $query->where('branches.id', $id);
                })
                ->whereHas('userDetails.designation', function ($q) {
                    $q->whereIn('code', ['FDO', 'fdo']);
                });

            // if ($request->changeForm == 'add') {
            //     $exist_fdo_list = GroupLoanCenter::pluck('fdo_id')->toArray();
            //     $fdosQuery->whereNotIn('id', $exist_fdo_list);
            // }

            $fdos = $fdosQuery->get();

            $leaders = $this->leaders($id, $request->changeForm);

            return response()->json([
                'villages' => $villages,
                'fdos' => $fdos,
                'leaders' => $leaders
            ]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    public function leaders($id, $changeForm = null)
    {
        try {
            $customers_in_centers = GroupLoanCustomerFamilyDetail::where('status', 'active')->pluck('customer_id')->toArray();
            if ($changeForm == 'edit' || $changeForm == 'view') {
                $customers = Customer::select('id', 'nic', 'name_with_initial','mobile_no')->where('branch_id', $id)
                    // ->whereNotIn('id', $customers_in_centers)
                    // ->where('joining_fee', '!=', NULL)
                    ->get();
            } else {
                $exist_leader_list = GroupLoanCenter::pluck('leader_id')->toArray();
                $customers = Customer::select('id', 'nic', 'name_with_initial','mobile_no')->where('branch_id', $id)
                    ->whereNotIn('id', array_merge($exist_leader_list, $customers_in_centers))
                    // ->where('joining_fee', '!=', NULL)
                    // ->whereHas('group_loans', function ($q) {
                    //     $q->whereNotIn('facility_status', ['activated']);
                    // })
                    ->get();
            }
            return $customers;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_centers()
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
            $centers = GroupLoanCenter::all();
            foreach ($centers as $cen) {
                // Populate the locations array with latitude, longitude, and name.
                $locations[] = [
                    'lat' => $cen->lan,
                    'lon' => $cen->long,
                    'name' => $cen->center_name
                ];
            }
            return response()->json($locations);
        } catch (Throwable $th) {
            return response()->json($th->getMessage());
        }
    }
}
