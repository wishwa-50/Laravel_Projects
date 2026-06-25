<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use App\Traits\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\InsuranceCompany;
use Modules\Admin\app\Models\VehicleMake;
use Modules\Admin\app\Models\VehicleModel;
use Modules\Admin\app\Models\VehicleType;
use Modules\Admin\app\Models\VehicleValuationCompanies;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\app\Http\Requests\LeasingCreditEvaluationRequest;
use Modules\Leasings\app\Http\Requests\LeasingVehicleDetailsRequest;
use Modules\Leasings\app\Models\LeasingCreditEvaluation;
use Modules\Leasings\app\Models\LeasingCustomerCreditCardDetail;
use Modules\Leasings\app\Models\LeasingCustomerLoanDetail;
use Modules\Leasings\app\Models\LeasingCustomerOtherExpense;
use Modules\Leasings\app\Models\LeasingCustomerOtherIncome;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingFamilyDetail;
use Modules\Leasings\app\Models\LeasingLoanCode;
use Modules\Leasings\app\Models\LeasingSupplierDetail;
use Modules\Leasings\app\Models\LeasingVehicleDetail;
use Yajra\DataTables\DataTables;

class LeasingVehicleDetailController extends Controller
{
    use CommonCRUDTrait, ImageUpload;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:leasing-application-vehicle_details-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:leasing-application-vehicle_details-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:leasing-application-vehicle_details-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingVehicleDetail::with('valuation_company', 'insurance_company', 'created_by_user', 'supplier', 'customer', 'facility');
                } else {
                    $data = LeasingVehicleDetail::with('valuation_company', 'insurance_company', 'created_by_user', 'supplier', 'customer', 'facility')
                        ->whereHas('customer', function ($data) {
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
                        if (auth()->user()->can('leasing-application-facility_details-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show mt-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('leasing-application-facility_details-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit mt-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-fill"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $valuators = VehicleValuationCompanies::select('company_name', 'id')->get();
            $models = VehicleModel::all();
            $makes = VehicleMake::select('vehicle_make', 'id')->get();
            $types = VehicleType::select('vehicle_type', 'id')->get();
            $suppliers = LeasingSupplierDetail::select('name', 'id', 'registration_no')->get();
            $insurances = InsuranceCompany::select('company_name', 'id')->get();
            return view('leasings::VehicleDetails.index',
                compact(
                    'valuators', 'insurances', 'models', 'makes', 'types', 'suppliers')
            );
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
    public function store(LeasingVehicleDetailsRequest $request)
    {

        DB::beginTransaction();
        try {
            $directory = "uploads/leasing/vehicle_details/" . $request->id;

            $input = $request->all();
            if ($request->file('photo1')) {
                $input['photo1'] = $this->save_image($request->file('photo1'), $directory, null);
            }
            if ($request->file('photo2')) {
                $input['photo2'] = $this->save_image($request->file('photo2'), $directory, null);
            }
            if ($request->file('photo3')) {
                $input['photo3'] = $this->save_image($request->file('photo3'), $directory, null);
            }
            if ($request->file('photo4')) {
                $input['photo4'] = $this->save_image($request->file('photo4'), $directory, null);
            }
            if ($request->file('photo5')) {
                $input['photo5'] = $this->save_image($request->file('photo5'), $directory, null);
            }
            if ($request->file('photo6')) {
                $input['photo6'] = $this->save_image($request->file('photo6'), $directory, null);
            }
            if ($request->file('photo9')) {
                $input['photo9'] = $this->save_image($request->file('photo9'), $directory, null);
            }
            if ($request->file('photo10')) {
                $input['photo10'] = $this->save_image($request->file('photo10'), $directory, null);
            }
            if ($request->file('valuation_report')) {
                $input['valuation_report'] = $this->save_image($request->file('valuation_report'), $directory, null);
            }
            if ($request->file('cr_copy')) {
                $input['cr_copy'] = $this->save_image($request->file('cr_copy'), $directory, null);
            }
            if ($request->file('deletion_copy')){
                $input['deletion_copy'] = $this->save_image($request->file('deletion_copy'), $directory, null);
            }
            if ($request->file('revenue_license')){
                $input['revenue_license'] = $this->save_image($request->file('revenue_license'), $directory, null);
            }
            if ($request->file('supp_inv')){
                $input['supp_inv'] = $this->save_image($request->file('supp_inv'), $directory, null);
            }

            $loan_code = LeasingLoanCode::where('facility_code', $request->facility_code)->first();
            if (!isset($loan_code)) {
                return response()->json(['message' => 'Facility can\'t find', 'status' => false], 500);
            }
            $input['customer_id'] = $loan_code->customer_id;
            $input['facility_code_id'] = $loan_code->id;
            $input['created_by'] = auth()->user()->id;

            $customer = Customer::where('id', $loan_code->customer_id)->first();

            LeasingVehicleDetail::create($input);
            DB::commit();
//            return response()->json(['message' => 'Vehicle Detail Created Successfully',
//                'next' => true,
//                'next_path' => route('leasing.leasing_facility_details.index'),
//                'next_process_name' => 'Vehicle Details',
//                'next_param_name' => 'customer_code',
//                'next_param_value' => $customer->code ?? '',
//                'status' => true], 200);
            return response()->json(['message' => 'Vehicle Details Created Successfully',
                'next' => true,
                'next_path' => route('leasing.leasing_facility_details.index'),
                'next_process_name' => 'Facility Details',
                'next_param_name' => 'customer_code',
                'next_param_value' => $customer->code ?? '',
                'status' => true], 200);
        } catch (\Throwable $t) {
            DB::rollBack();
            return response()->json(['message' => $t->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('leasings::VehicleDetails::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return LeasingVehicleDetail::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LeasingVehicleDetailsRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $vehicle = LeasingVehicleDetail::findOrFail($id);

            $directory = "uploads/leasing/vehicle_details" . $request->id;

            if (!file_exists(storage_path('app/public/' . $directory))) {
                mkdir(storage_path('app/public/' . $directory), 0755, true);
            }
            $input = $request->all();
            if ($request->file('photo1')) {
                $input['photo1'] = $this->save_image($request->file('photo1'), $directory, $vehicle->photo1);
            }
            if ($request->file('photo2')) {
                $input['photo2'] = $this->save_image($request->file('photo2'), $directory, $vehicle->photo2);
            }
            if ($request->file('photo3')) {
                $input['photo3'] = $this->save_image($request->file('photo3'), $directory, $vehicle->photo3);
            }
            if ($request->file('photo4')) {
                $input['photo4'] = $this->save_image($request->file('photo4'), $directory, $vehicle->photo4);
            }
            if ($request->file('photo5')) {
                $input['photo5'] = $this->save_image($request->file('photo5'), $directory, $vehicle->photo5);
            }
            if ($request->file('photo6')) {
                $input['photo6'] = $this->save_image($request->file('photo6'), $directory, $vehicle->photo6);
            }
            if ($request->file('valuation_report')) {
                $input['valuation_report'] = $this->save_image($request->file('valuation_report'), $directory, $vehicle->valuation_report);
            }
            if ($request->file('cr_copy')) {
                $input['cr_copy'] = $this->save_image($request->file('cr_copy'), $directory, $vehicle->cr_copy);
            }
            if ($request->file('photo9')){
                $input['photo9'] = $this->save_image($request->file('photo9'), $directory, $vehicle->photo9);
            }
            if ($request->file('photo10')) {
                $input['photo10'] = $this->save_image($request->file('photo10'), $directory, $vehicle->photo10);
            }
            if ($request->file('deletion_copy')){
                $input['deletion_copy'] = $this->save_image($request->file('deletion_copy'), $directory, $vehicle->deletion_copy);
            }
            if ($request->file('revenue_license')){
                $input['revenue_license'] = $this->save_image($request->file('revenue_license'), $directory, $vehicle->revenue_license);
            }
            if ($request->file('supp_inv')){
                $input['supp_inv'] = $this->save_image($request->file('supp_inv'), $directory, $vehicle->supp_inv);
            }
            $loan_code = LeasingLoanCode::where('facility_code', $request->facility_code)->first();
            if (!isset($loan_code)) {
                return response()->json(['message' => 'Facility can\'t find', 'status' => false], 500);
            }
            $input['customer_id'] = $loan_code->customer_id;
            $input['leasing_loan_code_id'] = $loan_code->id;

            $input['updated_by'] = auth()->user()->id;
            $vehicle->update($input);
            DB::commit();
            return response()->json(['message' => 'Vehicle Detail Updated Successfully', 'status' => true], 200);
        } catch (\Throwable $t) {
            DB::rollBack();

            $t->getMessage();
            return response()->json(['message' => $t->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $vehicle_detail = LeasingVehicleDetail::findOrFail($id);
            $vehicle_detail->delete();
            return response()->json(['message' => 'Vehicle Detail Deleted Successfully', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_customer_code(Request $request)
    {
        try {

            $loan_code = LeasingLoanCode::with('customer')->where('facility_code', $request->code)->first();
            if (!$loan_code) {
                return response()->json(['message' => 'Facility can\'t find', 'status' => false], 500);
            }
            $vehicl_detail_exists = LeasingVehicleDetail::where('leasing_loan_code_id', $loan_code->id)->first();
            if ($vehicl_detail_exists) {
                return response()->json(['message' => 'Already available vehicle details for this facility', 'status' => false], 500);
            }
            if ($loan_code) {
                return response()->json(['code' => $loan_code->customer->code]);
            }
            return response()->json(['message' => 'Can\'t find customer with this code', 'status' => false], 500);

        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_models(Request $request)
    {
        try {
            $models = VehicleModel::where('vehicle_make_id', $request->id)->get();
            return response()->json(['data' => $models]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

     public function get_makes(Request $request)
    {
        try {
            $makes = VehicleMake::where('vehicle_type_id', $request->id)->get();
            return response()->json(['data' => $makes]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
