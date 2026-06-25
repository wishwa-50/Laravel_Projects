<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Modules\Admin\app\Models\ApprovalLimits;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Admin\app\Models\VehicleYard;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\Leasings\app\Http\Requests\LeasingFacilityApprovalRequest;
use Modules\Leasings\app\Http\Requests\LeasingLoanActivationRequest;
use Modules\Leasings\app\Models\FacilityHasOtherCharges;
use Modules\Leasings\app\Models\LeasingDataSheet;
use Modules\Leasings\app\Models\LeasingFacilityApproval;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingFacilityHasActivation;
use Modules\Leasings\app\Models\LeasingPaymentTransactionSummery;
use Modules\Leasings\app\Models\LeasingProduct;
use Modules\Leasings\app\Models\LeasingWriteOff;
use Modules\Leasings\app\Models\LeasingYardFacilityApproval;
use Modules\Leasings\app\Models\LeasingYardHasFacility;
use Yajra\DataTables\Facades\DataTables;

class LeasingFacilityApprovalController extends Controller
{
    use FinanceGlTransactionTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:leasing-finance-activate_facility-view', ['only' => ['loanActiveView']]);

        $this->middleware('permission:leasing-approval-verification-approve', ['only' => ['approve_verification']]);
        $this->middleware('permission:leasing-approval-verification-view', ['only' => ['index']]);

        $this->middleware('permission:leasing-approval-call_center_approval-view', ['only' => ['call_center']]);
        $this->middleware('permission:leasing-approval-call_center_approval-approve', ['only' => ['approve_call_center']]);

        $this->middleware('permission:leasing-approval-bm_approval-view', ['only' => ['bmApprovalView']]);
        $this->middleware('permission:leasing-approval-bm_approval-approve', ['only' => ['approve_bm']]);

        $this->middleware('permission:leasing-approval-rm_approval-view', ['only' => ['rmApprovalView']]);
        $this->middleware('permission:leasing-approval-rm_approval-approve', ['only' => ['approve_rm']]);

        $this->middleware('permission:leasing-approval-pm_approval-view', ['only' => ['pmApprovalView']]);
        $this->middleware('permission:leasing-approval-pm_approval-approve', ['only' => ['approve_pm']]);

        $this->middleware('permission:leasing-approval-hoo_approval-view', ['only' => ['hooApprovalView']]);
        $this->middleware('permission:leasing-approval-hoo_approval-approve', ['only' => ['approve_hoo']]);

        $this->middleware('permission:leasing-approval-write_off_approval-view', ['only' => ['facilityWriteOffApprovalView']]);
        $this->middleware('permission:leasing-approval-write_off_approval-approve', ['only' => ['facility_writeoff_approve']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingFacilityDetail::with('customer', 'approvals')
                        ->where('cheque_define_status', '=', 'created')
                        ->whereIn('approved_status', ['pending', 'reject'])
                        ->whereNotIn('facility_status', ['rejected']);
                } else {
                    $data = LeasingFacilityDetail::with('customer', 'approvals')
                        ->whereIn('approved_status', ['pending', 'reject'])
                        ->whereNotIn('facility_status', ['rejected'])
                        ->where('cheque_define_status', '=', 'created')
                        ->whereHas('customer', function ($data) {
                            $data->whereIn('branch_id', [auth()->user()->branch_id]);
                        });
                }
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('interest_rate', function ($data) {
                        return $data->interest_rate . '%';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-approval-verification-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('leasing-application-facility_details-edit')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-warning btnEdit" id="btnEdit"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-edit-fill"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-verification-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-verification-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger btnReject" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            $products = LeasingProduct::all();
            $periods = LoanPeriods::all();
            $banks = Bank::all();
            return view('leasings::Verification.index', ['products' => $products, 'periods' => $periods, 'banks' => $banks]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve_verification(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();
            $facility = LeasingFacilityDetail::findOrFail($request->facility_id);
            $facility->approved_status = 'loan-verification';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new LeasingFacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'loan-verification';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'Approved Loan Verification', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function call_center(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingFacilityDetail::with('customer', 'approvals')
                        ->where('approved_status', '=', 'loan-verification');
                } else {
                    $data = LeasingFacilityDetail::with('customer', 'approvals')
                        ->where('approved_status', '=', 'loan-verification')
                        ->whereHas('customer', function ($data) {
                            $data->whereIn('branch_id', [auth()->user()->branch_id]);
                        });
                }
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('interest_rate', function ($data) {
                        return $data->interest_rate . '%';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-approval-call_center_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-call_center_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-call_center_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('leasings::CallCenter.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve_call_center(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = LeasingFacilityDetail::findOrFail($request->facility_id);
            $facility->approved_status = 'call-center';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new LeasingFacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'call-center';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'Approved Call Center Verification', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function bmApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingFacilityDetail::with('customer', 'approvals')
                        ->where('approved_status', '=', 'call-center');
                } else {
                    $data = LeasingFacilityDetail::with('customer', 'approvals')
                        ->where('approved_status', '=', 'call-center')
                        ->whereHas('customer', function ($data) {
                            $data->whereIn('branch_id', [auth()->user()->branch_id]);
                        });
                }
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('interest_rate', function ($data) {
                        return $data->interest_rate . '%';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-approval-bm_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-bm_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-bm_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('leasings::BMApprove.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve_bm(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = LeasingFacilityDetail::findOrFail($request->facility_id);
            $facility->update([
                'approved_status' => 'bm-approve',
                'updated_by' => auth()->user()->id
            ]);

            $facilityOtherCharges = FacilityHasOtherCharges::where('facility_id', $request->facility_id)->get();
            $tr = $this->processCharges($facility, $facilityOtherCharges, $request, false);
            $facilityProductCharges = $facility->products->charges;
            $this->processCharges($facility, $facilityProductCharges, $request, true);

            $approval = new LeasingFacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'bm-approve';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'Approved By BM', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function processCharges($facility, $chargesList, $request, $isProductCharge = false)
    {
        $ref_no = FinanceGlTransaction::maxReferenceNo()+1;
        foreach ($chargesList as $charges) {
                $amount = $isProductCharge
                    ? ($charges->value_type === 'rate' ? ($facility->facility_amount * $charges->value) / 100 : $charges->value)
                    : $charges->amount;

                $latestBalance = LeasingPaymentTransactionSummery::where('facility_code', $facility->facility_code)
                    ->latest('id')
                    ->pluck('balance')
                    ->first();

                $balance = $latestBalance ? $latestBalance + $amount : $amount;

                $test = LeasingPaymentTransactionSummery::create([
                    'facility_code' => $facility->facility_code,
                    'facility_id' => $facility->id,
                    'amount' => $amount,
                    'debit' => $amount,
                    'transaction_category' => $isProductCharge
                        ? str_replace(' ', '_', strtolower($charges->charge->loan_charge))
                        : str_replace(' ', '_', strtolower($charges->charges_type)),
                    'date' => Carbon::now(),
                    'balance' => $balance,
                    'status' => 'pending',
                    'remark' => '',
                    'created_ip' => $request->ip(),
                    'created_by' => auth()->user()->id,
                ]);
        }
    }

    public function pmApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                $rm_approveLimit = ApprovalLimits::with('role')
                    ->whereHas('role', function ($query) {
                        $query->whereIn('name', ['RM' . 'rm', 'Rm']);
                    })
                    ->pluck('approve_limit')
                    ->first();
                if (!empty($rm_approveLimit)) {
                    if (auth()->user()->hasRole('super_admin')) {
                        $data = LeasingFacilityDetail::with('customer')
                            ->where('facility_amount', '>', $rm_approveLimit)
                            ->where('approved_status', 'rm-approve')
                            ->whereNotIn('facility_status', ['rejected'])
                            ->orWhere(function ($query) use ($rm_approveLimit) {
                                $query->whereIn('approved_status', ['rm-approve', 'bm-approve'])
                                    ->where('facility_amount', '<', $rm_approveLimit);
                            });
                    } else {
                        $data = LeasingFacilityDetail::with('customer')
                            ->where('facility_amount', '>', $rm_approveLimit)
                            ->where('approved_status', 'rm-approve')
                            ->whereNotIn('facility_status', ['rejected'])
                            ->orWhere(function ($query) use ($rm_approveLimit) {
                                $query->whereIn('approved_status', ['rm-approve', 'bm-approve'])
                                    ->where('facility_amount', '<', $rm_approveLimit);
                            })
                            ->whereHas('customer', function ($data) {
                                $data->whereIn('branch_id', [auth()->user()->branch_id]);
                            });
                    }
                } else {
                    if (auth()->user()->hasRole('super_admin')) {
                        $data = LeasingFacilityDetail::with('customer')
                            ->whereIn('approved_status', ['bm-approve']);
                    } else {
                        $data = LeasingFacilityDetail::with('customer')
                            ->whereIn('approved_status', ['bm-approve'])
                            ->whereHas('customer', function ($data) {
                                $data->whereIn('branch_id', [auth()->user()->branch_id]);
                            });
                    }
                }
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('interest_rate', function ($data) {
                        return $data->interest_rate . '%';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-approval-pm_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-pm_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-pm_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('leasings::PMApprove.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve_pm(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();
            $facility = LeasingFacilityDetail::findOrFail($request->facility_id);
            $facility->approved_status = 'pm-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();
            $approval = new LeasingFacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'pm-approve';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'Approved By PM', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function rmApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                $approveLimit = ApprovalLimits::with('role')
                    ->whereHas('role', function ($query) {
                        $query->whereIn('name', ['RM' . 'rm', 'Rm']);
                    })
                    ->pluck('approve_limit')
                    ->first();
                if (!empty($approveLimit)) {
                    if (auth()->user()->hasRole('super_admin')) {
                        $data = LeasingFacilityDetail::with('customer')
                            ->where('approved_status', '=', 'bm-approve')
                            ->whereNotIn('facility_status', ['rejected'])
                            ->where('facility_amount', '>=', $approveLimit);
                    } else {
                        $data = LeasingFacilityDetail::with('customer')
                            ->where('approved_status', '=', 'bm-approve')
                            ->whereNotIn('facility_status', ['rejected'])
                            ->where('facility_amount', '>=', $approveLimit)
                            ->whereHas('customer', function ($data) {
                                $data->whereIn('branch_id', [auth()->user()->branch_id]);
                            });
                    }
                } else
                    $data = [];
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('interest_rate', function ($data) {
                        return $data->interest_rate . '%';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';

                        if (auth()->user()->can('leasing-approval-rm_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-rm_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-rm_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('leasings::RMApprove.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve_rm(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = LeasingFacilityDetail::findOrFail($request->facility_id);
            $facility->approved_status = 'rm-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new LeasingFacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'rm-approve';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'Approved By RM', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function hooApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                $approveLimit = ApprovalLimits::with('role')
                    ->whereHas('role', function ($query) {
                        $query->whereIn('name', ['HOO', 'hoo', 'Hoo']);
                    })
                    ->pluck('approve_limit')
                    ->first();

                if (!empty($approveLimit)) {
                    if (auth()->user()->hasRole('super_admin')) {
                        $data = LeasingFacilityDetail::with('customer')
                            ->where('approved_status', '=', 'pm-approve')
                            ->whereNotIn('facility_status', ['activated', 'rejected'])
                            ->where('facility_amount', '>=', $approveLimit);
                    } else {
                        $data = LeasingFacilityDetail::with('customer')
                            ->where('approved_status', '=', 'pm-approve')
                            ->whereNotIn('facility_status', ['activated', 'rejected'])
                            ->where('facility_amount', '>=', $approveLimit)
                            ->whereHas('customer', function ($data) {
                                $data->whereIn('branch_id', [auth()->user()->branch_id]);
                            });
                    }
                } else
                    $data = [];
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-approval-hoo_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-hoo_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-hoo_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('leasings::HOOApprove.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve_hoo(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = LeasingFacilityDetail::with('products.charges', 'products.charges.charge')
                ->findOrFail($request->facility_id);
            $facility->approved_status = 'hoo-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new LeasingFacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $request->ip();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'hoo-approve';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'Approved By HOO', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function loanActiveView(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingDataSheet::with(
                        'bank',
                        'facility',
                        'facility.customer',
                        'details'
                    )
                        ->where('badge_no', $request->badge_no)
                        ->whereHas('facility', function ($query) {
                            $query->whereIn('facility_status', ['pending'])
                                ->whereIn('data_sheet_status', ['issued']);
                        });
                } else {
                    $data = LeasingDataSheet::with(
                        'bank',
                        'facility',
                        'facility.customer',
                        'details'
                    )
                        ->where('badge_no', $request->badge_no)
                        ->whereHas('facility', function ($query) {
                            $query->whereIn('facility_status', ['pending'])
                                ->whereIn('data_sheet_status', ['issued']);
                        })->whereHas('facility.customer', function ($data) {
                            $data->whereIn('branch_id', [auth()->user()->branch_id]);
                        });
                }
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('check_box', function ($data) {
                        // Check if datasheet_status is "issued"
                        $checked = $data->data_sheet_status === 'issued' ? 'checked' : '';

                        $checkBox = '';
                        $checkBox .= '<div class="form-check">';
                        $checkBox .= '<input class="form-check-input fs-15 checkAll" ';
                        $checkBox .= 'type="checkbox" value="' . $data->facility_id . '" name="selectedLoans[]" ' . $checked . '>';
                        $checkBox .= '</div>';
                        return $checkBox;
                    })
                    ->addColumn('due_date', function ($data) {
                        return Carbon::now()->format('Y-m-d');
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-approval-activate_facility-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->facility_id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-activate_facility-cash')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnCash" id="btnCash"';
                            $buttons .= 'data-id="' . $data->facility_id . '"><i class="ri ri-wallet-2-fill"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'check_box', 'due_date'])->make(true);
            }
            $banks = Bank::all();
            $badge_nos = LeasingDataSheet::groupBy('badge_no')->pluck('badge_no');
            return view('leasings::Facility.LoanActive.index', ['badge_nos' => $badge_nos, 'banks' => $banks]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function loan_active(LeasingLoanActivationRequest $request)
    {
        try {
            DB::beginTransaction();
            $facilityId = $request->selectedValues;
            if (empty($facilityId))
                return response()->json(['message' => 'Please select one of these facilities', 'status' => false], 500);

            $facility = LeasingFacilityDetail::whereIn('id', $facilityId)->get();
            $facility->each(function ($facility) use ($request) {
                $ref_no = FinanceGlTransaction::maxReferenceNo()+1;
                $due_date = '';
                $maturity_date = '';
                if ($facility->repayment_type == "weekly") {
                    $oneWeekLater = Carbon::now()->addWeek();
                    $due_date = $oneWeekLater->toDateString();
                    $maturity = Carbon::now()->addWeeks($facility->period);
                    $maturity_date = $maturity->toDateString();
                } elseif ($facility->repayment_type == "monthly") {
                    $oneMonthLater = Carbon::now()->addMonth();
                    $due_date = $oneMonthLater->toDateString();
                    $maturity = Carbon::now()->addMonths($facility->period);
                    $maturity_date = $maturity->toDateString();
                } elseif ($facility->repayment_type == "daily") {
                    $oneDayLater = Carbon::now()->addDay();
                    $due_date = $oneDayLater->toDateString();
                    $maturity = Carbon::now()->addDays($facility->period);
                    $maturity_date = $maturity->toDateString();
                } elseif ($facility->repayment_type == "by_weekly") {
                    $oneWeekLater = Carbon::now()->addWeeks(2);
                    $due_date = $oneWeekLater->toDateString();
                    $maturity = Carbon::now()->addWeeks(2 * $facility->period);
                    $maturity_date = $maturity->toDateString();
                }
                $facility->update([
                    'facility_status' => 'activated',
                    'maturity_date' => $maturity_date,
                    'due_date' => $due_date,
                    'grunting_date' => now(),
                    'updated_by' => auth()->user()->id,
                ]);

                $approval = new LeasingFacilityHasActivation();
                $approval->facility_id = $facility->id;
                $approval->approved_user_id = auth()->user()->id;
                $approval->ip = $request->getClientIp();
                $approval->date_time = Carbon::now();
                $approval->status = 'activated';
                if (!empty($request->type)) {
                    $approval->payment_type = $request->type;
                    $approval->bank_id = $request->bank_id;
                    $approval->detail_id = $request->detail_id;
                    $approval->reference = $request->reference;
                }
                $approval->save();

                /* ** gl transaction ** */
                $debit_entry = 'Loan Stock (Curr Asset)';
                $credit_entry = '';
                $bank_acc_id = LeasingDataSheet::where('facility_id', $facility->id)->first()->detail_id;
                $cr_gl_id = BankAccount::findOrFail($bank_acc_id)->gl_id;

                $model = 'Modules\Leasings\app\Models\LeasingProductGlMapping';
                $description = 'Loan Activation ' . $facility->facility_code;
                $category = 'LLA';
                $amount = $facility->facility_amount;
                $dr_branch = $facility->customer->branch_id;
                $cr_branch = Auth::user()->branch_id;
                $cheque_no = '';
                $date = $facility->grunting_date;
                $created_by = Auth::user()->id;

                $gl_transaction = $this->loanGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, null, $cr_gl_id);

                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }

                /* Inter Bank Transaction */
                $from_branch = $facility->customer->branch_id;
                $to_branch = Auth::user()->branch_id;
                $description = $description . ' (IBT)';
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = 'CR';
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category . 'IT', $amount, 1);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
            });
            DB::commit();
            if ($facility) {
                return response()->json(['message' => 'Loan Activated', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function facilityWriteOffApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LeasingWriteOff::with('facility', 'facility.customer');
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('due_date', function ($data) {
                        return Carbon::now()->format('Y-m-d');
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-approval-write_off_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-write_off_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('leasing-approval-write_off_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger btnReject" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'check_box', 'due_date'])->make(true);
            }
            //            $badge_nos = GroupLoanDataSheet::groupBy('badge_no')->pluck('badge_no');
            return view('leasings::FacilityWriteOffApprove.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function facility_writeoff_approve(Request $request)
    {
        try {
            DB::beginTransaction();
            $facility = LeasingFacilityDetail::where('id', $request->facility_id)->first();
            // dd($facility);

            $approval = new LeasingFacilityApproval();
            $approval->facility_id = $facility->id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'write-off-approve';
            // dd($approval);
            $approval->save();
            DB::commit();
            if ($facility) {
                return response()->json(['message' => 'Facility Write Off Approved', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function yardSettlementApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LeasingYardHasFacility::with('yard', 'facility_detail', 'facility_detail.customer')->where('release_status', 'settle_pending');
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-approval-yard_process_settlement-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-toggle="tooltip" data-placement="top" title="Insert Check List" class="btn btn-info btn-sm btn-show mt-1" data-id=\'' . $data->id . '\' data-checklist_id=\'' . $data->check_list_id . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('leasing-approval-yard_process_settlement-view')) {
                            if (isset($data->check_list_release_id)) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-toggle="tooltip" data-placement="top" title="Release Check List" class="btn btn-secondary btn-sm btn-show mt-1" data-id=\'' . $data->id . '\' data-checklist_id=\'' . $data->check_list_release_id . '\' data-checklist_state="release" ><i class="ri ri-newspaper-fill"></i></button> ';
                            }
                        }
                        if (auth()->user()->can('leasing-approval-yard_process_settlement-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])->make(true);
            }
            $yards = VehicleYard::all();
            return view('leasings::YardProcess.Approvals.settlement', compact('yards'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function yardSettlementApprove(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $yard_facility = LeasingYardHasFacility::findOrFail($request->yard_facility_id);
            $yard_facility->release_status = 'settled';
            $yard_facility->update();

            $approval = new LeasingYardFacilityApproval();
            $approval->facility_id = $yard_facility->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment ?? '';
            $approval->approved_status = 'settled';
            $approval->save();
            DB::commit();
            if ($yard_facility && $approval) {
                return response()->json(['message' => 'Approved Yard Facility Settlement', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function yardTransferApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LeasingYardHasFacility::with('yard', 'facility_detail', 'facility_detail.customer')->where('release_status', 'transfer_pending');
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-approval-yard_process_transfer-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-toggle="tooltip" data-placement="top" title="Insert Check List" class="btn btn-info btn-sm btn-show mt-1" data-id=\'' . $data->id . '\' data-checklist_id=\'' . $data->check_list_id . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('leasing-approval-yard_process_transfer-view')) {
                            if (isset($data->check_list_release_id)) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-toggle="tooltip" data-placement="top" title="Release Check List" class="btn btn-secondary btn-sm btn-show mt-1" data-id=\'' . $data->id . '\' data-checklist_id=\'' . $data->check_list_release_id . '\' data-checklist_state="release" ><i class="ri ri-newspaper-fill"></i></button> ';
                            }
                        }
                        if (auth()->user()->can('leasing-approval-yard_process_transfer-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])->make(true);
            }
            $yards = VehicleYard::all();
            return view('leasings::YardProcess.Approvals.transfer', compact('yards'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function yardTransferApprove(LeasingFacilityApprovalRequest $request)
    {

        try {
            DB::beginTransaction();
            $yard_facility = LeasingYardHasFacility::findOrFail($request->yard_facility_id);
            $yard_facility->release_status = 'transferred';
            $yard_facility->update();

            $approval = new LeasingYardFacilityApproval();
            $approval->facility_id = $yard_facility->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip  = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment ?? '';
            $approval->approved_status = 'transferred';
            $approval->save();
            DB::commit();
            if ($yard_facility && $approval) {
                return response()->json(['message' => 'Approved Yard Facility Transferred', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function yardAuctionApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LeasingYardHasFacility::with('yard', 'facility_detail', 'facility_detail.customer')->where('release_status', 'auction_pending');
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-approval-yard_process_auction-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-toggle="tooltip" data-placement="top" title="Insert Check List" class="btn btn-info btn-sm btn-show mt-1" data-id=\'' . $data->id . '\' data-checklist_id=\'' . $data->check_list_id . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('leasing-approval-yard_process_auction-view')) {
                            if (isset($data->check_list_release_id)) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-toggle="tooltip" data-placement="top" title="Release Check List" class="btn btn-secondary btn-sm btn-show mt-1" data-id=\'' . $data->id . '\' data-checklist_id=\'' . $data->check_list_release_id . '\' data-checklist_state="release" ><i class="ri ri-newspaper-fill"></i></button> ';
                            }
                        }
                        if (auth()->user()->can('leasing-approval-yard_process_auction-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])->make(true);
            }
            $yards = VehicleYard::all();
            return view('leasings::YardProcess.Approvals.auction', compact('yards'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function yardAuctionApprove(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $yard_facility = LeasingYardHasFacility::findOrFail($request->yard_facility_id);
            $yard_facility->release_status = 'auction';
            $yard_facility->update();

            $approval = new LeasingYardFacilityApproval();
            $approval->facility_id = $yard_facility->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip  = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment ?? '';
            $approval->approved_status = 'auction';
            $approval->save();
            DB::commit();
            if ($yard_facility && $approval) {
                return response()->json(['message' => 'Approved Yard Facility Auction', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    public function reject_verification(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = LeasingFacilityDetail::findOrFail($request->facility_id);
            $facility->facility_status = 'rejected';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new LeasingFacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'reject';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'Rejected Loan Verification', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function reject_call_center(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = LeasingFacilityDetail::findOrFail($request->facility_id);
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new LeasingFacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'reject';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'Rejected Call Center Verification', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function reject_bm(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = LeasingFacilityDetail::findOrFail($request->facility_id);
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new LeasingFacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'reject';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'Rejected BM Approval', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function reject_pm(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = LeasingFacilityDetail::findOrFail($request->facility_id);
            $facility->facility_status = 'pending';
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new LeasingFacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'reject';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'Rejected Loan PM', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function reject_rm(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = LeasingFacilityDetail::findOrFail($request->facility_id);
            $facility->facility_status = 'pending';
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new LeasingFacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'reject';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'Rejected Loan RM', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function reject_hoo(LeasingFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = LeasingFacilityDetail::findOrFail($request->facility_id);
            $facility->facility_status = 'pending';
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new LeasingFacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'reject';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'Rejected Loan HOO', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function facility_writeoff_reject(Request $request)
    {
        try {
            DB::beginTransaction();
            $facility = LeasingFacilityDetail::where('id', $request->facility_id)->first();
            $writeOff = LeasingWriteOff::findOrFail($request->facility_id);
            $approval = new LeasingWriteOff();
            $approval->facility_id = $facility->id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'rejected';
            $approval->save();

            $writeOff->status = 'rejected';
            $writeOff->update();
            DB::commit();
            if ($facility) {
                return response()->json(['message' => 'Write Off Rejected', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
