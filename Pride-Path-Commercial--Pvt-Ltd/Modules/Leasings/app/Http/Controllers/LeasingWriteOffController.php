<?php

namespace Modules\Leasings\app\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Modules\Leasings\app\Models\LeasingWriteOff;
use Modules\Leasings\app\Models\LeasingFacilityDetail;

class LeasingWriteOffController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-operation-write_off-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:micro_loan-operation-write_off-view', ['only' => ['index', 'show']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LeasingWriteOff::with('facility.customer', 'request_user');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility->facility_status == "activated" ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-warning">' . $data->status . '</span>';
                    })
                    ->addColumn('status', function ($data) {
                        return $data->status == "approved" ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-warning">' . $data->status . '</span>';
                    })
                    // ->addColumn('action', function ($data) {
                    //     $buttons = '';
                    //     $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($data->id) . '\'>Show</button>';

                    // })
                    ->rawColumns(['facility_status', 'status'])
                    ->make(true);
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
        return view('leasings::Facility_Write_off.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $input = $request->all();
            $facility = LeasingFacilityDetail::where('facility_code', $request->facility_code)->first();
            if ($facility) {
                $currentDate = Carbon::today()->format('Y-m-d');
                $input['facility_id'] = $facility->id;
                $input['date'] = $currentDate;
                $input['request_user'] = auth()->user()->id;
                $input['request_ip'] = $request->ip();
                $input['interest_balance'] = $facility->interest_balance;
                $input['capital_balance'] = $facility->capital_balance;
                $data = LeasingWriteOff::create($input);
                if ($data) {
                    return response()->json(['message' => 'Facility WriteOff Requested', 'status' => true], 200);
                } else {
                    return response()->json(['message' => 'server error', 'status' => false], 500);
                }
            }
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
}
