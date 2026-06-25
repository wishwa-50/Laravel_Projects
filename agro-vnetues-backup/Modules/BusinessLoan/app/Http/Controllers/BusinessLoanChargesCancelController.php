<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\BusinessLoan\app\Models\BusinessLoanChargesCancel;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityCharge;
use Modules\BusinessLoan\app\Models\BusinessLoanPaymentTransactionSummery;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Http\Requests\GroupLoanChargesCancelRequest;
use Yajra\DataTables\DataTables;

class BusinessLoanChargesCancelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $startDate = null;
                    $endDate = null;

                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[1])->endOfDay();
                        }
                    }
                    $data = BusinessLoanFacilityCharge::with('facility.customer')
                        ->whereHas('facility', function ($query) {
                            $query->whereNotIn('facility_status', ['activated', 'matured', 'settled']);
                        })
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->whereHas('facility', function ($query) use ($request) {
                                $query->where('facility_code', $request->facility_code);
                            });
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('facility.customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('created_at', [$startDate, $endDate]);
                        });
                } else {
                    $data = [];
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->addColumn('status', function ($data) {
                        return $data->status == "paid" ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->status . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        if ($data->status == 'paid') {
                            if ($data->facility->payments->count() >= 0) {
                                return '
                                <div style="display: flex; gap: 0.5rem;">
                                    <button class="btn btn-sm btn-danger btnCancel" data-id="' . $data->id . '" title="Cancel">
                                        <i class="ri-close-circle-line"></i>
                                    </button>
                                </div>';
                            }
                        }
                    })

                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('businessloan::Charges.index', compact('branchs'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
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
    public function store(GroupLoanChargesCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $updatePayment = BusinessLoanFacilityCharge::find($request->charges_id);
            $request->merge([
                'request_user' => auth()->user()->id,
                'request_date' => Carbon::now()->format('Y-m-d'),
                'facility_id' => $updatePayment->facility_id
            ]);
            $data = BusinessLoanChargesCancel::create($request->all());
            if ($data) {

                $updatePayment->update(['status' => 'pending-cancel']);
                DB::commit();
                return response()->json(['message' => 'Charges Cancel Request Success', 'status' => true], 200);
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
        return view('businessloan::show');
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
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function facility_charges_cancel_approved(GroupLoanChargesCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $businessLoanChargesCancel = BusinessLoanChargesCancel::find($request->record_id);
            if ($businessLoanChargesCancel) {
                $businessLoanChargesCancel->update([
                    'approved_user_remark' => $request->request_user_remark,
                    'approved_user' => auth()->user()->id,
                    'status' => 'approved',
                    'approved_date' => Carbon::now()->format('Y-m-d')
                ]);
                $updateCharges = BusinessLoanFacilityCharge::find($businessLoanChargesCancel->charges_id);
                if ($updateCharges) {
                    $updateCharges->update([
                        'status' => 'cancled'
                    ]);
                    $updateSummary = BusinessLoanPaymentTransactionSummery::where('facility_id', $businessLoanChargesCancel->facility_id)
                        ->where('transaction_category', $updateCharges->charges_type)
                        ->get();

                    $chargesPayrefNo = $updateSummary->whereIn('payment_type', ['cash', 'cheque'])->first()->ref_no;
                    foreach ($updateSummary as $data) {
                        $data->update(['status' => 'reject']);
                    }

                    DB::commit();
                    return response()->json(['message' => 'Charges Cancel Approvel Request Success', 'status' => true], 200);
                } else {
                    DB::rollBack();
                    return response()->json(['message' => 'Charges not found', 'status' => false], 404);
                }
            } else {
                DB::rollBack();
                return response()->json(['message' => 'Record not found', 'status' => false], 404);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function facility_charges_cancel_reject(GroupLoanChargesCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = BusinessLoanChargesCancel::find($request->record_id);
            if ($data) {
                $data->update([
                    'reject_user_remark' => $request->request_user_remark,
                    'reject_user' => auth()->user()->id,
                    'status' => 'rejected',
                ]);
                $updateCharges = BusinessLoanFacilityCharge::find($data->charges_id);
                if ($updateCharges) {
                    $updateCharges->update([
                        'status' => 'paid'
                    ]);
                    DB::commit();
                    return response()->json(['message' => 'Charges Reject Request Success', 'status' => true], 200);
                } else {
                    DB::rollBack();
                    return response()->json(['message' => 'Charges not found', 'status' => false], 404);
                }
            } else {
                DB::rollBack();
                return response()->json(['message' => 'Record not found', 'status' => false], 404);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function facility_charges_cancel_list(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (Auth::user()->hasRole('super_admin')) {
                    $data = BusinessLoanChargesCancel::with('facility.customer', 'request_user', 'approved_user_name', 'reject_user_name', 'charges')->latest('id');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', \auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = BusinessLoanChargesCancel::with('facility.customer', 'request_user', 'approved_user_name', 'reject_user_name', 'charges')->latest('id');
                    $data->whereHas('facility.customer', function ($data) use ($branch_customer_ids) {
                        $data->whereIn('branch_id', [$branch_customer_ids]);
                    });
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->addColumn('status', function ($data) {
                        return $data->status == "approved" ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->status . '</span>';
                    })
                    ->addColumn('approved_user', function ($data) {
                        if ($data->status == 'approved') {
                            return $data->approved_user_name->name ?? "";
                        } elseif ($data->status == 'rejected') {
                            return $data->reject_user_name->name ?? "";
                        } else {
                            return "";
                        }
                    })
                    ->addColumn('approved_user_remark', function ($data) {
                        return $data->approved_user_remark ?? $data->reject_user_remark;
                    })
                    ->addColumn('action', function ($data) {
                        if ($data->status == 'pending') {
                            $buttons = '<div style="display: flex; gap: 0.5rem;">';

                            if (auth()->user()->can('business_loan-cashier-facility_charges_cancel-approve')) {
                                $buttons .= '
                                    <button class="btn btn-sm btn-success btnApprove" data-id="' . $data->id . '" title="Approve">
                                        <i class="ri-check-fill"></i>
                                    </button>';
                            }

                            if (auth()->user()->can('business_loan-cashier-facility_charges_cancel-reject')) {
                                $buttons .= '
                                    <button class="btn btn-sm btn-danger btnReject" data-id="' . $data->id . '" title="Reject">
                                        <i class="ri-close-circle-line"></i>
                                    </button>';
                            }

                            $buttons .= '</div>';

                            // Return buttons only if at least one exists
                            return $buttons !== '<div style="display: flex; gap: 0.5rem;"></div>' ? $buttons : '';
                        }

                        return ''; // nothing shown if status != pending
                    })

                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            return view('businessloan::Charges.approval');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }
}
