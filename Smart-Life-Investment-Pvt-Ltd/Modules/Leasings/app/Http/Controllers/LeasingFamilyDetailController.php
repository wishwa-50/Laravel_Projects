<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CheckCustomerFacility;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Education;
use Modules\Admin\app\Models\Occupation;
use Modules\Admin\app\Models\Relationship;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\Leasings\app\Http\Requests\LeasingFamilyDetailsRequest;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingFamilyDetail;
use Modules\Leasings\app\Models\LeasingLoanCode;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Yajra\DataTables\DataTables;

class LeasingFamilyDetailController extends Controller
{
    use CommonCRUDTrait, CheckCustomerFacility;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:leasing-application-family_details-view', ['only' => ['create', 'store']]);
        $this->middleware('permission:leasing-application-family_details-create', ['only' => ['index', 'show']]);
        $this->middleware('permission:leasing-application-family_details-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingFamilyDetail::with('facility', 'customer', 'relationship')
                        ->orderBy('id', 'ASC')
                        ->latest('id');
                } else {
                    $data = LeasingFamilyDetail::with('facility', 'customer', 'relationship')
                        ->whereHas('customer', function ($data) {
                            $data->where('branch_id', auth()->user()->branch_id);
                        })
                        ->orderBy('id', 'ASC')
                        ->latest('id');
                }
                return DataTables::of($data)
                    ->addColumn('status', function ($data) {
                        return $data->status == "inactive" ? '<span class="badge bg-danger text" style="text-transform: capitalize">Inactive</span>' : '<span class="badge bg-success">Active</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-application-family_details-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('leasing-application-family_details-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-edit-2-fill"></i></button> ';
                        }
                        //                         if (auth()->user()->can('delete-user')) {
                        // if($data->status==1)
                        // $buttons .= '<button class="btn btn-danger btn-sm btn-delete my-1" onclick="handleBlacklist(\''. route('customer.blacklist', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })">Blacklist</button>';
                        // }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            //            $relationships = Relationship::all();
            return view('leasings::CustomerFamilyDetails.index');
        } catch (\Throwable $th) {
            throw $th;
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
    public function store(LeasingFamilyDetailsRequest $request)
    {

        try {
            DB::beginTransaction();
            if (empty(Auth()->user()->branch_id)) {
                return response()->json(['message' => 'Please assign a branch to the user before proceeding.', 'status' => true], 500);
            }
            $branch_id = Customer::where('id', $request->customer_id)->pluck('branch_id')->first();
            $input['customer_id'] = $request->customer_id;
            $input['facility_code'] = $this->facility_code($branch_id);
            $input['branch_id'] = $branch_id;
            $facility_code = $this->commonCreate($input, LeasingLoanCode::class);
            $requestData = $request->all();
            $requestData['facility_code_id'] = $facility_code->id;
            $requestData['created_by'] = auth()->user()->id;
            $requestData['facility_code_id'] = $facility_code->id;


            $latest = LeasingFamilyDetail::where('customer_id', $request->customer_id)->get();
            if ($latest->isNotEmpty()) {
                foreach ($latest as $detail) {
                    $detail->status = "inactive";
                    $detail->update();
                }
            }
            $family = $this->commonCreate($requestData, LeasingFamilyDetail::class);
            if ($family) {
                DB::commit();
                return response()->json([
                    'message' => 'Family Details Created Successfully ',
                    'next' => true,
                    'next_path' => route('leasing.leasing_credit_evaluation.index'), //credit_evaluation/
                    'next_process_name' => 'Credit Evaluation',
                    'next_param_name' => 'customer_code',
                    'next_param_value' => $family->customer->code ?? '',
                    'status' => true
                ], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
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
        try {
            $data = LeasingFamilyDetail::findOrFail($id);
            return response()->json($data);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $data = LeasingFamilyDetail::findOrFail($id);
            return response()->json($data);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LeasingFamilyDetailsRequest $request, $id)
    {
        try {
            $requestData = $request->all();
            $requestData['updated_by'] = auth()->user()->id;
            $familyDetails = $this->commonUpdate($id, $requestData, LeasingFamilyDetail::class);
            if ($familyDetails) {
                return response()->json(['message' => 'Family Details Updated Successfully ', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function get_customers(Request $request)
    {
        try {
            if (auth()->user()->hasRole('super_admin')) {
                $customers = Customer::whereNotIn('id', $this->getActiveCustomerIds())->select('id', 'full_name', 'nic')->get();
            } else {
                $customers = Customer::whereNotIn('id', $this->getActiveCustomerIds())
                    ->where('branch_id', auth()->user()->branch_id)
                    ->select('id', 'full_name', 'nic')->get();
            }
            $relationships = Relationship::all();
            $occupations = Occupation::all();
            $education = Education::all();
            return response()->json([
                'customers' => $customers,
                'relationships' => $relationships,
                'occupations' => $occupations,
                'education' => $education,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function facility_code($branch_id)
    {
        $lastCode = LeasingLoanCode::where('branch_id', $branch_id)->latest('id')->first();
        $branch_code = Branch::find($branch_id)->code;
        if ($lastCode) {
            $string = $lastCode->facility_code;
            $numericPart = substr($string, strrpos($string, '/') + 1);
            $newNumericPart = str_pad(intval($numericPart) + 1, strlen($numericPart), '0', STR_PAD_LEFT);
            $facilityCode = $branch_code . '/HP' . '/' .  $newNumericPart;
        } else {
            $facilityCode = $branch_code . '/HP' . '/000001';
        }
        return $facilityCode;
    }

    public function check_customer_family_details(Request $request)
    {
        try {
            $models = [
                LeasingFacilityDetail::class,
                BusinessLoanFacilityDetails::class,
                GroupLoanFacilityDetail::class,
                PersonalLoanFacilityDetails::class
            ];

            $existingModels = $this->checkCustomerFacility($models, $request->id);
            $messages = [];
            foreach ($existingModels as $model) {
                $modelName = class_basename($model);
                $messages[] = "Customer exists in the $modelName.";
            }

            if (!empty($messages)) {
                $facilityMessage = implode(' ', $messages);
                return response()->json([
                    'message' => 'Customer already has an active Facility loan. (' . $facilityMessage . ')',
                    'status' => true
                ], 422);
            } else {
                return response()->json(['message' => 'success', 'status' => true], 200);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function check_mobile_no(Request $request)
    {
        try {
            $customer = Customer::where('id', $request->customer_id)->first();
            $family_details = LeasingFamilyDetail::where('mobile_no', $request->mobile_no)->first();

            if ($family_details && $family_details->customer_id != $request->customer_id) {
                return response()->json([
                    'message' => 'Mobile No Already Exists.<p>This number belongs to the spouse: ' . ($family_details->spouse_name ?? 'N/A') . '---' . '  with ID No: ' . ($family_details->spouse_nic ?? 'N/A') . '</p>',
                    'status' => false
                ], 422);
            }

            if ($customer->mobile_no == $request->mobile_no) {
                return response()->json([
                    'message' => 'Mobile No Already Exists.<p>It is linked to customer: ' . ($customer->name_with_initial ?? 'N/A') . ' ' . 'with Customer Code: ' . ($customer->code ?? 'N/A') . '</p>',
                    'status' => false
                ], 422);
            }

            return response()->json(['message' => 'Success', 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

}
