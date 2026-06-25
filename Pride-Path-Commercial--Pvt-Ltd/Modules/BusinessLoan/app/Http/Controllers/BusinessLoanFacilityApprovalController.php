<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\ApprovalLimits;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanFacilityApprovalRequest;
use Modules\BusinessLoan\app\Models\BusinessLoanDataSheet;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityApproval;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityHasActivation;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityWriteOff;
use Modules\BusinessLoan\app\Models\BusinessLoanPayment;
use Modules\BusinessLoan\app\Models\BusinessLoanPaymentTransactionSummery;
use Modules\BusinessLoan\app\Models\BusinessLoanWriteOffApproval;
use Modules\BusinessLoan\app\Traits\BusinessLoanRepayment;
use Modules\Customer\app\Models\Customer;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\BusinessLoan\app\Models\BusinessLoanProduct;
use Modules\BusinessLoan\app\Models\BusinessLoanRoute;
use Yajra\DataTables\DataTables;


class BusinessLoanFacilityApprovalController extends Controller
{
    use FinanceGlTransactionTrait, BusinessLoanRepayment;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:business_loan-approval-verification-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:business_loan-approval-verification-approve', ['only' => ['approve_verification']]);
        $this->middleware('permission:business_loan-approval-call_center_approval-view', ['only' => ['call_center']]);
        $this->middleware('permission:business_loan-approval-call_center_approval-view', ['only' => ['approve_call_center']]);
        $this->middleware('permission:business_loan-approval-call_center_approval-approve', ['only' => ['approve_call_center']]);
        $this->middleware('permission:business_loan-approval-bm_approval-view', ['only' => ['bmApprovalView']]);
        $this->middleware('permission:business_loan-approval-bm_approval-approve', ['only' => ['approve_bm']]);
        $this->middleware('permission:business_loan-approval-rm_approval-view', ['only' => ['rmApprovalView']]);
        $this->middleware('permission:business_loan-approval-rm_approval-approve', ['only' => ['approve_rm']]);
        $this->middleware('permission:business_loan-approval-pm_approval-view', ['only' => ['approve_rm']]);
        $this->middleware('permission:business_loan-approval-hoo_approval-view', ['only' => ['hooApprovalView']]);
        $this->middleware('permission:business_loan-approval-hoo_approval-approve', ['only' => ['approve_hoo']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = BusinessLoanFacilityDetails::with('customer', 'approvals')
                        ->whereNotIn('facility_status', ['rejected'])
                        ->where('approved_status', '=', 'pending');
                } else {
                    $data = BusinessLoanFacilityDetails::with('customer', 'approvals')
                        ->whereNotIn('facility_status', ['rejected'])
                        ->where('approved_status', '=', 'pending')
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
                    ->addColumn('interest_rate', function ($data) {
                        return $data->interest_rate . '%';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('business_loan-approval-verification-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-application-business_loan_facility-edit')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-warning btnEdit" id="btnEdit"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-edit-fill"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-approval-verification-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-approval-verification-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger btnReject" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            $banks = Bank::all();
            $products = BusinessLoanProduct::all();

            $userBranchIds = Auth::user()->branches->pluck('id');

            if ($userBranchIds->isNotEmpty()) {
                $routes = BusinessLoanRoute::whereIn('branch', $userBranchIds)->get();
            } else {
                // User has no branches associated with them, return an empty list
                $routes = collect();
            }
            return view('businessloan::Verification.index', ['banks' => $banks, 'products' => $products, 'routes' => $routes]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve_verification(BusinessLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = BusinessLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'loan-verification';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new BusinessLoanFacilityApproval();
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
                    $data = BusinessLoanFacilityDetails::with('customer')
                        ->where('approved_status', '=', 'loan-verification');
                } else {
                    $data = BusinessLoanFacilityDetails::with('customer')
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
                        if (auth()->user()->can('business_loan-approval-call_center_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-approval-call_center_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-approval-call_center_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('businessloan::CallCenter.index');
        } catch (\Throwable $th) {
        }
    }

    public function approve_call_center(BusinessLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = BusinessLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'call-center';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new BusinessLoanFacilityApproval();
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
                    $data = BusinessLoanFacilityDetails::with('customer')
                        ->where('approved_status', '=', 'call-center');
                } else {
                    $data = BusinessLoanFacilityDetails::with('customer')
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
                        if (auth()->user()->can('business_loan-approval-bm_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-approval-bm_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-approval-bm_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('businessloan::BMApprove.index');
        } catch (\Throwable $th) {
        }
    }

    public function approve_bm(BusinessLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = BusinessLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'bm-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            foreach ($facility->products->charges as $charges) {
                if ($charges->value_type === 'rate') {
                    $loanCharges = ($facility->facility_amount * $charges->value) / 100 ?? 0;
                } else {
                    $loanCharges = $charges->value ?? 0;
                }
                $latestBalance = BusinessLoanPaymentTransactionSummery::where('facility_code', $facility->facility_code)
                    ->latest('id')
                    ->pluck('balance')
                    ->first();

                if ($latestBalance === null) {
                    $balance = $loanCharges;
                } else {
                    $balance = $latestBalance + $loanCharges;
                }
                BusinessLoanPaymentTransactionSummery::firstOrCreate([
                    'facility_code' => $facility->facility_code,
                    'facility_id' => $facility->id,
                    'amount' => $loanCharges,
                    'debit' => $loanCharges,
                    'transaction_category' => str_replace(' ', '_', strtolower($charges->charge->loan_charge)),
                    'date' => Carbon::now(),
                    'balance' => $balance,
                    'status' => 'pending',
                    'remark' => '',
                    'created_ip' => $request->ip(),
                    'created_by' => auth()->user()->id,
                ]);
            }

            $approval = new BusinessLoanFacilityApproval();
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
                        $data = BusinessLoanFacilityDetails::with('customer')
                            ->whereNotIn('facility_status', ['rejected'])
                            ->where('facility_amount', '>', $rm_approveLimit)
                            ->where('approved_status', 'rm-approve')
                            ->orWhere(function ($query) use ($rm_approveLimit) {
                                $query->whereIn('approved_status', ['rm-approve', 'bm-approve'])
                                    ->where('facility_amount', '<', $rm_approveLimit);
                            });
                    } else {
                        $data = BusinessLoanFacilityDetails::with('customer')
                            ->whereNotIn('facility_status', ['rejected'])
                            ->where('facility_amount', '>', $rm_approveLimit)
                            ->where('approved_status', 'rm-approve')
                            ->orWhere(function ($query) use ($rm_approveLimit) {
                                $query->whereIn('approved_status', ['rm-approve', 'bm-approve'])
                                    ->where('facility_amount', '<', $rm_approveLimit);
                            })
                            ->whereHas('customer', function ($data) {
                                $data->whereIn('branch_id', [auth()->user()->branch_id]);
                            });
                    }
                } else {
                    $data = BusinessLoanFacilityDetails::with('customer')
                        ->whereIn('approved_status', ['bm-approve']);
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
                        if (auth()->user()->can('business_loan-approval-pm_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-approval-pm_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-approval-pm_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('businessloan::PMApprove.index');
        } catch (\Throwable $th) {
        }
    }

    public function approve_pm(BusinessLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = BusinessLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'pm-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new BusinessLoanFacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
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
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function rmApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                $approveLimit = ApprovalLimits::with('role')
                    ->whereHas('role', function ($query) {
                        $query->where('name', '=', 'RM');
                    })
                    ->pluck('approve_limit')
                    ->first();
                if (!empty($approveLimit)) {
                    if (auth()->user()->hasRole('super_admin')) {
                        $data = BusinessLoanFacilityDetails::with('customer')
                            ->whereNotIn('facility_status', ['rejected'])
                            ->where('approved_status', '=', 'bm-approve')
                            ->where('facility_amount', '>=', $approveLimit);
                    } else {
                        $data = BusinessLoanFacilityDetails::with('customer')
                            ->whereNotIn('facility_status', ['rejected'])
                            ->where('approved_status', '=', 'bm-approve')
                            ->where('facility_amount', '>=', $approveLimit)
                            ->whereHas('customer', function ($data) {
                                $data->whereIn('branch_id', [auth()->user()->branch_id]);
                            });
                    }
                } else {
                    $data = [];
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

                        if (auth()->user()->can('business_loan-approval-rm_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-approval-rm_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-approval-rm_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('businessloan::RMApprove.index');
        } catch (\Throwable $th) {
        }
    }

    public function approve_rm(BusinessLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = BusinessLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'rm-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new BusinessLoanFacilityApproval();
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
                // $approveLimit = ApprovalLimits::with('role')
                //     ->whereHas('role', function ($query) {
                //         $query->whereIn('name', '=', ['HOO']);
                //     })
                //     ->pluck('approve_limit')
                //     ->first();
                // if (!empty($approveLimit)) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = BusinessLoanFacilityDetails::with('customer')
                        ->whereNotIn('facility_status', ['rejected'])
                        ->where('approved_status', '=', 'pm-approve');
                } else {
                    $data = BusinessLoanFacilityDetails::with('customer')
                        ->whereNotIn('facility_status', ['rejected'])
                        ->where('approved_status', '=', 'pm-approve')
                        // ->where('facility_amount', '>=', $approveLimit)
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
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('business_loan-approval-hoo_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-approval-hoo_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-approval-hoo_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('businessloan::HOOApprove.index');
        } catch (\Throwable $th) {
        }
    }

    public function approve_hoo(BusinessLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = BusinessLoanFacilityDetails::with('products.charges', 'products.charges.charge')
                ->findOrFail($request->facility_id);
            $facility->approved_status = 'hoo-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new BusinessLoanFacilityApproval();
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
                    $data = BusinessLoanDataSheet::with(
                        'bank',
                        'facility',
                        'facility.customer',
                        'details'
                    )
                        ->where('badge_no', $request->badge_no)
                        ->whereHas('facility', function ($query) {
                            $query->whereIn('facility_status', ['pending'])
                                ->whereIn('data_sheet_status', ['issued']);
                        })
                        ->latest('id');
                } else {
                    $data = BusinessLoanDataSheet::with(
                        'bank',
                        'facility',
                        'facility.customer',
                        'details'
                    )
                        ->where('badge_no', $request->badge_no)
                        ->whereHas('facility', function ($query) {
                            $query->whereIn('facility_status', ['pending'])
                                ->whereIn('data_sheet_status', ['issued']);
                        })
                        ->whereHas('facility.customer', function ($data) {
                            $data->whereIn('branch_id', [auth()->user()->branch_id]);
                        })->latest('id');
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
                        if (auth()->user()->can('business_loan-approval-activate_facility-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->facility_id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-finance-activate_facility-cash')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnCash" id="btnCash"';
                            $buttons .= 'data-id="' . $data->facility_id . '"><i class="ri ri-wallet-2-fill"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'check_box', 'due_date'])->make(true);
            }
            $banks = Bank::all();
            $badge_nos = BusinessLoanDataSheet::groupBy('badge_no')->pluck('badge_no');
            return view('businessloan::Facility.LoanActive.index', ['badge_nos' => $badge_nos, 'banks' => $banks]);
        } catch (\Throwable $th) {
        }
    }

    public function loan_active(Request $request)
    {
        try {
            DB::beginTransaction();
            $facilityIds = [];
            if (empty($request->selectedValues)) {
                return response()->json(['message' => 'Please Choose Facility Details', 'status' => false], 500);
            }
            foreach ($request->selectedValues as $val) {
                $facilityIds[] = $val;
            }

            $facility = BusinessLoanFacilityDetails::whereIn('id', $facilityIds)->get();
            $facility->each(function ($facility) use ($request) {
                $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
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

                $approval = new BusinessLoanFacilityHasActivation();
                $approval->facility_id = $facility->id;
                $approval->approved_user_id = auth()->user()->id;
                $approval->ip = $request->getClientIp();
                $approval->date_time = Carbon::now();
                $approval->status = 'activated';
                $approval->save();

                /* ** gl transaction ** */
                $debit_entry = 'Loan Stock (Curr Asset)';
                $credit_entry = '';
                $bank_acc_id = BusinessLoanDataSheet::where('facility_id', $facility->id)->first()->detail_id;
                $cr_gl_id = BankAccount::findOrFail($bank_acc_id)->gl_id;

                $model = 'Modules\BusinessLoan\app\Models\BusinessLoanProductGlMapping';
                $description = 'Loan Activation ' . $facility->facility_code;
                $category = 'BLA';
                $amount = $facility->facility_amount;
                $dr_branch = $facility->customer->branch_id;
                $cr_branch = Auth::user()->branch_id;
                $cheque_no = '';
                $date = $facility->grunting_date;
                $created_by = 1;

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

    public function reject_verification(BusinessLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = BusinessLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->facility_status = 'rejected';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new BusinessLoanFacilityApproval();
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
    public function reject_call_center(BusinessLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = BusinessLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new BusinessLoanFacilityApproval();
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
    public function reject_bm(BusinessLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = BusinessLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new BusinessLoanFacilityApproval();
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
    public function reject_pm(BusinessLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = BusinessLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->facility_status = 'pending';
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new BusinessLoanFacilityApproval();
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
    public function reject_rm(BusinessLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = BusinessLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->facility_status = 'pending';
            // $facility->facility_status = 'pending';
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new BusinessLoanFacilityApproval();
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
    public function reject_hoo(BusinessLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = BusinessLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->facility_status = 'pending';
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new BusinessLoanFacilityApproval();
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

    public function facilityWriteOffApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = BusinessLoanFacilityWriteOff::with('facility', 'facility.customer')->whereNotIn('status', ['approved', 'rejected']);
                } else {
                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                    $branch_facility_ids = BusinessLoanFacilityDetails::whereIn('customer_id', $branch_customer_ids)->pluck('id')->toArray();
                    $data = BusinessLoanFacilityWriteOff::with('facility', 'facility.customer')->whereIn('facility_id', $branch_facility_ids)->whereNotIn('status', ['approved', 'rejected']);
                }
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('due_date', function ($data) {
                        return Carbon::now()->format('Y-m-d');
                    })
                    ->addColumn('write_off_attachment', function ($data) {
                        if ($data->write_off_attachment) {
                            return '<a href="' . asset('storage/' . $data->write_off_attachment) . '" target="_blank" class="btn btn-sm btn-info">View</a>';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('business_loan-operation-write_off-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-operation-write_off-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('business_loan-operation-write_off-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger btnReject" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'check_box', 'due_date', 'write_off_attachment'])->make(true);
            }
            return view('businessloan::FacilityWriteOffApprove.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function facility_writeoff_approve(Request $request)
    {
        try {
            DB::beginTransaction();
            $writeOff = BusinessLoanFacilityWriteOff::findOrFail($request->facility_id);
            $facility = BusinessLoanFacilityDetails::where('id', $writeOff->facility_id)->first();

            $approval = BusinessLoanWriteOffApproval::create([
                'facility_id' => $facility->id,
                'approved_user_id' => auth()->user()->id,
                'ip' => $request->getClientIp(),
                'date_time' => Carbon::now(),
                'comment' => $request->comment ?? 'write-off-approve',
                'approved_status' => 'write-off-approve',
            ]);

            if ($approval) {
                $input['facility_id'] = $facility->id;
                $input['created_by'] = auth()->user()->id;
                $input['created_ip'] = $request->ip();
                $input['transaction_category'] = 'write_off';
                $input['paid_amount'] = $writeOff->write_off_amount;
                $input['remark'] = $writeOff->approved_remark;
                $input['payment_type'] = 'cash';
                $input['date'] = now();
                $input['credit'] = $writeOff->write_off_amount;
                $input['recipt_no'] = $this->getReceiptNumber();

                $paymnet = BusinessLoanPayment::create($input);
                if ($paymnet) {
                    $this->business_loan_repayment($paymnet, $facility);
                }
            }
            $writeOff->status = 'approved';
            $writeOff->update();
            DB::commit();
            if ($facility) {
                return response()->json(['message' => 'Write Off Approved', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function bl_facility_writeoff_reject(Request $request)
    {
        try {
            // dd($request->all());

            DB::beginTransaction();
            $facility = BusinessLoanFacilityDetails::where('id', $request->facility_id)->first();
            $writeOff = BusinessLoanFacilityWriteOff::findOrFail($request->facility_id);

             BusinessLoanWriteOffApproval::create([
                'facility_id' => $facility->id,
                'approved_user_id' => auth()->user()->id,
                'ip' => $request->getClientIp(),
                'date_time' => Carbon::now(),
                'comment' => $request->comment ?? 'write-off-reject',
                'approved_status' => 'rejected',
            ]);
            $writeOff->reject_user = auth()->user()->id;
            $writeOff->reject_reason = $request->comment ?? 'write-off-reject';
            $writeOff->reject_date = Carbon::now();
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
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function getReceiptNumber()
    {
        $data = BusinessLoanPayment::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 6, '0', STR_PAD_LEFT);
            $receiptNumber = 'MF/BL/' . $newId;
        } else {
            $receiptNumber = 'MF/BL/000001';
        }
        return $receiptNumber;
    }
}
