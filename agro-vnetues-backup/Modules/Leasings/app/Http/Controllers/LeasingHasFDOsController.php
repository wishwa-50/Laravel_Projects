<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Leasings\app\Http\Requests\LeasingHasFDOsRequest;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingHasFDOs;
use Yajra\DataTables\Facades\DataTables;

class LeasingHasFDOsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                //                if(auth()->user()->hasRole('super_admin')) {
                //                    $data = LeasingHasFDOs::with( 'fdo');
                //                }else{
                //                    $data = LeasingHasFDOs::with( 'fdo');
                //            }
                $data = LeasingHasFDOs::with('fdo', 'facility');
                return DataTables::of($data)
                    ->addIndexColumn()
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
            if (auth()->user()->hasRole('super_admin')) {
                $branchs = Branch::with('centers')->get();
            } else {
                $branchs = Branch::with('centers')->where('id', auth()->user()->branch_id ?? '')->get();
            }
            $users = User::with('userDetails', 'userDetails.designation')
                ->whereHas('userDetails.designation', function ($query) use ($request) {
                    $query->whereIn('code', ['FDO', 'fdo']);
                })->get();
            return view('leasings::CRO.index', compact('branchs', 'users'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leasings::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LeasingHasFDOsRequest $request)
    {
        try {
            DB::beginTransaction();
            $facility_id = LeasingFacilityDetail::where('facility_code', $request->facility_code)->pluck('id')->first();
            if (empty($facility_id))
                return response()->json(['message' => 'Please Enter Valid Facility Code !', 'status' => false], 500);

            $latestCRO = LeasingHasFDOs::where('fdo_status', 'active')
                ->latest()
                ->first();
            if ($latestCRO) {
                $latestCRO->inactive_date = Carbon::now()->format('Y-m-d');
                $latestCRO->fdo_status = 'inactive';
                $latestCRO->updated_by = auth()->user()->id;
                $latestCRO->update();
            }
            $request->merge([
                'created_by' => auth()->user()->id,
                'active_date' => Carbon::now(),
                'facility_id' => $facility_id
            ]);
            $cro = LeasingHasFDOs::create($request->all());
            DB::commit();
            if ($cro) {
                return response()->json(['message' => 'FDO Changed Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'something went wrong please try again !', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('leasings::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('leasings::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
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

    public function get_facility_fdo(Request $request)
    {
        $currentFdo = LeasingHasFDOs::with('facility', 'fdo', 'fdo.userDetails')
            ->where('fdo_status', 'active')
            ->whereHas('facility', function ($q) use ($request) {
                $q->where('facility_code', $request->facility_code);
            })
            ->latest('id')
            ->first();
        // ->where('status','active')

        $fdo = User::with('userDetails', 'userDetails.designation')
            ->whereHas('userDetails.designation', function ($query) use ($request) {
                $query->whereIn('code', ['FDO', 'fdo']);
            })->whereNotIn('id', [$currentFdo->fdo_id])
            ->get();

        return [
            'currentFdo' => $currentFdo,
            'fdo' => $fdo
        ];
    }

    public function get_facility_wise_fdos(Request $request)
    {
        try {
            if ($request->branch_id == "all") {
                $fdos = LeasingHasFDOs::with('fdo')->where('fdo_status', 'active')
                ->get()
                ->pluck('fdo')
                ->unique('id');
            } else {
                $fdos = LeasingHasFDOs::with('fdo', 'facility.customer')->where('fdo_status', 'active')
                    ->whereHas('facility.customer', function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id);
                    })
                    ->get()
                    ->pluck('fdo')
                    ->unique('id');

            }
            return $fdos;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
