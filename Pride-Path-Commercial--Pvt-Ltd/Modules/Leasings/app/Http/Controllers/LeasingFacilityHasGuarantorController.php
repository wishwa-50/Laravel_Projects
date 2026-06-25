<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Traits\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Traits\CommonCRUDTrait;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\Titles;
use Illuminate\Http\RedirectResponse;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;
use Modules\Admin\app\Models\Occupation;
use Yajra\DataTables\Facades\DataTables;
use Modules\Admin\app\Models\Designation;
use Modules\Customer\app\Models\Customer;
use Modules\Admin\app\Models\Relationship;
use Modules\Leasings\app\Models\LeasingLoanCode;
use Modules\Leasings\app\Models\LeasingFamilyDetail;
use Modules\Leasings\app\Models\LeasingCreditEvaluation;
use Modules\Leasings\app\Models\LeasingFacilityHasGuarantor;
use Modules\Leasings\app\Http\Requests\LeasingFacilityHasGuarantorRequest;

class LeasingFacilityHasGuarantorController extends Controller
{
    use CommonCRUDTrait,ImageUpload;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:leasing-application-guarantor_details-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:leasing-application-guarantor_details-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:leasing-application-guarantor_details-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingFacilityHasGuarantor::with('relationship', 'branch', 'customer', 'province', 'district', 'city', 'occupation')
                        ->latest('id');
                } else {
                    $data = LeasingFacilityHasGuarantor::with('relationship', 'branch', 'customer', 'province', 'district', 'city', 'occupation')
                    ->whereHas('customer', function ($data) {
                        $data->whereIn('branch_id',[auth()->user()->branch_id]);
                    });
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('guarantor', function ($data) {
                        $guarantor = ucwords(str_replace('_', ' ', $data->guarantor));
                        return $guarantor;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-application-guarantor_details-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . $data->id . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('leasing-application-guarantor_details-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . $data->id . '\'><i class="ri ri-edit-fill"></i></button> ';
                        }
//                        $buttons .= ' <button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('business_loan.guarantor_details.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })">Delete</button> ';
                        return $buttons;
                    })
                    ->rawColumns(['action', 'gurantor'])
                    ->make(true);
            }
            $branches = Branch::all();
            $titles = Titles::all();
            $provinces = Province::all();
            $districts = District::all();
            $cities = Cities::all();
            $relationships = Relationship::all();
            $designations = Designation::all();
            return view('leasings::GuarantorDetails.index', compact('branches', 'titles', 'provinces', 'districts', 'cities', 'relationships', 'designations'));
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
    public function store(LeasingFacilityHasGuarantorRequest $request)
    {
        try {
            $facility_code = LeasingLoanCode::where('facility_code', $request->facility_code)->latest('id')->first();
            $customer_code = Customer::where('id',$facility_code->customer_id)->pluck('code')->first();
            $input = $request->all();
            $input['customer_id'] = $facility_code->customer_id;
            if ($request->file('nic_frnt_image')) {
                $input['nic_front_side'] = $this->save_image($request->file('nic_frnt_image'), 'gurantor_nic_images', null);
            }

            if ($request->file('nic_back_image')) {
                $input['nic_back_side'] = $this->save_image($request->file('nic_back_image'), 'gurantor_nic_images', null);
            }

            $guarantorDetails = $this->commonCreate($input, LeasingFacilityHasGuarantor::class);
            $guarantorCount = LeasingFacilityHasGuarantor::where('facility_code', $facility_code->facility_code)->count();

            if ($guarantorDetails) {
                if ($guarantorDetails) {
                    if ($guarantorCount < 2) {
                        return response()->json([
                            'message' => 'Guarantor Created Successfully',
                            'next' => true,
                            'next_path' => route('leasing.leasing_guarantor_details.index'), //credit_evaluation/
                            'next_process_name' => '2nd Guarantor Details',
                            'next_param_name' => 'facility_code',
                            'next_param_value' => $facility_code->facility_code ?? '',
                            'status' => true
                        ], 200);
                    } else {
                        return response()->json([
                            'message' => 'Guarantor Created Successfully',
                            'next' => true,
                            'next_path' => route('leasing.leasing_introducer_details.index'),
                            'next_process_name' => 'Introducer Details',
                            'next_param_name' => 'customer_code',
                            'next_param_value' => $customer_code ?? '',
                            'status' => true
                        ], 200);
                    }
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
            $data = LeasingFacilityHasGuarantor::find($id);
            return response()->json(['data' => $data, 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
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
    public function update(LeasingFacilityHasGuarantorRequest $request, $id)
    {
        try {
            $facility_code = LeasingLoanCode::where('facility_code', $request->facility_code)->latest('id')->first();
            $input = $request->all();
            $input['customer_id'] = $facility_code->customer_id;
            $guarantorDetails = $this->commonUpdate($id, $input, LeasingFacilityHasGuarantor::class);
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
            $guarantorDetails = LeasingFacilityHasGuarantor::find($id);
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

            $facility_code = LeasingLoanCode::where('facility_code', $request->facility_code)->first();
            if ($facility_code) {
                $creditEval = LeasingCreditEvaluation::with('customer')->where('facility_code_id', $facility_code->id)->first();
                if ($creditEval) {
                    $guarantor = LeasingFacilityHasGuarantor::where('facility_code', $facility_code->facility_code)->count();
                    return response()->json(['data' => $creditEval->customer->code, 'guarantor' => $guarantor], 200);
                } else {
                    return response()->json(['message' => 'No customer found for the Credit Evaluation .'], 500);
                }
            } else {
                return response()->json(['message' => 'No customer found for the given facility code.'], 500);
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
}
