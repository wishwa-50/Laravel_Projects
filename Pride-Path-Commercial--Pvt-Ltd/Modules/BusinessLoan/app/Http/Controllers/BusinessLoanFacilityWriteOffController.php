<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\PdfUpload;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanFacilityWriteOffRequest;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityWriteOff;
use Yajra\DataTables\DataTables;

class BusinessLoanFacilityWriteOffController extends Controller
{
    use PdfUpload;

    // micro_loan-operation-write_off-approve
    // micro_loan-operation-write_off-reject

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
                $data = BusinessLoanFacilityWriteOff::with('facility.customer', 'request_user_for_search');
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
                    ->addColumn('write_off_attachment', function ($data) {
                        if ($data->write_off_attachment) {
                            return '<a href="' . asset('storage/' . $data->write_off_attachment) . '" target="_blank" class="btn btn-sm btn-info">View</a>';
                        } else {
                            return '';
                        }
                    })
                    ->rawColumns(['facility_status', 'status', 'write_off_attachment'])
                    ->make(true);
            }
            return view('businessloan::Facility_Write_off.index');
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
    public function store(BusinessLoanFacilityWriteOffRequest $request)
    {
        try {
            $input = $request->all();

            $facility = BusinessLoanFacilityDetails::where('facility_code', $request->facility_code)->first();

            $exists = BusinessLoanFacilityWriteOff::where('facility_id', $facility->id)->exists();

            if ($exists) {
                // Record exists
                return response()->json(['message' => 'This facility has already been write off request...', 'status' => false], 500);
            }

            if ($facility) {
                $currentDate = Carbon::today()->format('Y-m-d');
                $input['facility_id'] = $facility->id;
                $input['date'] = $currentDate;
                $input['request_user'] = auth()->user()->id;
                $input['request_ip'] = $request->ip();
                $input['interest_balance'] = $facility->interest_balance;
                $input['capital_balance'] = $facility->capital_balance;

                if ($request->hasFile('write_off_attachment')) {
                    $input['write_off_attachment'] = $this->save_pdf($request->file('write_off_attachment'), 'WriteOff_Attachment', null);
                } else {
                    // Set to null or a default value if the file is not present
                    $input['write_off_attachment'] = null;
                }
                $input['request_date'] = now();
                $data = BusinessLoanFacilityWriteOff::create($input);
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
}
