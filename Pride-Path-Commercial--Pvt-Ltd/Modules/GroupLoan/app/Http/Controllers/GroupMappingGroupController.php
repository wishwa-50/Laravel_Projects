<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use GuzzleHttp\RetryMiddleware;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Admin\app\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\Eloquent\Model;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Models\GroupMapping;
use App\Exports\GroupLoan\GroupLoanMappingExport;
use Modules\GroupLoan\app\Models\GroupLoanCenter;
use Modules\GroupLoan\app\Models\GroupLoanLoanCode;
use Modules\GroupLoan\app\Models\GroupMappingGroup;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Http\Requests\GroupMappingRequest;
use Modules\GroupLoan\app\Models\GroupLoanCustomerFamilyDetail;

class GroupMappingGroupController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-application-group_mapping-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:micro_loan-application-group_mapping-view|micro_loan-application-group_mapping-update', ['only' => ['index', 'show', 'group_mapping', 'groupNumber']]);
        $this->middleware('permission:micro_loan-application-group_mapping-update', ['only' => ['edit', 'update']]);

        $this->middleware('permission:micro_loan-report-guarantor_detail-view', ['only' => ['guarantor_details_report', 'index']]);
    }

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
                        'customer',
                        'guarantor1',
                        'guarantor2',
                        'guarantor3',
                        'guarantor4',
                        'facility'
                    )->whereHas('facility', function ($query) use ($request) {
                        $query->where('facility_type', 'micro');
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
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('micro_loan-application-group_mapping-edit_guarantor')) {
                        $buttons .= '<button class="btn btn-sm m-1 btn-warning " id="btnEditGuarantor"';
                        $buttons .= 'data-id="' . $data->id . '" data-facility_code="' . $data->facility_code . '"><i class="ri ri-edit-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action',])
                    ->make(true);
            }
            $guarantors = Customer::where('group_member_status', 'not-member')->get();
            $centers = GroupLoanCenter::all();
            if (Auth::user()->hasRole('super_admin')) {
                $branches = Branch::all();
            } else {
                $branches = Branch::where('id', \auth()->user()->branch_id ?? '')->get();
            }
            return view('grouploan::GroupMapping.index', ['guarantors' => $guarantors, 'centers' => $centers, 'branches' => $branches]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupMappingRequest $request)
    {

        try {
            DB::beginTransaction();
            // $groupId = GroupMappingGroup::where('group_code', $request->group_code)->first();
            $gurantor = [];
            $request->merge([
                'created_by' => Auth::user()->id,
                'created_date' => Carbon::now(),
                'member_count' => count($request->guarantor) + 1
            ]);
            if (!is_null($request->guarantor) && is_array($request->guarantor)) {
                foreach ($request->guarantor as $key => $value) {
                    if (!is_null($value)) {
                        $gurantor["guarantor_" . ($key + 1)] = $value;
                    }
                }
            }

            $group = GroupMappingGroup::create(
                $request->all()
            );

            $groupMapping = new GroupMapping();
            $groupMapping->group_id = $group->id;
            $groupMapping->customer_id = $request->customer_id;
            $groupMapping->guarantor_1_id = $gurantor["guarantor_1"];
            $groupMapping->guarantor_2_id = $gurantor["guarantor_2"];
            // $groupMapping->guarantor_3_id = $gurantor["guarantor_3"];

            if (count($gurantor) == 3 && $gurantor["guarantor_3"] !== null) {
                $groupMapping->guarantor_3_id = $gurantor["guarantor_3"];
            } elseif (count($gurantor) == 4 && $gurantor["guarantor_4"] !== null) {
                $groupMapping->guarantor_3_id = $gurantor["guarantor_3"];
                $groupMapping->guarantor_4_id = $gurantor["guarantor_4"];
            }

            $groupMapping->facility_code = $request->facility_code;
            $groupMapping->joining_date = Carbon::now();
            $groupMapping->created_by = $request->created_by;
            $groupMapping->save();

            $records = [];
            if (count($gurantor) == 3 && $gurantor["guarantor_3"] !== null) {
                foreach ($gurantor as $index => $guarantor_id) {
                    $facilityCode = GroupLoanCustomerFamilyDetail::with('facility')
                        ->where('customer_id', $guarantor_id)
                        ->where('status', 'active')
                        ->latest('id')
                        ->first();
                    $facCode = $facilityCode->facility->facility_code;
                    $records[] = [
                        'group_id' => $group->id,
                        'customer_id' => $guarantor_id,
                        'guarantor_1_id' => $index === 'guarantor_1' ? $request->customer_id : $gurantor["guarantor_" . 1],
                        'guarantor_2_id' => $index === 'guarantor_2' ? $request->customer_id : $gurantor["guarantor_" . 2],
                        'guarantor_3_id' => $index === 'guarantor_3' ? $request->customer_id : $gurantor["guarantor_" . 3],
                        'facility_code' => $facCode,
                        'joining_date' => Carbon::now(),
                        'created_by' => $request->created_by
                    ];
                }
            } elseif (count($gurantor) == 4 && $gurantor["guarantor_4"] !== null) {
                foreach ($gurantor as $index => $guarantor_id) {
                    $facilityCode = GroupLoanCustomerFamilyDetail::with('facility')
                        ->where('customer_id', $guarantor_id)
                        ->latest('id')
                        ->first();
                    $facCode = $facilityCode->facility->facility_code;
                    $records[] = [
                        'group_id' => $group->id,
                        'customer_id' => $guarantor_id,
                        'guarantor_1_id' => $index === 'guarantor_1' ? $request->customer_id : $gurantor["guarantor_" . 1],
                        'guarantor_2_id' => $index === 'guarantor_2' ? $request->customer_id : $gurantor["guarantor_" . 2],
                        'guarantor_3_id' => $index === 'guarantor_3' ? $request->customer_id : $gurantor["guarantor_" . 3],
                        'guarantor_4_id' => $index === 'guarantor_4' ? $request->customer_id : $gurantor["guarantor_" . 4],
                        'facility_code' => $facCode,
                        'joining_date' => Carbon::now(),
                        'created_by' => $request->created_by
                    ];
                }
            } else {
                foreach ($gurantor as $index => $guarantor_id) {
                    $facilityCode = GroupLoanCustomerFamilyDetail::with('facility')
                        ->where('customer_id', $guarantor_id)
                        ->latest('id')
                        ->first();
                    $facCode = $facilityCode->facility->facility_code;
                    $records[] = [
                        'group_id' => $group->id,
                        'customer_id' => $guarantor_id ?? 1,
                        'guarantor_1_id' => $index === 'guarantor_1' ? $request->customer_id : $gurantor["guarantor_" . 1],
                        'guarantor_2_id' => $index === 'guarantor_2' ? $request->customer_id : $gurantor["guarantor_" . 2],
                        'facility_code' => $facCode ?? '',
                        'joining_date' => Carbon::now(),
                        'created_by' => $request->created_by
                    ];
                }
            }


            $x =  GroupMapping::insert($records);
            DB::commit();
            if ($group) {
                return response()->json([
                    'message' => 'Group Mapping Created Successfully',
                    'status' => true
                ], 200);
            } else {
                return response()->json(['message' => 'Group Mapping Group Created Failed'], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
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
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('grouploan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('grouploan::edit');
    }

    public function update(GroupMappingRequest $request, $id)
    {
        try {
            //code...
            $mapping = GroupMapping::findOrFail($id);

            
            $updateData = $request->except(['guarantor']); 

            // Map guarantor array to individual fields
            if ($request->has('guarantor')) {
                $guarantors = $request->guarantor;
                $updateData['guarantor_1_id'] = $guarantors[0] ?? null;
                $updateData['guarantor_2_id'] = $guarantors[1] ?? null;
                $updateData['guarantor_3_id'] = $guarantors[2] ?? null;
                $updateData['guarantor_4_id'] = $guarantors[3] ?? null;
            }

            // Update the mapping
            $mapping->update($updateData);
            return response()->json(['message' => 'Group Mapping Updated Successfully'], 200);
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }
    /**
     * Update the specified resource in storage.
     */
    public function update_mapping(GroupMappingRequest $request)
    {
        try {
            DB::beginTransaction();

            $groupId = GroupMappingGroup::where('group_code', $request->group_code)->where('center_id', $request->center_id)->pluck('id')->first();

            $old_mapping = GroupMapping::where('group_id', $groupId);

            $old_customer_ids = $old_mapping->pluck('customer_id')->toArray();

            // $old_mapping->whereHas('group',function($q)use($request){
            //     $q->where('center_id',$request->center_id);
            // })->update(['status' => 'edited']);

            GroupMapping::whereHas('group', function ($q) use ($request) {
                $q->where('center_id', $request->center_id);
            })->where('group_id', $groupId)->delete();

            $gurantor = [];
            $request->merge([
                'created_by' => Auth::user()->id,
                'created_date' => Carbon::now(),
                'member_count' => count($request->guarantor) + 1
            ]);
            if (!is_null($request->guarantor) && is_array($request->guarantor)) {
                foreach ($request->guarantor as $key => $value) {
                    if (!is_null($value)) {
                        $gurantor["guarantor_" . ($key + 1)] = $value;
                    }
                }
            }

            $groupMapping = new GroupMapping();
            $groupMapping->group_id = $groupId;
            $groupMapping->customer_id = $request->customer_id;
            $groupMapping->guarantor_1_id = $gurantor["guarantor_1"];
            $groupMapping->guarantor_2_id = $gurantor["guarantor_2"];

            if (count($gurantor) == 3 && $gurantor["guarantor_3"] !== null) {
                $groupMapping->guarantor_3_id = $gurantor["guarantor_3"];
            } elseif (count($gurantor) == 4 && $gurantor["guarantor_4"] !== null) {
                $groupMapping->guarantor_3_id = $gurantor["guarantor_3"];

                $groupMapping->guarantor_4_id = $gurantor["guarantor_4"];
            }


            $groupMapping->facility_code = $request->facility_code;
            $groupMapping->joining_date = Carbon::now();
            $groupMapping->created_by = $request->created_by;
            $groupMapping->save();


            $records = [];
            if (count($gurantor) == 3 && $gurantor["guarantor_3"] !== null) {
                foreach ($gurantor as $index => $guarantor_id) {
                    $facilityCode = GroupLoanCustomerFamilyDetail::with('facility')
                        ->where('customer_id', $guarantor_id)
                        ->latest('id')
                        ->first();
                    $facCode = $facilityCode->facility->facility_code;
                    $records[] = [
                        'group_id' => $groupId,
                        'customer_id' => $guarantor_id,
                        'guarantor_1_id' => $index === 'guarantor_1' ? $request->customer_id : $gurantor["guarantor_" . 1],
                        'guarantor_2_id' => $index === 'guarantor_2' ? $request->customer_id : $gurantor["guarantor_" . 2],
                        'guarantor_3_id' => $index === 'guarantor_3' ? $request->customer_id : $gurantor["guarantor_" . 3],
                        'facility_code' => $facCode,
                        'joining_date' => Carbon::now(),
                        'created_by' => $request->created_by
                    ];
                }
            } elseif (count($gurantor) == 4 && $gurantor["guarantor_4"] !== null) {
                foreach ($gurantor as $index => $guarantor_id) {
                    // $facCode = GroupLoanLoanCode::where('customer_id', $guarantor_id)
                    //     ->pluck('facility_code')
                    //     ->latest('id')
                    //     ->first();
                    $facilityCode = GroupLoanCustomerFamilyDetail::with('facility')
                        ->where('customer_id', $guarantor_id)
                        ->latest('id')
                        ->first();
                    $facCode = $facilityCode->facility->facility_code;
                    $records[] = [
                        'group_id' => $groupId,
                        'customer_id' => $guarantor_id,
                        'guarantor_1_id' => $index === 'guarantor_1' ? $request->customer_id : $gurantor["guarantor_" . 1],
                        'guarantor_2_id' => $index === 'guarantor_2' ? $request->customer_id : $gurantor["guarantor_" . 2],
                        'guarantor_3_id' => $index === 'guarantor_3' ? $request->customer_id : $gurantor["guarantor_" . 3],
                        'guarantor_4_id' => $index === 'guarantor_4' ? $request->customer_id : $gurantor["guarantor_" . 4],
                        'facility_code' => $facCode,
                        'joining_date' => Carbon::now(),
                        'created_by' => $request->created_by
                    ];
                }
            } else {
                foreach ($gurantor as $index => $guarantor_id) {
                    $facilityCode = GroupLoanCustomerFamilyDetail::with('facility')
                        ->where('customer_id', $guarantor_id)
                        ->latest('id')
                        ->first();
                    $facCode = $facilityCode->facility->facility_code;
                    $records[] = [
                        'group_id' => $groupId,
                        'customer_id' => $guarantor_id ?? 1,
                        'guarantor_1_id' => $index === 'guarantor_1' ? $request->customer_id : $gurantor["guarantor_" . 1],
                        'guarantor_2_id' => $index === 'guarantor_2' ? $request->customer_id : $gurantor["guarantor_" . 2],
                        // 'guarantor_3_id' => $index === 'guarantor_3' ? $request->customer_id : $gurantor["guarantor_" . 3],
                        'facility_code' => $facCode ?? '',
                        'joining_date' => Carbon::now(),
                        'created_by' => $request->created_by
                    ];
                }
            }
            // dd($records);

            GroupMapping::insert($records);

            DB::commit();
            // GroupMapping::where('group_id', $groupId)->whereIn('customer_id', $old_customer_ids)->update(['status' => 'edited']);
            if ($groupMapping) {
                return response()->json([
                    'message' => 'Group Mapping  Updated Successfully',
                    'status' => true
                ], 200);
            } else {
                return response()->json(['message' => 'Group Mapping Update Failed'], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function edit_mapping(Request $request)
    {
        try {
            $is_active_family_details = GroupLoanCustomerFamilyDetail::whereHas('facility', function ($query) use ($request) {
                $query->where('facility_code', $request->code);
            })->first();

            $is_active_facility = GroupLoanFacilityDetail::where('facility_code', $request->code)->first();

            // if ($is_active_facility && in_array($is_active_facility->facility_status, ['activated', 'matured'])) {
            //     return response()->json([
            //         'status' => true,
            //         'message' => 'Facility is ' . $is_active_facility->facility_status,
            //     ], 422);
            // }
            if (!$is_active_family_details) {
                return response()->json(['message' => 'No active family details found.', 'status' => false], 422);
            }

            $customer_id = GroupLoanLoanCode::where('facility_code', $request->code)
                ->pluck('customer_id')
                ->first();

            if (!$customer_id) {
                return response()->json(['message' => "No customer found for the facility: $request->code", 'status' => false], 422);
            }

            // $is_exist_group_mapping = GroupMapping::where('customer_id', $customer_id)->latest()->first();
            $is_exist_group_mapping = GroupMapping::where('facility_code', $request->code)->latest()->first();


            if (!$is_exist_group_mapping) {
                return response()->json(['message' => "There is no group mapping for the facility: $request->code", 'status' => false], 422);
            }

            if (!Auth::user()->hasRole('super_admin')) {
                $customer = Customer::find($customer_id);
                if (!$customer || $customer->branch_id != auth()->user()->branch_id) {
                    return response()->json(['message' => 'You Can\'t Do Group Mapping For This Customer', 'status' => false], 422);
                }
            }

            if ($is_active_family_details->status == 'inactive') {
                return response()->json(['message' => 'This Loan is Inactive', 'status' => false], 422);
            }

            // Fetch customer details
            $customer = Customer::find($customer_id, ['code', 'nic', 'name_with_initial', 'id', 'branch_id']);
            if (!$customer) {
                return response()->json(['message' => 'Customer not found.', 'status' => false], 422);
            }

            // Fetch center details
            $center_detail = GroupLoanCustomerFamilyDetail::where('status', 'active')
                ->where('customer_id', $customer_id)
                ->latest('id')
                ->first();

            $center = $center_detail
                ? GroupLoanCenter::find($center_detail->center_id, ['center_name', 'center_code', 'id'])
                : null;

            // Fetch guarantors
            $exist_mapped_customers = GroupMapping::pluck('customer_id')->toArray();
            $guarantors_id = GroupLoanCustomerFamilyDetail::where('status', 'active')
                ->where('center_id', $center_detail->center_id ?? null)
                // ->whereNotIn('customer_id', $exist_mapped_customers)
                ->pluck('customer_id')
                ->toArray();

            $guarantors = Customer::whereIn(
                'id',
                array_merge($guarantors_id, [
                    $is_exist_group_mapping->guarantor_1_id,
                    $is_exist_group_mapping->guarantor_2_id,
                    $is_exist_group_mapping->guarantor_3_id,
                    $is_exist_group_mapping->guarantor_4_id,
                ])
            )->where('branch_id', $customer->branch_id)
                ->whereNotNull('joining_fee')
                ->whereNotIn('id', [$customer->id])
                ->get();

            // Prepare response data
            $teamId = $is_exist_group_mapping->group->group_code ?? '';
            $gurantor1 = $is_exist_group_mapping->guarantor_1_id ?? '';
            $gurantor2 = $is_exist_group_mapping->guarantor_2_id ?? '';
            $gurantor3 = $is_exist_group_mapping->guarantor_3_id ?? '';
            $gurantor4 = $is_exist_group_mapping->guarantor_4_id ?? '';

            return response()->json(['data' => compact(
                'customer',
                'center',
                'teamId',
                'guarantors',
                'gurantor1',
                'gurantor2',
                'gurantor3',
                'gurantor4',
            )], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 422);
        }
    }

    // public function get_customer(Request $request)
    // {
    //     try {

    // $is_active_family_details = GroupLoanCustomerFamilyDetail::whereHas('facility', function ($query) use ($request) {
    //     $query->where('facility_code', $request->code);
    // })->first();

    //       _family_details);
    //         if ($is_active_family_details) {

    // if (!Auth::user()->hasRole('super_admin')) {
    //     $loan_code_customer_id = GroupLoanLoanCode::where('facility_code', $request->code)
    //         ->first()->customer_id;
    //     $customer = Customer::find($loan_code_customer_id);
    //     if ($customer->branch_id != \auth()->user()->branch_id) {
    //         return response()->json(['message' => 'You Can\'t Do Group Mapping For This Customer', 'status' => false], 422);
    //     }
    // }

    //             if ($is_active_family_details->status == "inactive") {
    //                 return response()->json(['message' => 'This Loan Is Inactivated One', 'status' => false], 422);
    //             }

    //             $customer_id = GroupLoanLoanCode::where('facility_code', $request->code)
    //                 ->pluck('customer_id')
    //                 ->first();

    //             $is_pending_loan = GroupLoanFacilityDetail::where('facility_code', $request->code)
    //                 ->whereNotIn('facility_status', ['pending-cancel', 'reject-cancel', 'canceled', 'activated', 'matured', 'settled', 'write-off'])->first();

    //             if ($is_pending_loan) {

    //                 $is_exist_group_mapping = GroupMapping::where('facility_code', $request->code)->first();
    //                 if ($is_exist_group_mapping !== null) {
    //                     return response()->json(['message' => 'This Facility Already has a Group Mapping', 'status' => false], 422);
    //                 } else {
    //                     $customer = Customer::find($customer_id, ['code', 'nic', 'name_with_initial', 'id', 'branch_id']);
    //                     $center_detail = GroupLoanCustomerFamilyDetail::where('status', 'active')
    //                         ->where('customer_id', $customer_id)
    //                         ->latest('id')
    //                         ->first();

    //                     $exist_mapped_customers = GroupMapping::pluck('customer_id')->toArray();

    //                     $guarantors_id = GroupLoanCustomerFamilyDetail::where('status', 'active')
    //                         ->where('center_id', $center_detail->center_id)
    //                         ->whereNotIn('customer_id', array_merge($exist_mapped_customers, [$customer_id]))
    //                         ->pluck('customer_id')
    //                         ->toArray();
    //                     $guarantors = Customer::whereIn('id', $guarantors_id)->where('branch_id', $customer->branch_id)->get();
    //                     //
    //                     if ($center_detail) {
    //                         $center_id = $center_detail->center_id;
    //                         $center = GroupLoanCenter::find($center_id, ['center_name', 'center_code', 'id']);
    //                         $teamId = $this->groupNumber($center_id);
    //                     } else {
    //                         $center = null;
    //                     }
    //                 }
    //                 return response()->json(['data' => compact('customer', 'center', 'teamId', 'guarantors')], 200);
    //             } else {
    //                 return response()->json(['message' => 'Customer does not have Facility Details', 'status' => false], 422);
    //             }
    //         } else {
    //             return response()->json(['message' => 'Can Not Found Customer', 'status' => false], 422);
    //         }
    //     } catch (\Throwable $th) {
    //         return response()->json(['message' => $th->getMessage(), 'status' => false], 422);
    //     }
    // }

    public function get_customer(Request $request)
    {
        try {

            $is_active_family_details = GroupLoanCustomerFamilyDetail::whereHas('facility', function ($query) use ($request) {
                $query->where('facility_code', $request->code);
            })->first();

            if ($is_active_family_details->status == "inactive") {
                return response()->json(['message' => 'This Loan Is Inactivated One', 'status' => false], 422);
            }

            if ($is_active_family_details) {

                if (!Auth::user()->hasRole('super_admin')) {
                    $customer = Customer::find($is_active_family_details->customer_id);
                    if ($customer->branch_id != \auth()->user()->branch_id) {
                        return response()->json(['message' => 'You Can\'t Do Group Mapping For This Customer', 'status' => false], 422);
                    }
                }

                $is_pending_loan = GroupLoanFacilityDetail::where('facility_code', $request->code)
                    ->whereNotIn('facility_status', ['pending-cancel', 'reject-cancel', 'canceled', 'activated', 'matured', 'settled', 'write-off'])->first();

                if ($is_pending_loan) {
                    $is_exist_group_mapping = GroupMapping::where('facility_code', $request->code)->first();
                    if ($is_exist_group_mapping !== null) {
                        return response()->json(['message' => 'This Facility Already has a Group Mapping', 'status' => false], 422);
                    } else {
                        $customer = Customer::find($is_active_family_details->customer_id, ['code', 'nic', 'name_with_initial', 'id', 'branch_id']);

                        $exist_mapped_customers = GroupMapping::pluck('customer_id')->toArray();

                        $pending_to_map_customers_in_center = GroupLoanCustomerFamilyDetail::where('status', 'active')
                            ->where('center_id', $is_active_family_details->center_id)
                            ->whereNotIn('customer_id', array_merge($exist_mapped_customers, [$is_active_family_details->customer_id]))
                            ->pluck('customer_id')
                            ->toArray();

                        $guarantors = Customer::whereIn('id', $pending_to_map_customers_in_center)->where('branch_id', $customer->branch_id)->get(); //Guarantors Should be from same branch and same center

                        if ($is_active_family_details) {
                            $center_id = $is_active_family_details->center_id;
                            $center = GroupLoanCenter::find($center_id, ['center_name', 'center_code', 'id']);
                            $teamId = $this->groupNumber($center_id);
                        } else {
                            $center = null;
                        }
                        return response()->json(['data' => compact('customer', 'center', 'teamId', 'guarantors')], 200);
                    }
                } else {
                    return response()->json(['message' => 'Customer does not have Facility Details', 'status' => false], 422);
                }
            } else {
                return response()->json(['message' => 'Can Not Found Customer', 'status' => false], 422);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 422);
        }
    }


    public function groupNumber($centerId)
    {
        $center = GroupMappingGroup::where('center_id', $centerId)->count();
        if ($center === 0) {
            $id = $center + 1;
        } else {
            $id = $center + 1;
        }
        return $id;
    }

    public function get_guarantors_2(Request $request)
    {
        $customer = Customer::find($request->cusId, ['branch_id']);
        $center_detail = GroupLoanCustomerFamilyDetail::where('status', 'active')
            ->where('customer_id', $request->cusId)
            ->latest('id')
            ->first();

        $exist_mapped_customers = GroupMapping::pluck('customer_id')->toArray();

        $pending_to_map_customers_in_center = GroupLoanCustomerFamilyDetail::where('status', 'active')
            ->where('center_id', $center_detail->center_id)
            ->whereNotIn('customer_id', array_merge($exist_mapped_customers, [$request->cusId, $request->guarantor1]))
            ->pluck('customer_id')
            ->toArray();

        $guarantor2 = GroupMapping::select('guarantor_2_id')->where('customer_id', $request->cusId)->first();

        if ($request->type == 'edit') {
            $guarantors = Customer::whereNotIn('id', [$request->cusId, $request->guarantor1])->where('branch_id', $customer->branch_id)->get();
            // $guarantors = Customer::whereNotIn('id', array_merge($exist_mapped_customers, [$request->cusId, $request->guarantor1]))->whereIn('id', $pending_to_map_customers_in_center)->where('branch_id', $customer->branch_id)->get();
        } else {
            $guarantors = Customer::whereNotIn('id', array_merge($exist_mapped_customers, [$request->cusId, $request->guarantor1]))->whereIn('id', $pending_to_map_customers_in_center)->where('branch_id', $customer->branch_id)->get();
        }
        return response()->json(['guarantors' => $guarantors, 'guarantor2' => $guarantor2->guarantor_2_id ?? '']);
    }

    public function get_guarantors_3(Request $request)
    {
        $customer = Customer::find($request->cusId, ['branch_id']);
        $center_detail = GroupLoanCustomerFamilyDetail::where('status', 'active')
            ->where('customer_id', $request->cusId)
            ->latest('id')
            ->first();

        $exist_mapped_customers = GroupMapping::pluck('customer_id')->toArray();

        $pending_to_map_customers_in_center = GroupLoanCustomerFamilyDetail::where('status', 'active')
            ->where('center_id', $center_detail->center_id)
            ->whereNotIn('customer_id', array_merge($exist_mapped_customers, [$request->cusId, $request->guarantor1, $request->guarantor2]))
            ->pluck('customer_id')
            ->toArray();

        $guarantor3 = GroupMapping::select('guarantor_3_id')->where('customer_id', $request->cusId)->first();

        if ($request->type == 'edit') {
            $guarantors = Customer::whereNotIn('id', [$request->cusId, $request->guarantor2, $request->guarantor1])->where('branch_id', $customer->branch_id)->get();
        } else {
            $guarantors = Customer::whereNotIn('id', array_merge($exist_mapped_customers, [$request->cusId, $request->guarantor2, $request->guarantor1]))->whereIn('id', $pending_to_map_customers_in_center)->where('branch_id', $customer->branch_id)->get();
        }

        return response()->json(['guarantors' => $guarantors, 'guarantor3' => $guarantor3->guarantor_3_id ?? '']);
    }

    public function get_guarantors_4(Request $request)
    {
        $customer = Customer::find($request->cusId, ['branch_id']);

        $center_detail = GroupLoanCustomerFamilyDetail::where('status', 'active')
            ->where('customer_id', $request->cusId)
            ->latest('id')
            ->first();

        $exist_mapped_customers = GroupMapping::pluck('customer_id')->toArray();

        $pending_to_map_customers_in_center = GroupLoanCustomerFamilyDetail::where('status', 'active')
            ->where('center_id', $center_detail->center_id)
            ->whereNotIn('customer_id', array_merge($exist_mapped_customers, [$request->cusId, $request->guarantor1, $request->guarantor2, $request->guarantor3]))
            ->pluck('customer_id')
            ->toArray();

        $guarantor4 = GroupMapping::select('guarantor_4_id')->where('customer_id', $request->cusId)->first();
        if ($request->type == 'edit') {
            $guarantors = Customer::whereNotIn('id', [$request->cusId, $request->guarantor3, $request->guarantor2, $request->guarantor1])->where('branch_id', $customer->branch_id)->get();
        } else {
            $guarantors = Customer::whereNotIn('id', array_merge($exist_mapped_customers, [$request->cusId, $request->guarantor3, $request->guarantor2, $request->guarantor1]))->whereIn('id', $pending_to_map_customers_in_center)->where('branch_id', $customer->branch_id)->get();
        }
        return response()->json(['guarantors' => $guarantors, 'guarantor4' => $guarantor4->guarantor_4_id ?? '']);
    }

    //    public function guarantor_details_report()
    //    {
    //        $guarantors = Customer::where('group_member_status', 'not-member')->get();
    //        return view('grouploan::Reports.GroupMappingReport.index', ['guarantors' => $guarantors]);
    //    }
    public function guarantor_details_report(Request $request)
    {
        try {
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
                    $query = GroupMapping::with('customer', 'guarantor1', 'guarantor2', 'guarantor3', 'guarantor4', 'created_by', 'group.center')
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('nic'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('nic', $request->nic);
                            });
                        })
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('group.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereHas('customer', function ($query) use ($startDate, $endDate) {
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
                    ->addColumn('gurantor', function ($data) {
                        $gurantor = ucwords(str_replace('_', ' ', $data->gurantor));
                        return $gurantor;
                    })
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('customer-customer-customer-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($query->id) . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['image', 'action', 'gurantor'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('grouploan::Reports.GroupMappingReport.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function exportCSV(Request $request)
    {
        try {
            ini_set('memory_limit', '4096M');

            $export = new GroupLoanMappingExport($request->all());

            $fileName = 'group_loan_mapping' . uniqid() . '.csv';
            $filePath = 'exports/' . $fileName;

            Excel::store($export, $filePath, 'public');

            $url = asset('storage/' . $filePath);

            return response()->json(['url' => $url]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
