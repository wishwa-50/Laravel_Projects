<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanArrearsFollowUpRequest;
use Modules\BusinessLoan\app\Models\BusinessLoanArrearsFollowUp;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanFdo;
use Yajra\DataTables\Facades\DataTables;

class BusinessLoanArrearsFollowUpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $startDate = null;
                    $endDate = null;

                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[1])->endOfDay();
                        }
                    }
                    $query = BusinessLoanFacilityDetails::with('customer', 'route.fdo', 'created_by','approvals')
                        // ->branchFilter($request->branch_id)
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->whereIn('facility_status', ['activated', 'matured'])
                        ->where('arrears_amount', '>', '0')
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('created_at', [$startDate, $endDate]);
                        });


                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('facility_charges_status', function ($data) {
                        return $data->facility_charges_status == "paid" ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_charges_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_status . '</span>';
                    })
                    ->addColumn('approved_status', function ($data) {
                        return $data->approved_status == "hoo-approve" ? '<span class="badge bg-success">HOO-approve</span>' : '<span class="badge bg-info" style=" text-transform: capitalize;">' . $data->approved_status . '</span>';
                    })
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('business_loan-operation-arrears_follow-view')) {
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($query->id) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-operation-arrears_follow-view')) {
                            $buttons .= ' <button class="btn btn-primary btn-sm btn-follow-up my-1" data-data=\'' . json_encode($query->id) . '\'><i class="ri-user-search-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'facility_charges_status', 'facility_status', 'approved_status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            $date = now();
            return view('businessloan::Reports.ArrearsFollowUps.index', ['branchs' => $branchs, 'date' => $date]);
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
    public function store(BusinessLoanArrearsFollowUpRequest $request)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $input['created_by'] = auth()->user()->id;
            $input['reminder_date'] = now();
            $data =  BusinessLoanArrearsFollowUp::create($input);
            DB::commit();
            if ($data) {
                return response()->json(['message' => 'Saved Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => "Server error..", 'status' => false], 500);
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

    public function bl_arrears_follow_up_data(Request $request)
    {
        try {
            if ($request->ajax()) {
                // dd($request->all());
                $data = BusinessLoanArrearsFollowUp::with('facility','user','offzrec')->where('facility_id', $request->facility_id)->latest('id');
                // dd($data->get());
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    //  ->addColumn('recOff_fdo_name', function ($data) {
                    //     return $data->recOff->fdo->name;
                    // })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function getActiveFDOs()
    {
        $activeFdos = BusinessLoanFdo::with('fdo')
                        ->where('fdo_status', 'active')
                        ->get()
                        ->unique('fdo_id')
                        ->map(function ($item) {
                            return [
                                'id' => $item->fdo->id,
                                'name' => $item->fdo->name,
                            ];
                        })
                        ->values();

        return response()->json($activeFdos);

    }
}
