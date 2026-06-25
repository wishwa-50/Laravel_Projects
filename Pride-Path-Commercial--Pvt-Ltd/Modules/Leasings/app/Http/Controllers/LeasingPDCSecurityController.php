<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Bank;
use Modules\Leasings\app\Http\Requests\LeasingPDCSecurityRequest;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingLoanCode;
use Modules\Leasings\app\Models\LeasingPDCSecurity;
use Throwable;
use Yajra\DataTables\DataTables;

class LeasingPDCSecurityController extends Controller
{
    use CommonCRUDTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LeasingPDCSecurity::with('customer', 'facility', 'bank')->latest('id');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal"';
                        $buttons .= 'class="btn btn-info btn-sm btn-show m-1" data-data="' . $data->id . '"><i class="ri ri-newspaper-fill"></i></button> ';
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal"';
                        $buttons .= 'class="btn btn-warning btn-sm btn-edit m-1" data-data="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button> ';

                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('leasings::PDC_Security.index');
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
    public function store(LeasingPDCSecurityRequest $request)
    {
        try {
            $facility = LeasingLoanCode::where('facility_code', $request->loan_code)->first();
            $input = $request->all();
            if ($request->type != 'cheque')
                $input['cheque_status'] = null;

            $input['customer_id'] = $facility->customer_id;
            $input['facility_code_id'] = $facility->id;
            $pdc = $this->commonCreate($input, LeasingPDCSecurity::class);
            if ($pdc)
                return response()->json(['message' => 'PDC Security Create Successfully !', 'status' => true], 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $data = LeasingPDCSecurity::with('customer', 'facility')->findOrFail($id);
        return $data;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = LeasingPDCSecurity::with('customer', 'facility')->findOrFail($id);
        return $data;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LeasingPDCSecurityRequest $request, $id)
    {
        try {
            $facility = LeasingLoanCode::where('facility_code', $request->loan_code)->first();
            $input = $request->all();
            if ($request->type != 'cheque')
                $input['cheque_status'] = null;
            $input['customer_id'] = $facility->customer_id;
            $input['facility_code_id'] = $facility->id;
            $pdc = $this->commonUpdate($id, $input, LeasingPDCSecurity::class);
            if ($pdc)
                return response()->json(['message' => 'PDC Security Updated Successfully !', 'status' => true], 200);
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

    function get_customer_detail_name(Request $request)
    {
        try {
            $facilityCodeId = LeasingLoanCode::where('facility_code', $request->code)->exists();
            if ($facilityCodeId) {
                $customerName = LeasingFacilityDetail::with('customer')
                    ->where('facility_code', $request->code)->first();
                if (empty($customerName))
                    return response()->json(['message' => 'The Customer Not Fount For(' . $request->code . ")" . '', 'status' => false], 500);
                else {
                    $bank = Bank::all();
                    return response()->json(['data' => $customerName->customer, 'bank' => $bank]);
                }
            } else
                return response()->json(['message' => 'The facility code is invalid.', 'status' => false], 500);
        } catch (Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 404);
        }
    }
}
