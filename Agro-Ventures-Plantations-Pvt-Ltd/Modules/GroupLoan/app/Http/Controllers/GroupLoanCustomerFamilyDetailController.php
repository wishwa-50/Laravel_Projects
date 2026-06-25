<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Branch;
use App\Traits\CheckCustomerFacility;
use Illuminate\Http\RedirectResponse;
use App\Traits\MicroLoanStatusChecker;
use Modules\Admin\app\Models\Education;
use Modules\Admin\app\Models\Occupation;
use Modules\Customer\app\Models\Customer;
use Modules\Admin\app\Models\Relationship;
use Modules\GroupLoan\app\Models\GroupLoanCenter;
use Modules\GroupLoan\app\Models\GroupLoanLoanCode;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanCustomerFamilyDetail;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Modules\GroupLoan\app\Http\Requests\GroupLoanCustomerFamilyDetailRequest;

class GroupLoanCustomerFamilyDetailController extends Controller
{
    use MicroLoanStatusChecker, CheckCustomerFacility;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-application-customer_family_detail-create', ['only' => ['create', 'store', 'facility_code', 'check_customer_family_details']]);
        $this->middleware('permission:micro_loan-application-customer_family_detail-view|micro_loan-application-customer_family_detail-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:micro_loan-application-customer_family_detail-update', ['only' => ['edit', 'update', 'check_customer_family_details']]);
        $this->middleware('permission:micro_loan-report-family_detail-view', ['only' => ['customer_family_details_report']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (Auth::user()->hasRole('super_admin')) {
                    $data = GroupLoanCustomerFamilyDetail::with('facility', 'customer', 'relationship', 'center');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', \auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = GroupLoanCustomerFamilyDetail::with('facility', 'customer', 'relationship', 'center')->whereIn('customer_id', $branch_customer_ids);
                }
                return DataTables::of($data)
                    ->addColumn('status', function ($data) {
                        return $data->status == "inactive" ? '<span class="badge bg-danger">Innactive</span>' : '<span class="badge bg-success">Active</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('micro_loan-application-customer_family_detail-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if ($this->isNotVerifiedFacility($data->facility->facility_code, $data->customer_id)) {
                            if (auth()->user()->can('micro_loan-application-customer_family_detail-update')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-edit-2-fill"></i></button> ';
                            }
                        }
                        // if (auth()->user()->can('delete-user')) {
                        // if($data->status==1)
                        // $buttons .= '<button class="btn btn-danger btn-sm btn-delete my-1" onclick="handleBlacklist(\''. route('customer.blacklist', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })">Blacklist</button>';
                        // }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }

            if (auth()->user()->hasRole('super_admin')) {
                $centers = GroupLoanCenter::select('id', 'center_name')->get();
                $customers = Customer::whereNotNull('joining_fee')->whereNotIn('id', $this->getActiveCustomerIds())->select('id', 'full_name', 'nic')->get();
            } else {
                $centers = GroupLoanCenter::select('id', 'center_name')->where('branch_id', \auth()->user()->branch_id)->get();
                $customers = Customer::whereNotNull('joining_fee')
                    ->whereNotIn('id', $this->getActiveCustomerIds())
                    ->where('branch_id', auth()->user()->branch_id)
                    ->select('id', 'full_name', 'nic')->get();
            }
            $relationships = Relationship::all();
            $occupations = Occupation::all();
            $education = Education::all();
            return view('grouploan::Customer_family_details.index', ['customer' => $customers, 'centers' => $centers, 'relationships' => $relationships, 'occupations' => $occupations, 'educations' => $education]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupLoanCustomerFamilyDetailRequest $request)
    {
        DB::beginTransaction();
        try {
            $branch_id = Customer::where('id', $request->customer_id)->pluck('branch_id')->first();
            $input['customer_id'] = $request->customer_id;
            $input['facility_code'] = $this->facility_code($branch_id, $request->center_id);
            $input['branch_id'] = $branch_id;
            $input['center_id'] = $request->center_id;
            $facility_code = GroupLoanLoanCode::create($input);
            $requestData = $request->all();
            $requestData['created_by'] = auth()->user()->id;
            $requestData['facility_code_id'] = $facility_code->id;
            $requestData['spouce_nic'] = $request->spouse_nic;
            $requestData['spouce_name'] = $request->spouse_name;

            $latest = GroupLoanCustomerFamilyDetail::where('customer_id', $request->customer_id)->get();

            if ($latest->isNotEmpty()) {
                foreach ($latest as $detail) {
                    $detail->status = "inactive";
                    $detail->update();
                }
            }
            $family = GroupLoanCustomerFamilyDetail::create($requestData);
            if ($family) {
                DB::commit();
                return response()->json([
                    'message' => 'Family Details Created Successfully !',
                    'next' => true,
                    'next_path' => route('group_loan.credit_evaluation.index'), //credit_evaluation/
                    'next_process_name' => 'Credit Evaluation',
                    'next_param_name' => 'customer_code',
                    'next_param_value' => $family->customer->code ?? '',
                    'status' => true
                ], 200);
                //                return response()->json(['message' => 'Family Details Created Successfully !','next'=>true,'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function facility_code($branch_id, $center_id)
    {
        $lastCode = GroupLoanLoanCode::where('branch_id', $branch_id)->where('center_id', $center_id)->latest('id')->first();
        $centerCode = GroupLoanCenter::find($center_id)->center_code;
        $branch_code = Branch::find($branch_id)->code ?? '';
        // dd($lastCode);
        if ($lastCode) {
            $string = $lastCode->facility_code;
            $numericPart = substr($string, strrpos($string, '/') + 1);
            $newNumericPart = str_pad(intval($numericPart) + 1, strlen($numericPart), '0', STR_PAD_LEFT);
            $newString = substr($string, 0, strrpos($string, '/') + 1) . $newNumericPart;
            $facilityCode = $branch_code . '/MF/' . $centerCode . '/' . $newNumericPart;

            do {
                $facilityCode = $branch_code . '/MF/' . $centerCode . '/' . $newNumericPart;

                $exists = GroupLoanLoanCode::where('facility_code', $facilityCode)->exists();

                if ($exists) {
                    $newNumericPart = str_pad(intval($newNumericPart) + 1, strlen($newNumericPart), '0', STR_PAD_LEFT);
                }
            } while ($exists);
        } else {
            $facilityCode = $branch_code . '/MF/' . $centerCode . '/000001';
        }
        return $facilityCode;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grouploan::create');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GroupLoanCustomerFamilyDetailRequest $request, $id)
    {
        try {
            $requestData = $request->all();
            $customerDetails = GroupLoanCustomerFamilyDetail::find($id);
            if (!$customerDetails) {
                return response()->json([
                    'message' => 'Family details record not found.',
                    'status' => false
                ], 404); // 404 Not Found is the appropriate status code.
            }
            $requestData['updated_by'] = auth()->user()->id;
            $familiDetails = GroupLoanCustomerFamilyDetail::find($id);
            $familiDetails->update($requestData);
            return response()->json(['message' => 'Family Details Updated Successfully !', 'status' => true], 200);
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
            $data = GroupLoanCustomerFamilyDetail::findOrFail($id);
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
            $data = GroupLoanCustomerFamilyDetail::findOrFail($id);
            return response()->json($data);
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

            if (!$request->action) {
                if (!empty($messages)) {
                    $facilityMessage = implode(' ', $messages);
                    return response()->json([
                        'message' => 'Customer already has an active Facility loan. (' . $facilityMessage . ')',
                        'status' => true
                    ], 422);
                }
            } else {
                return response()->json(['message' => 'success', 'status' => true], 200);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function customer_family_details_report(Request $request)
    {
        try {
            if ($request->ajax()) {
                $startDate = null;
                $endDate = null;

                if ($request->filled('to')) {
                    $dates = explode(' to ', $request->to);
                    if (count($dates) === 2) {
                        $startDate = Carbon::parse($dates[0])->startOfDay()->format('Y-m-d');
                        $endDate = Carbon::parse($dates[1])->endOfDay()->format('Y-m-d');
                    }
                }

                if ($request->branch_id) {
                    $query = GroupLoanFacilityDetail::with('customer.family_details.relationship', 'created_by', 'customer.family_details.occupation')
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('customer.family_details.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('customer.family_details', function ($query) use ($request) {
                                $query->whereHas('center', function ($query) use ($request) {
                                    $query->where('fdo_id', $request->fdo);
                                });
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereHas('customer.family_details', function ($query) use ($startDate, $endDate) {
                                $query->whereBetween('created_at', [$startDate, $endDate]);
                            });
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
                    ->addColumn('date_time', function ($query) {
                        return $query->created_at->format('d-m-Y H:i:s');
                    })
                    ->addColumn('image', function ($query) {
                        $imageUrl = asset('storage/' . $query->customer->image);
                        $html = '<div class="image-zoom-container">';
                        $html .= '<img src="' . $imageUrl . '" alt="Image" class="avatar-sm rounded-circle enlarge-on-hover">';
                        $html .= '</div>';
                        return $html;
                    })
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('customer-customer-customer-view')) {
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($query) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['image', 'action'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('grouploan::Reports.CustomerFamilyDetailsReport.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function check_mobile_no(Request $request)
    {
        try {
            $customer = Customer::where('id', $request->customer_id)->first();
            $family_details = GroupLoanCustomerFamilyDetail::where('mobile_no', $request->mobile_no)->first();

            if ($family_details && $family_details->customer_id != $request->customer_id) {
                return response()->json([
                    'message' => 'Mobile No Already Exists.<p>This number belongs to the spouse: ' . ($family_details->spouce_name ?? 'N/A') . '---' . '  with ID No: ' . ($family_details->spouce_nic ?? 'N/A') . '</p>',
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

    public function get_customers(Request $request)
    {
        try {
            $user = Auth::user();
            $activeCustomerIds = $this->getActiveCustomerIds();

            $sql = "SELECT id, full_name, nic FROM customers";

            // Start WHERE clause if needed
            $where = [];

            if (!empty($activeCustomerIds)) {
                $activeCustomerIdsString = implode(',', $activeCustomerIds);
                $where[] = "id NOT IN ($activeCustomerIdsString)";
            }

            // Add role-based branch restriction if needed
            // if (!$user->hasRole('super_admin')) {
            //     $branchId = $user->branch_id;
            //     $where[] = "branch_id = $branchId";
            // }

            if (!empty($where)) {
                $sql .= ' WHERE ' . implode(' AND ', $where);
            }

            $customers = DB::select($sql);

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
            //throw $th;
            dd($th);
        }
    }
}
