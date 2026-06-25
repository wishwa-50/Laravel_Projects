<?php

namespace Modules\PersonalLoan\app\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Modules\Customer\app\Models\Customer;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityCancel;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Modules\PersonalLoan\app\Http\Requests\PersonalLoanFacilityCancelRequest;

class PersonalLoanFacilityCancelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:personal_loan-approval-loan_cancellation-module|personal_loan-approval-loan_cancellation-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:personal_loan-approval-loan_cancellation-cancel', ['only' => ['create', 'store']]);

        $this->middleware('permission:personal_loan-approval-loan_cancellation-reject', ['only' => ['facility_cancel_reject']]);
        $this->middleware('permission:personal_loan-approval-loan_cancellation-approve', ['only' => ['facility_cancel_approved']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (Auth::user()->hasRole('super_admin')) {
                    $data = PersonalLoanFacilityCancel::with('facility.customer', 'request_user', 'approved_user_name', 'reject_user_name');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', \auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = PersonalLoanFacilityCancel::with('facility.customer', 'request_user', 'approved_user_name', 'reject_user_name');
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
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->facility->customer->family_details;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->status == "active") {
                                return $fdo->center->fdo->name ?? "";
                            }
                        }
                    })
                    ->addColumn('action', function ($data) {
                        if (auth()->user()->can('leasing-approval-loan_cancellation-approve') && $data->status == 'pending') {
                            return '
                                <button class="btn btn-sm m-1 btn-success btnApprove" data-id="' . $data->id . '" title="Approve">
                                    <i class="ri-check-fill"></i>
                                </button>
                                <button class="btn btn-sm m-1 btn-danger btnReject" data-id="' . $data->id . '" title="Reject">
                                    <i class="ri-close-circle-line"></i>
                                </button>';
                        }
                        return '';
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            return view('personalloan::LoanCancellationApproval.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('personalloan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PersonalLoanFacilityCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->merge([
                'request_user' => auth()->user()->id,
                'request_date' => Carbon::now()->format('Y-m-d'),
            ]);
            $data = PersonalLoanFacilityCancel::create($request->all());

            if ($data) {
                $updateFacility = PersonalLoanFacilityDetails::find($request->facility_id);
                $updateFacility->update([
                    'facility_status' => 'pending-cancel'
                ]);
                DB::commit();
                return response()->json(['message' => 'Facility Cancel Request Success', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function facility_cancel_reject(PersonalLoanFacilityCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = PersonalLoanFacilityCancel::find($request->record_id);
            if ($data) {
                $data->update([
                    'reject_user_remark' => $request->request_user_remark,
                    'reject_user' => auth()->user()->id,
                    'status' => 'rejected',
                ]);

                $updateFacility = PersonalLoanFacilityDetails::find($data->facility_id);
                if ($updateFacility) {
                    $updateFacility->update([
                        'facility_status' => !empty($updateFacility->grunting_date) ? 'activated' : 'pending'
                    ]);
                    DB::commit();
                    return response()->json(['message' => 'Facility Reject Request Success', 'status' => true], 200);
                } else {
                    DB::rollBack();
                    return response()->json(['message' => 'Facility not found', 'status' => false], 404);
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
    public function facility_cancel_approved(PersonalLoanFacilityCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = PersonalLoanFacilityCancel::find($request->record_id);
            if ($data) {
                $data->update([
                    'approved_user_remark' => $request->request_user_remark,
                    'approved_user' => auth()->user()->id,
                    'status' => 'approved',
                    'approved_date' => Carbon::now()->format('Y-m-d')
                ]);

                $updateFacility = PersonalLoanFacilityDetails::find($data->facility_id);
                if ($updateFacility) {
                    $updateFacility->update([
                        'facility_status' => 'canceled'
                    ]);
                    DB::commit();
                    return response()->json(['message' => 'Facility Approve Request Success', 'status' => true], 200);
                } else {
                    DB::rollBack();
                    return response()->json(['message' => 'Facility not found', 'status' => false], 404);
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
    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('personalloan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('personalloan::edit');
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
}
