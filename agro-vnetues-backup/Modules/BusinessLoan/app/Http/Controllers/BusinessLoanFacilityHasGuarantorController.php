<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use Carbon\Carbon;
use App\Traits\NICDecoder;
use Illuminate\Http\Request;
use App\Traits\CommonCRUDTrait;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\Titles;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;
use Modules\Admin\app\Models\Occupation;
use Yajra\DataTables\Facades\DataTables;
use Modules\Admin\app\Models\Designation;
use Modules\Customer\app\Models\Customer;
use Modules\Admin\app\Models\Relationship;
use Modules\BusinessLoan\app\Models\BusinessLoanLoanCode;
use Modules\BusinessLoan\app\Models\BusinessLoanFamilyDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanCreditEvaluation;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityHasGuarantor;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanFacilityHasGuarantorRequest;

class BusinessLoanFacilityHasGuarantorController extends Controller
{
    use CommonCRUDTrait, NICDecoder;
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:business_loan-application-business_loan_guarantor-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:business_loan-application-business_loan_guarantor-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:business_loan-application-business_loan_guarantor-update', ['only' => ['edit', 'update']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = BusinessLoanFacilityHasGuarantor::with('relationship', 'branch', 'customer', 'province', 'district', 'city', 'occupation');
                } else {
                    $data = BusinessLoanFacilityHasGuarantor::with('relationship', 'branch', 'customer', 'province', 'district', 'city', 'occupation')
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
                    ->addColumn('gurantor', function ($data) {
                        $gurantor = ucwords(str_replace('_', ' ', $data->gurantor));
                        return $gurantor;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('business_loan-application-business_loan_guarantor-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('business_loan-application-business_loan_guarantor-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-edit-fill"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'gurantor'])
                    ->make(true);
            }
            return view('businessloan::GuarantorDetails.index');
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
    public function store(BusinessLoanFacilityHasGuarantorRequest $request)
    {
        try {
            $facility_code = BusinessLoanLoanCode::where('facility_code', $request->facility_code)->latest('id')->first();
            $input = $request->all();
            $input['customer_id'] = $facility_code->customer_id;
            $guarantorDetails = $this->commonCreate($input, BusinessLoanFacilityHasGuarantor::class);
            $guarantorCount = BusinessLoanFacilityHasGuarantor::where('facility_code', $facility_code->facility_code)->count();
            if ($guarantorDetails) {
                if ($guarantorCount < 2) {
                    return response()->json([
                        'message' => 'Gurantor Created Successfully',
                        'next' => true,
                        'next_path' => route('business_loan.business_loan_guarantor_details.index'), //credit_evaluation/
                        'next_process_name' => '2nd Guarantor Details',
                        'next_param_name' => 'facility_code',
                        'next_param_value' => $facility_code->facility_code ?? '',
                        'status' => true
                    ], 200);
                } else {
                    return response()->json([
                        'message' => 'Gurantor Created Successfully',
                        'next' => true,
                        'next_path' => route('business_loan.bl_pdc_security.index'), //credit_evaluation/
                        'next_process_name' => 'PDC Security',
                        'next_param_name' => 'facility_code',
                        'next_param_value' =>  $facility_code->facility_code ?? '',
                        'status' => true
                    ], 200);
                }
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 422);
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
        try {
            $data = BusinessLoanFacilityHasGuarantor::find($id);
            return response()->json(['data' =>  $data, 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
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
    public function update(BusinessLoanFacilityHasGuarantorRequest $request, $id)
    {
        try {
            $guarantorDetails = BusinessLoanFacilityHasGuarantor::find($id);
            $guarantorDetails->update($request->all());

            if ($guarantorDetails) {
                return response()->json(['message' => 'Gurantor Updated Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 422);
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
        try {
            $guarantorDetails = BusinessLoanFacilityHasGuarantor::find($id);
            $guarantorDetails->delete();
            if ($guarantorDetails) {
                return response()->json(['message' => 'successfully deleted', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 422);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_customer_code(Request $request)
    {
        try {
            $facility_code = BusinessLoanLoanCode::where('facility_code', $request->facility_code)->first();
            if ($facility_code) {
                if (auth()->user()->hasRole('super_admin')) {
                    $creditEval = BusinessLoanCreditEvaluation::with('customer')->where('facility_code_id', $facility_code->id)->first();
                } else {
                    $creditEval = BusinessLoanCreditEvaluation::with('customer')->where('facility_code_id', $facility_code->id)
                        ->whereHas('customer', function ($data) {
                            $data->whereIn('branch_id', [auth()->user()->branch_id]);
                        })->first();
                }
                if ($creditEval) {
                    $gurantor = BusinessLoanFacilityHasGuarantor::where('facility_code', $facility_code->facility_code)->count();
                    return response()->json(['data' => $creditEval->customer->code, 'gurantor' => $gurantor, 'branch' => $creditEval->customer->branch_id], 200);
                } else {
                    return response()->json(['error' => 'No customer found for the Credit Evaluation .'], 404);
                }
            } else {
                return response()->json(['error' => 'No customer found for the given facility code.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 404);
        }
    }

    public function get_master_data(Request $request)
    {
        try {
            $user = Auth::user();
            $relationships = Relationship::all();
            $occupations = Occupation::all();
            if ($user->hasRole('super_admin')) {
                $branches = Branch::all();
            } else {
                $branches = Branch::where('id', $user->branch_id)->get();
            }
            $titles = Titles::all();
            $provinces = Province::all();
            $districts = District::all();
            $cities = Cities::all();

            return response()->json([
                'relationships' => $relationships,
                'occupations' => $occupations,
                'titles' => $titles,
                'provinces' => $provinces,
                'districts' => $districts,
                'cities' => $cities,
                'branches' => $branches,
            ], 200);
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function get_district_by_province($province_id)
    {
        try {
            $districts = District::where('province_id', $province_id)->get();
            return response()->json([
                'districts' => $districts,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
    public function get_cities_by_district($district_id)
    {
        try {
            $cities = Cities::where('district_id', $district_id)->get();
            return response()->json([
                'cities' => $cities,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
    public function nic(Request $request)
    {
        try {
            if (!empty($request->nic)) {
                $dob = $this->NIC_Decoder($request->nic);
                if ($dob->getStatusCode() === 500) {
                    $message = $dob->getData()->message;
                    return response()->json(['message' => $message], 500);
                } else {
                    $dob = $dob->getData(true)['data'];

                    $age = Carbon::parse($dob)->age;

                    if ($age > 60) {
                        return response()->json(['message' => "The guarantor is $age years old and cannot sign as a guarantor because the age limit is 57 years or younger.", 'status' => false], 500);
                    } else {
                        return response()->json(['data' => $dob], 200);
                    }
                }
            } else
                return response()->json(['data' => ''], 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }
}
