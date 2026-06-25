<?php

namespace Modules\Customer\app\Http\Controllers;

use Carbon\Carbon;
use App\Traits\NICDecoder;
use App\Traits\ImageUpload;
use Illuminate\Http\Request;
use App\Exports\CustomerExport;
use PhpParser\Node\Stmt\TryCatch;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\Titles;
use Modules\Admin\app\Models\AdminGS;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\CustomerResource;
use App\Traits\NicConvertorTwoSideTrait;
use Modules\Admin\app\Models\Occupation;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Modules\Customer\app\Models\Customer;
use Modules\Customer\app\Traits\ConvertName;
use Modules\GroupLoan\app\Models\GroupLoanCenter;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\Customer\app\Http\Requests\StoreCustomerRequest;
use Modules\Customer\app\Models\CustomerInquiry;
use Modules\GroupLoan\app\Models\GroupLoanCustomerFamilyDetail;

class CustomerController extends Controller
{
    use ConvertName, ImageUpload, NICDecoder, NicConvertorTwoSideTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:customer-customer-customer-create', ['only' => ['create', 'store', 'customerCode']]);
        $this->middleware('permission:customer-customer-customer-view|customer-customer-customer-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:customer-customer-customer-update', ['only' => ['edit', 'update', 'customerCode']]);

        $this->middleware('permission:micro_loan-report-customer_detail-view', ['only' => ['customer_details_report']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // dd(AdminGS::where('id',355)->get());
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = Customer::with('branch');
                } else {
                    $data = Customer::with('branch')
                        ->where('branch_id', auth()->user()->branch_id);
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('branch', function ($data) {
                        return $data->branch->name;
                    })
                    ->addColumn('image', function ($data) {
                        $imageUrl = asset('storage/' . $data['image']);
                        $html = '<div class="image-zoom-container">';
                        $html .= '<img src="' . $imageUrl . '" alt="Image" class="avatar-sm rounded-circle enlarge-on-hover">';
                        $html .= '</div>';
                        return $html;
                    })
                    ->addColumn('joining_fee', function ($data) {
                        // dd($data->joining_fee);
                        return  '<span class="badge bg-danger">Paid</span>';
                    })

                    // backend logics to change ststus column's customer ststus

                    ->addColumn('status', function ($data) {
                        switch ($data->status) {
                            case 'active':
                                return '<span class="badge badge-border text-capitalize bg-success">Active</span>';
                            case 'pending':
                                return '<span class="badge badge-border text-capitalize bg-warning">Pending</span>';
                            case 'blacklist':
                                return '<span class="badge badge-border text-capitalize bg-danger">Blacklisted</span>';
                            case 'inactive':
                                return '<span class="badge badge-border text-capitalize bg-info">Inactive</span>';
                            default:
                                return '<span class="badge badge-border text-capitalize bg-secondary">Unknown</span>';
                        }
                    })
                    ->addColumn('marital', function ($data) {
                        return "<span class='badge badge-border text-capitalize bg-soft-info text-dark'>" . $data->marital_status . "</span>";
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('customer-customer-customer-view')) {
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('customer-customer-customer-update')) {
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-edit my-1" data-data=\'' . json_encode($data) . '\'><ri  class="ri-edit-2-fill"></ri></button> ';
                        }

                        if (auth()->user()->can('customer-customer-customer-change_status')) {
                            $buttons .=
                                '<div class="btn-group my-1">
                                <button type="button" class="btn btn-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    Change Status
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item change-status" data-id="' . $data->id . '" data-status="pending">Pending</a></li>
                                    <li><a class="dropdown-item change-status" data-id="' . $data->id . '" data-status="blacklist">Blacklist</a></li>
                                    <li><a class="dropdown-item change-status" data-id="' . $data->id . '" data-status="active">Activate</a></li>
                                    <li><a class="dropdown-item change-status" data-id="' . $data->id . '" data-status="inactive">Inactivate</a></li>
                                </ul>
                            </div>';
                        }

                        if (auth()->user()->can('delete-user')) {
                            if ($data->status == 1)
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete my-1" onclick="handleBlacklist(\'' . route('customer.blacklist', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })">Blacklist</button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status', 'marital', 'image', 'joining_fee'])
                    ->make(true);
            }
            $dsd = Cities::all();
            // dd($dsd);
            return view('customer::customer.index', ['dsd' => $dsd]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $branch = Branch::all();
        return view('customer::customer.create', ['branch' => $branch]);
    }

    public function get_admin()
    {
        $provinces = Province::get(['id', 'province']);
        $districts = District::get(['id', 'district_name']);
        $cities = Cities::get(['id', 'city_name']);
        $branch = Branch::get(['id', 'name', 'code']);

        $title = Titles::get(['id', 'title']);
        $gnd = AdminGS::get(['id', 'gnd_name']);
        $occupation = Occupation::get(['id', 'occupation']);

        $data = [
            'branch' => $branch,
            'provinces' => $provinces,
            'districts' => $districts,
            'cities' => $cities,
            'occupation' => $occupation,
            'title' => $title,
            'gnd' => $gnd,
        ];

        return $data;
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerRequest $request)
    {
        try {
            DB::beginTransaction();
            $request->merge([
                'g_s_division_name_id' => $request->g_s_division_name_id,
                'title_id' => $request->title,
                'joining_fee' => 0,
                'status' => 'active',
            ]);

            $input = $request->all();
            $input['code'] = $this->customerCode($request->branch_id);
            $input['name_with_initial'] = $this->convertToInitials($request->full_name);
            $input['created_by'] = auth()->user()->id;
            if ($request->file('image')) {
                $input['image'] = $this->save_image($request->file('image'), 'customer_image', null);
            }

            if ($request->file('nic_frnt_image')) {
                $input['nic_front_side'] = $this->save_image($request->file('nic_frnt_image'), 'customer_nic_images', null);
            }

            if ($request->file('nic_back_image')) {
                $input['nic_back_side'] = $this->save_image($request->file('nic_back_image'), 'customer_nic_images', null);
            }

            $customer = Customer::create($input);
            if ($customer) {
                if ($request->customer_inquiry_id) {
                    $customerInquiry = CustomerInquiry::find($request->customer_inquiry_id);
                    $customerInquiry->update(['taken_customer' => true]);
                }
                DB::commit();
                $data = $customer;
                return response()->json(['message' => 'Customer Created Successfully !', 'customer' => $data, 'status' => true], 200);
            } else {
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
        return view('customer::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('customer::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCustomerRequest $request, $id)
    {
        try {
            $request->merge([
                'g_s_division_name_id' => $request->g_s_division_name_id,
                'title_id' => $request->title
            ]);
            $customer = Customer::find($id);
            $input = $request->all();
            $input['name_with_initial'] = $this->convertToInitials($request->full_name);
            $input['updated_by'] = auth()->user()->id;
            if ($request->file('image')) {
                $input['image'] = $this->save_image($request->file('image'), 'customer_image', $customer->image);
            }
            if ($request->file('nic_frnt_image')) {
                $input['nic_front_side'] = $this->save_image($request->file('nic_frnt_image'), 'customer_nic_images', null);
            }

            if ($request->file('nic_back_image')) {
                $input['nic_back_side'] = $this->save_image($request->file('nic_back_image'), 'customer_nic_images', null);
            }

            $customer->update($input);
            if ($customer) {
                return response()->json(['message' => 'Customer Updated Successfully !', 'status' => true], 200);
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

    public function customerCode($branch_id)
    {
        // $branch = Branch::find($branch_id);
        // if (!$branch) {
        //     throw new \Exception('Branch not found');
        // }

        // $branch_code = $branch->code;

        // Get the last customer for the given branch
        // $lastCustomer = Customer::where('branch_id', $branch_id)
        //     ->where('code', 'LIKE', 'C/MF/' . $branch_code . '/%')
        //     ->latest('id')
        //     ->first();

        $lastCustomer = Customer::where('code', 'LIKE', 'C' . '/%')
            ->latest('id')
            ->first();

        if ($lastCustomer) {
            $string = $lastCustomer->code;
            $numericPart = substr($string, strrpos($string, '/') + 1);
            $newNumericPart = str_pad(intval($numericPart) + 1, strlen($numericPart), '0', STR_PAD_LEFT);
        } else {
            $newNumericPart = '000001';
        }

        // $customerCode = 'C/MF/' . $branch_code . '/' . $newNumericPart;
        $customerCode = 'C/' . $newNumericPart;
        return $customerCode;
    }


    public function get_name_withi_initial(Request $request)
    {
        try {
            return response()->json(['data' => $this->convertToInitials($request->full_name)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function family_details()
    {
        try {
            $branch = Branch::all();
            $banks = Bank::all();
            return view('customer::customer.create_family_details', compact('branch', 'banks'));
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function getCustomer(Request $request)
    {
        return Customer::where('code', $request->code)->first();
    }

    public function get_districts(Request $request)
    {
        try {

            $districtsQuery = DB::table('districts')
                ->where('province_id', $request->province_id);

            $districts = $districtsQuery->get();

            return response()->json(['data' => $districts]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    public function get_cities(Request $request)
    {
        try {

            $citiesQuery = DB::table('cities')->where('district_id', $request->district_id);

            $cities = $citiesQuery->get();

            return response()->json(['data' => $cities]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    public function customer_details_report(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');

            if ($request->ajax()) {
                if ($request->branch_id) {
                    $startDate = null;
                    $endDate = null;

                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay()->format('Y-m-d');
                            $endDate = Carbon::parse($dates[1])->endOfDay()->format('Y-m-d');
                        }
                    }
                    $query = GroupLoanFacilityDetail::with('customer.branch.centers', 'customer.title', 'customer.province.district', 'customer.gsd', 'customer.city', 'customer.family_details.center')
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('nic'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('nic', $request->nic);
                            });
                        })
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('customer.family_details.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereHas('customer', function ($query) use ($startDate, $endDate) {
                                $query->whereBetween('created_at', [$startDate, $endDate]);
                            });
                        })
                        ->select('customer_id', DB::raw('MAX(facility_code) as facility_code'), DB::raw('MAX(created_at) as created_at')) // Use aggregate functions
                        ->groupBy('customer_id');
                } else {
                    $query = [];
                }
                return \Yajra\DataTables\DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('date_time', function ($query) {
                        return $query->created_at->format('d-m-Y H:i:s');
                    })
                    ->editColumn('center_name', function ($query) {
                        return $query->customer->family_details()->latest('id')->first()->center->center_name ?? '';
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

                    ->rawColumns(['image', 'action', 'center_name'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('grouploan::Reports.CustomerDetails.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_province(Request $request)
    {
        $branch = Branch::select('province_id', 'district_id', 'city_id')
            ->with([
                'province:id,province',
                'district:id,district_name',
                'city:id,city_name',
                'city.gsd:id,city_id,gnd_name',
            ])
            ->where('id', $request->branch_id)
            ->first();
        if ($branch) {
            return response()->json([
                'province' => $branch->province,
                'district' => $branch->district,
                'cities' => $branch->city,
                'gnds' => $branch->city->gsd,
            ]);
        } else {
            return response()->json(['error' => 'Branch not found'], 404);
        }
    }



    public function nic(Request $request)
    {
        try {
            $nic = $this->nicConvertorTwoSide($request->nic);

            $validator = Validator::make($request->all(), [
                'nic' => ['required', 'regex:/^([0-9]{9}[VX]|[0-9]{12})$/']
            ]);

            // Check if validation fails
            if ($validator->fails()) {
                return response()->json(['message' => 'The NIC format is invalid. It must be either 9 digits followed by "V" or "X" (e.g., 123456789V) or a 12-digit number (e.g., 200012345678).'], 500);
            }

            if ($nic) {
                $customer = Customer::whereIn('nic', [$nic['nic'], $request->nic])->first();
                $existInFamilyDetails = GroupLoanCustomerFamilyDetail::whereIn('spouce_nic', [$nic['nic'], $request->nic])->first();

                // Normalize input name (remove all whitespace)
                $normalizedRequestName = $request->name ? preg_replace('/\s+/', '', $request->name) : null;

                // Check against spouse name
                if ($normalizedRequestName && $existInFamilyDetails) {
                    $normalizedSpouseName = preg_replace('/\s+/', '', $existInFamilyDetails->spouce_name);
                    if ($normalizedRequestName !== $normalizedSpouseName) {
                        return response()->json([
                            'message' => 'This NIC already exists (' . $nic['nic'] . '). [Spouse Name: ' . $existInFamilyDetails->spouce_name . ']'
                        ], 500);
                    }
                }

                // Check against customer name
                if ($customer && $normalizedRequestName) {
                    $normalizedNameWithInitial = preg_replace('/\s+/', '', $customer->name_with_initial);
                    $normalizedFullName = preg_replace('/\s+/', '', $customer->full_name);

                    if (
                        $normalizedRequestName !== $normalizedNameWithInitial &&
                        $normalizedRequestName !== $normalizedFullName
                    ) {
                        return response()->json([
                            'message' => 'This NIC already exists as ' . $nic['message'] . ' (' . $nic['nic'] . '). [Customer Name: ' . $customer->name_with_initial . ']'
                        ], 500);
                    }
                }
            }

            if (!empty($request->nic)) {
                $dob = $this->NIC_Decoder($request->nic);
                if ($dob->getStatusCode() === 500) {
                    $message = $dob->getData()->message;
                    return response()->json(['message' => $message], 500);
                } else {
                    $dob = $dob->getData(true)['data'];
                    return response()->json(['data' => $dob], 200);
                }
            } else
                return response()->json(['data' => ''], 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function get_gnds(Request $request)
    {
        try {
            $gnd = AdminGS::where('city_id', $request->city_id)->get();
            return response()->json(['data' => $gnd]);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 404);
        }
    }

    public function get_branch_wise_centers($id)
    {
        try {
            $centers = GroupLoanCenter::where('branch_id', $id)->get();
            $data = ['centers' => $centers, 'user' => auth()->user()->hasRole('super_admin')];
            return $data;
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 404);
        }
    }

    public function exportCSV(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');
            $export = new CustomerExport($request->all(), GroupLoanFacilityDetail::class, CustomerResource::class);

            $fileName = 'customer' . uniqid() . '.csv';
            $filePath = 'exports/' . $fileName;

            Excel::store($export, $filePath, 'public');

            $url = asset('storage/' . $filePath);

            return response()->json(['url' => $url]);
        } catch (\Throwable $th) {
            // dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_customer_for_view()
    {
        try {
            $customer = Customer::all();
            return response()->json(['data' => $customer], 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    //function for change customer ststus on-click

    public function changeStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:blacklist,active,inactive,pending',
            ]);

            $customer = Customer::findOrFail($id);
            $customer->status = $request->status;
            $customer->update();

            return response()->json(['success' => true, 'message' => 'Status updated successfully']);
        } catch (\Throwable $th) {
            dd($th);
        }
    }
}
