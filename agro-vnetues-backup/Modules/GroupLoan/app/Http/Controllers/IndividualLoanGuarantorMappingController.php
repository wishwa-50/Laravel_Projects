<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Models\GroupMapping;
use Modules\GroupLoan\app\Models\GroupLoanCenter;
use Modules\GroupLoan\app\Models\GroupLoanLoanCode;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Http\Requests\GroupMappingRequest;
use Modules\GroupLoan\app\Models\GroupLoanCustomerFamilyDetail;

class IndividualLoanGuarantorMappingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->facility_code || $request->branch_id || $request->center_id || $request->customer_code) {
                    $query = GroupMapping::with(
                        'group',
                        'group.center',
                        'customer.last_family_detail_micro.center',
                        'guarantor1',
                        'guarantor2',
                        'guarantor3',
                        'guarantor4',
                        'facility'
                    )
                        ->whereHas('facility', function ($query) use ($request) {
                            $query->where('facility_type', 'individual');
                        });

                    // Filter by branch_id
                    if ($request->filled('branch_id') && $request->branch_id != 'all') {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('branch_id', $request->branch_id);
                        });
                    }

                    // Filter by facility_code
                    if ($request->filled('facility_code')) {
                        $query->where('facility_code', $request->facility_code);
                    }

                    // Filter by customer_code
                    if ($request->filled('customer_code')) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('code', $request->customer_code);
                        });
                    }

                    // Filter by center_id
                    if ($request->filled('center_id') && $request->center_id != 'all') {
                        $query->whereHas('group', function ($query) use ($request) {
                            $query->where('center_id', $request->center_id);
                        });
                    }
                } else {
                    $query = [];
                }

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->make(true);
            }
            if (Auth::user()->hasRole('super_admin')) {
                $branches = Branch::all();
            } else {
                $branches = Branch::where('id', \auth()->user()->branch_id ?? '')->get();
            }
            return view('grouploan::IndividualLoan.index', ['branches' => $branches]);
        } catch (\Throwable $th) {
            dd($th);
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grouploan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupMappingRequest $request)
    {
        try {
            //code...
            $guarantor = [];
            $request->merge([
                'created_by' => Auth::user()->id,
            ]);

            if (!is_null($request->guarantor) && is_array($request->guarantor)) {
                foreach ($request->guarantor as $key => $value) {
                    if (!is_null($value)) {
                        $guarantor["guarantor_" . ($key + 1)] = $value;
                    }
                }
            }
            $groupMapping = new GroupMapping();
            $groupMapping->customer_id = $request->customer_id;
            $groupMapping->guarantor_1_id = $guarantor["guarantor_1"];
            $groupMapping->guarantor_2_id = $guarantor["guarantor_2"];
            $groupMapping->guarantor_3_id = $guarantor["guarantor_3"] ?? null;
            $groupMapping->guarantor_4_id = $guarantor["guarantor_4"] ?? null;

            $groupMapping->facility_code = $request->facility_code;
            $groupMapping->joining_date = Carbon::now();
            $groupMapping->created_by = $request->created_by;
            $groupMapping->save();
            return response()->json([
                'message' => 'Group Mapping Created Successfully',
                'status' => true
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    public function get_customer(Request $request)
    {
        try {
            $facilityCode = $request->code;

            // Check if facility has family details
            $familyDetail = GroupLoanCustomerFamilyDetail::whereHas('facility', function ($query) use ($facilityCode) {
                $query->where('facility_code', $facilityCode);
            })->first();

            if (!$familyDetail) {
                return response()->json([
                    'message' => 'No customer family details found for the given facility code.',
                    'status' => false
                ], 422);
            }

            // Check if loan is inactive
            if ($familyDetail->status == "inactive") {
                return response()->json(['message' => 'This Loan Is Inactivated One', 'status' => false], 422);
            }

            // Get customer ID
            $customerId = GroupLoanLoanCode::where('facility_code', $facilityCode)->value('customer_id');
            if (!$customerId) {
                return response()->json(['message' => 'Customer not found.', 'status' => false], 422);
            }

            // Fetch customer details
            $customer = Customer::find($customerId, ['id', 'code', 'nic', 'name_with_initial', 'branch_id']);
            if (!$customer) {
                return response()->json(['message' => 'Customer not found.', 'status' => false], 422);
            }

            // Restrict branch access for non-super admins
            if (!Auth::user()->hasRole('super_admin') && $customer->branch_id !== auth()->user()->branch_id) {
                return response()->json(['message' => 'You Can\'t Do Guarantor Mapping For This Customer', 'status' => false], 422);
            }

            // Check for pending loan
            $pendingLoan = GroupLoanFacilityDetail::where('facility_code', $facilityCode)
                ->where('facility_status', 'pending')
                ->first();

            if (!$pendingLoan) {
                return response()->json(['message' => 'Customer does not have Facility Details', 'status' => false], 422);
            }

            // Validate loan type
            if ($pendingLoan->facility_type == 'micro') {
                return response()->json([
                    'message' => 'Only Individual Loans are allowed.',
                    'status' => false
                ], 422);
            }

            // Check if guarantors already exist
            if (GroupMapping::where('facility_code', $facilityCode)->exists()) {
                return response()->json(['message' => 'This Facility Already has Guarantors', 'status' => false], 422);
            }

            // Fetch center details
            $centerDetail = GroupLoanCustomerFamilyDetail::where([
                ['status', 'active'],
                ['customer_id', $customerId]
            ])->latest()->first();

            $center = $centerDetail ? GroupLoanCenter::find($centerDetail->center_id, ['id', 'center_name', 'center_code']) : null;

            // Fetch available guarantors
            $existingGuarantors = GroupLoanCustomerFamilyDetail::where('status', 'active')->pluck('customer_id')->toArray();

            //check and pluck id if any of customer ids in group mapping
            $exist_mapped_customers = GroupMapping::select('customer_id', 'guarantor_2_id', 'guarantor_3_id', 'guarantor_4_id')
                ->get();

            $mappedCustomersArray = $exist_mapped_customers->flatMap(function ($item) {
                return array_filter([$item->customer_id, $item->guarantor_2_id, $item->guarantor_3_id, $item->guarantor_4_id]);
            })->unique()->toArray();

            // $guarantors = Customer::whereNotIn('id', array_merge($mappedCustomersArray, $existingGuarantors))
            //     ->where('branch_id', $customer->branch_id)
            //     ->get();

            $guarantors = Customer::whereNotIn('id', [$customerId])
                ->where('branch_id', $customer->branch_id)
                ->get();

            return response()->json(['data' => compact('customer', 'center', 'guarantors')], 200);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 422);
        }
    }

    public function get_guarantors_2(Request $request)
    {
        try {
            //code...
            $customer = Customer::find($request->cusId, ['branch_id']);

            $centerDetail = GroupLoanCustomerFamilyDetail::where([
                ['status', 'active'],
                ['customer_id', $request->cusId]
            ])->latest()->first();

            $existingGuarantors = GroupLoanCustomerFamilyDetail::where('status', 'active')->pluck('customer_id')->toArray();

            //check and pluck id if any of customer ids in group mapping
            $exist_mapped_customers = GroupMapping::select('customer_id', 'guarantor_2_id', 'guarantor_3_id', 'guarantor_4_id')
                ->get();

            $mappedCustomersArray = $exist_mapped_customers->flatMap(function ($item) {
                return array_filter([$item->customer_id, $item->guarantor_2_id, $item->guarantor_3_id, $item->guarantor_4_id]);
            })->unique()->toArray();

            $guarantors_id = GroupLoanCustomerFamilyDetail::where('status', 'active')->pluck('customer_id')->toArray();


            $guarantor2 = GroupMapping::select('guarantor_2_id')->where('customer_id', $request->cusId)->first();

            // $guarantors = Customer::whereNotIn('id', array_merge($mappedCustomersArray, $guarantors_id, [$request->cusId, $request->guarantor1]))->where('branch_id', $customer->branch_id)->get();
            $guarantors = Customer::whereNotIn('id', [$request->cusId, $request->guarantor1])->where('branch_id', $customer->branch_id)->get();
            return response()->json(['guarantors' => $guarantors, 'guarantor2' => $guarantor2->guarantor_2_id ?? '']);
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }

    public function get_guarantors_3(Request $request)
    {
        try {
            //code...
            $customer = Customer::find($request->cusId, ['branch_id']);

            $centerDetail = GroupLoanCustomerFamilyDetail::where([
                ['status', 'active'],
                ['customer_id', $request->cusId]
            ])->latest()->first();

            $existingGuarantors = GroupLoanCustomerFamilyDetail::where('status', 'active')->pluck('customer_id')->toArray();

            //check and pluck id if any of customer ids in group mapping
            $exist_mapped_customers = GroupMapping::select('customer_id', 'guarantor_2_id', 'guarantor_3_id', 'guarantor_4_id')
                ->get();

            $mappedCustomersArray = $exist_mapped_customers->flatMap(function ($item) {
                return array_filter([$item->customer_id, $item->guarantor_2_id, $item->guarantor_3_id, $item->guarantor_4_id]);
            })->unique()->toArray();

            $guarantors_id = GroupLoanCustomerFamilyDetail::where('status', 'active')->pluck('customer_id')->toArray();


            $guarantor3 = GroupMapping::select('guarantor_3_id')->where('customer_id', $request->cusId)->first();

            // $guarantors = Customer::whereNotIn('id', array_merge($mappedCustomersArray, $guarantors_id, [$request->guarantor2, $request->guarantor1]))->where('branch_id', $customer->branch_id)->get();
            $guarantors = Customer::whereNotIn('id',[$request->guarantor2, $request->guarantor1,$request->cusId])->where('branch_id', $customer->branch_id)->get();
            return response()->json(['guarantors' => $guarantors, 'guarantor3' => $guarantor3->guarantor_3_id ?? '']);
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }


    public function get_guarantors_4(Request $request)
    {
        try {
            //code...
            $customer = Customer::find($request->cusId, ['branch_id']);

            $centerDetail = GroupLoanCustomerFamilyDetail::where([
                ['status', 'active'],
                ['customer_id', $request->cusId]
            ])->latest()->first();

            $existingGuarantors = GroupLoanCustomerFamilyDetail::where('status', 'active')->pluck('customer_id')->toArray();

            //check and pluck id if any of customer ids in group mapping
            $exist_mapped_customers = GroupMapping::select('customer_id', 'guarantor_2_id', 'guarantor_3_id', 'guarantor_4_id')
                ->get();

            $mappedCustomersArray = $exist_mapped_customers->flatMap(function ($item) {
                return array_filter([$item->customer_id, $item->guarantor_2_id, $item->guarantor_3_id, $item->guarantor_4_id]);
            })->unique()->toArray();

            $guarantors_id = GroupLoanCustomerFamilyDetail::where('status', 'active')->pluck('customer_id')->toArray();

            $guarantor4 = GroupMapping::select('guarantor_4_id')->where('customer_id', $request->cusId)->first();

            // $guarantors = Customer::whereNotIn('id', array_merge($mappedCustomersArray, $guarantors_id, [$request->cusId, $request->guarantor3, $request->guarantor2, $request->guarantor1]))->where('branch_id', $customer->branch_id)->get();
            $guarantors = Customer::whereNotIn('id', [$request->cusId, $request->guarantor3, $request->guarantor2, $request->guarantor1])->where('branch_id', $customer->branch_id)->get();
            return response()->json(['guarantors' => $guarantors, 'guarantor4' => $guarantor4->guarantor_4_id ?? '']);
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }
}
