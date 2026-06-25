<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Bank;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanPdcSecurityRequest;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanLoanCode;
use Modules\BusinessLoan\app\Models\BusinessLoanPdcSecurity;
use Modules\Customer\app\Models\Customer;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class BusinessLoanPdcSecurityController extends Controller
{
    use CommonCRUDTrait;
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:business_loan-application-business_loan_pdc_security-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:business_loan-application-business_loan_pdc_security-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:business_loan-application-business_loan_pdc_security-update', ['only' => ['edit', 'update']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = BusinessLoanPdcSecurity::with('customer', 'facility', 'bank')->latest('id');
                } else {

                    $data = BusinessLoanPdcSecurity::with('customer', 'facility', 'bank')->latest('id')
                        ->whereHas('customer', function ($data)  {
                            $data->whereIn('branch_id', [auth()->user()->branch_id]);
                        });
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('business_loan-application-business_loan_pdc_security-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal"';
                            $buttons .= 'class="btn btn-info btn-sm btn-show m-1" data-data="' . $data->id . '"><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('business_loan-application-business_loan_pdc_security-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal"';
                            $buttons .= 'class="btn btn-warning btn-sm btn-edit m-1" data-data="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('businessloan::PDC_Security.index');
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
    public function store(BusinessLoanPdcSecurityRequest $request)
    {
        try {
            $facility_code = BusinessLoanLoanCode::where('facility_code', $request->loan_code)->first();
            $customer=Customer::find($facility_code->customer_id);
            $input = $request->all();
            if ($request->type != 'cheque')
                $input['cheque_status'] = null;
            $input['customer_id'] = $facility_code->customer_id;
            $input['facility_code_id'] = $facility_code->id;
            $pdc = $this->commonCreate($input, BusinessLoanPdcSecurity::class);
            if ($pdc)
                return response()->json(['message' => 'PDC Security Create Successfully !',
                'next' => true,
                'next_path' => route('business_loan.bl_facility.index'),//credit_evaluation/
                'next_process_name' => 'Facility Details',
                'next_param_name' => 'customer_code',
                'next_param_value' =>  $customer->code ?? '',
                'status' => true], 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $data = BusinessLoanPdcSecurity::with('customer', 'facility')->findOrFail($id);
        return $data;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = BusinessLoanPdcSecurity::with('customer', 'facility')->findOrFail($id);
        return $data;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $facility_code = BusinessLoanLoanCode::where('facility_code', $request->loan_code)->first();
            $input = $request->all();
            if ($request->type != 'cheque')
                $input['cheque_status'] = null;
            $input['customer_id'] = $facility_code->customer_id;
            $input['facility_code_id'] =  $facility_code->id;
            $pdc = $this->commonUpdate($id, $input, BusinessLoanPdcSecurity::class);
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
            $facilityCodeId = BusinessLoanLoanCode::where('facility_code', $request->code)->exists();
            if ($facilityCodeId) {
                $customerName = BusinessLoanFacilityDetails::with('customer')
                    ->where('facility_code', $request->code)->first();
                $bank = Bank::all();
                if ($customerName == null) {
                    $customer =   BusinessLoanLoanCode::where('facility_code', $request->code)->with('customer')->first();
                    return response()->json(['data' =>  $customer->customer, 'bank' => $bank]);
                } else {
                    return response()->json(['data' => $customerName->customer, 'bank' => $bank]);
                }
            } else
                return response()->json(['message' => 'The facility code is invalid.', 'status' => false], 500);
        } catch (Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 404);
        }
    }
}
