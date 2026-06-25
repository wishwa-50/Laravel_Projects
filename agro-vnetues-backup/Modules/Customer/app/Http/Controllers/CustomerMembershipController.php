<?php

namespace Modules\Customer\app\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Branch;
use Modules\Customer\app\Models\Customer;

class CustomerMembershipController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:cashier-micro_loan-membership_fee-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:cashier-micro_loan-membership_fee-view', ['only' => ['index', 'show']]);
    }

    public array $data = [];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = Customer::with('branch', 'branch.city', 'gsd');
                } else {
                    $data = Customer::with('branch', 'branch.city', 'gsd')
                        ->where('branch_id', auth()->user()->branch_id);
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('branch', function ($data) {
                        return $data->branch->name . ' - ' . $data->branch->code;
                    })
                    ->addColumn('status', function ($data) {
                        switch ($data->status) {
                            case 'active':
                                return '<span class="badge badge-border text-capitalize bg-success">Active</span>';
                            case 'pending':
                                return '<span class="badge badge-border text-capitalize bg-warning">Pending</span>';
                            case 'blacklisted':
                                return '<span class="badge badge-border text-capitalize bg-danger">Blacklisted</span>';
                            default:
                                return '<span class="badge badge-border text-capitalize bg-secondary">Unknown</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('cashier-micro_loan-membership_fee-view')) {
                            $buttons .= ' <button  title="View" data-bs-toggle="modal" data-bs-target="#customerDetails" class="btn btn-info btn-sm btn-show btnView" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['branch', 'status', 'action'])
                    ->make(true);
            }
            if (auth()->user()->hasRole('super_admin')) {
                $customers = Customer::where('status', true)->where('joining_fee', null)->get();
            } else {
                $customers = Customer::where('status', true)->where('joining_fee', null)->where('branch_id', auth()->user()->branch_id)->get();
            }
            return view('customer::customer.membership.index', compact('customers'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $customer = Customer::find($request->customer_id);
            $customer->joining_fee = $request->joining_fee;
            $customer->status = 'active';
            $customer->meber_fee_user = auth()->user()->id;
            $customer->joining_date = Carbon::now()->format('Y-m-d');
            $customer->update();
            if ($customer) {
                return response()->json(['message' => 'Membership Fee Paid !', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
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
        //

        return response()->json($this->data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): JsonResponse
    {
        //

        return response()->json($this->data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): JsonResponse
    {
        //

        return response()->json($this->data);
    }

    public function get_membership_fee_report(Request $request)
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
                    $query = Customer::with('branch', 'branch.city', 'gsd', 'family_details.center', 'province')->where('joining_fee', '!=', null)
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->where('branch_id', $request->branch_id);
                        })
                        ->when($request->filled('nic'), function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        })
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('family_details.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('created_at', [$startDate, $endDate]);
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
                    ->addColumn('branch', function ($data) {
                        return $data->branch->name . ' - ' . $data->branch->code;
                    })
                    ->addColumn('status', function ($data) {
                        switch ($data->status) {
                            case 'active':
                                return '<span class="badge badge-border text-capitalize bg-success">Active</span>';
                            case 'pending':
                                return '<span class="badge badge-border text-capitalize bg-warning">Pending</span>';
                            case 'blacklisted':
                                return '<span class="badge badge-border text-capitalize bg-danger">Blacklisted</span>';
                            default:
                                return '<span class="badge badge-border text-capitalize bg-secondary">Unknown</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('cashier-micro_loan-membership_fee-view')) {
                            $buttons .= ' <button  title="View" data-bs-toggle="modal" data-bs-target="#customerDetails" class="btn btn-info btn-sm btn-show btnView" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['branch', 'status', 'action'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('grouploan::Reports.MembershipFeeReport.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
