<?php

namespace Modules\PersonalLoan\app\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\Eloquent\Model;
use Modules\Admin\app\Models\ApprovalLimits;
use Modules\PersonalLoan\app\Models\PersonalLoanDataSheet;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityApproval;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityHasActivation;
use Modules\PersonalLoan\app\Models\PersonalLoanPaymentTransactionSummery;
use Modules\PersonalLoan\app\Http\Requests\PersonalLoanFacilityApprovalRequest;

class PersonalLoanFacilityApprovalController extends Controller
{
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = PersonalLoanFacilityDetails::with('customer', 'approvals')
                        ->whereNotIn('facility_status', ['rejected'])
                        ->where('approved_status', '=', 'pending');
                } else {
                    $data = PersonalLoanFacilityDetails::with('customer', 'approvals')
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
                        if (auth()->user()->can('personal_loan-approval-verification-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-application-personal_loan_facility-edit')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-warning btnEdit" id="btnEdit"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-edit-fill"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-approval-verification-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-approval-verification-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger btnReject" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            $banks = Bank::all();
            return view('personalloan::Verification.index', ['banks' => $banks]);
        } catch (\Throwable $th) {
        }
    }

    public function approve_verification(PersonalLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = PersonalLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'loan-verification';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new PersonalLoanFacilityApproval();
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
                    $data = PersonalLoanFacilityDetails::with('customer')
                        ->where('approved_status', '=', 'loan-verification');
                } else {
                    $data = PersonalLoanFacilityDetails::with('customer')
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
                        if (auth()->user()->can('personal_loan-approval-call_center_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-approval-call_center_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-approval-call_center_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('personalloan::CallCenter.index');
        } catch (\Throwable $th) {
        }
    }

    public function approve_call_center(PersonalLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = PersonalLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'call-center';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new PersonalLoanFacilityApproval();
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
                    $data = PersonalLoanFacilityDetails::with('customer')
                        ->where('approved_status', '=', 'call-center');
                } else {
                    $data = PersonalLoanFacilityDetails::with('customer')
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
                        if (auth()->user()->can('personal_loan-approval-bm_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-approval-bm_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-approval-bm_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('personalloan::BMApprove.index');
        } catch (\Throwable $th) {
        }
    }

    public function approve_bm(PersonalLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = PersonalLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'bm-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            foreach ($facility->products->charges as $charges) {
                if ($charges->value_type === 'rate') {
                    $loanCharges = ($facility->facility_amount * $charges->value) / 100 ?? 0;
                } else {
                    $loanCharges = $charges->value ?? 0;
                }
                $latestBalance = PersonalLoanPaymentTransactionSummery::where('facility_code', $facility->facility_code)
                    ->latest('id')
                    ->pluck('balance')
                    ->first();

                if ($latestBalance === null) {
                    $balance = $loanCharges;
                } else {
                    $balance = $latestBalance + $loanCharges;
                }
                PersonalLoanPaymentTransactionSummery::create([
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

            $approval = new PersonalLoanFacilityApproval();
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
                        $data = PersonalLoanFacilityDetails::with('customer')
                            ->whereNotIn('facility_status', ['rejected'])
                            ->where('facility_amount', '>', $rm_approveLimit)
                            ->where('approved_status', 'rm-approve')
                            ->orWhere(function ($query) use ($rm_approveLimit) {
                                $query->whereIn('approved_status', ['rm-approve', 'bm-approve'])
                                    ->where('facility_amount', '<', $rm_approveLimit);
                            });
                    } else {
                        $data = PersonalLoanFacilityDetails::with('customer')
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
                        if (auth()->user()->can('personal_loan-approval-pm_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-approval-pm_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-approval-pm_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('personalloan::PMApprove.index');
        } catch (\Throwable $th) {
        }
    }

    public function approve_pm(PersonalLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = PersonalLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'pm-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new PersonalLoanFacilityApproval();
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
                        $data = PersonalLoanFacilityDetails::with('customer')
                            ->whereNotIn('facility_status', ['rejected'])
                            ->where('approved_status', '=', 'bm-approve')
                            ->where('facility_amount', '>=', $approveLimit);
                    } else {
                        $data = PersonalLoanFacilityDetails::with('customer')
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

                        if (auth()->user()->can('personal_loan-approval-rm_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-approval-rm_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-approval-rm_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('personalloan::RMApprove.index');
        } catch (\Throwable $th) {
        }
    }

    public function approve_rm(PersonalLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = PersonalLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'rm-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new PersonalLoanFacilityApproval();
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
                        $query->where('name', '=', 'HOO');
                    })
                    ->pluck('approve_limit')
                    ->first();
                if (!empty($approveLimit)) {
                    if (auth()->user()->hasRole('super_admin')) {
                        $data = PersonalLoanFacilityDetails::with('customer')
                            ->whereNotIn('facility_status', ['rejected'])
                            ->where('approved_status', '=', 'pm-approve')
                            ->where('facility_amount', '>=', $approveLimit);
                    } else {
                        $data = PersonalLoanFacilityDetails::with('customer')
                            ->whereNotIn('facility_status', ['rejected'])
                            ->where('approved_status', '=', 'pm-approve')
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
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('personal_loan-approval-hoo_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-approval-hoo_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-approval-hoo_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('personalloan::HOOApprove.index');
        } catch (\Throwable $th) {
        }
    }

    public function approve_hoo(PersonalLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = PersonalLoanFacilityDetails::with('products.charges', 'products.charges.charge')
                ->findOrFail($request->facility_id);
            $facility->approved_status = 'hoo-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new PersonalLoanFacilityApproval();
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
                $data = PersonalLoanDataSheet::with(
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
                        if (auth()->user()->can('personal_loan-approval-activate_facility-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->facility_id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('personal_loan-finance-activate_facility-cash')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnCash" id="btnCash"';
                            $buttons .= 'data-id="' . $data->facility_id . '"><i class="ri ri-wallet-2-fill"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'check_box', 'due_date'])->make(true);
            }
            $banks = Bank::all();
            $badge_nos = PersonalLoanDataSheet::groupBy('badge_no')->pluck('badge_no');
            return view('personalloan::Facility.LoanActive.index', ['badge_nos' => $badge_nos, 'banks' => $banks]);
        } catch (\Throwable $th) {
        }
    }

    public function loan_active(Request $request)
    {
        try {
            DB::beginTransaction();
            if (empty($request->selectedValues))
                return response()->json(['message' => 'Select One Of the Facility', 'status' => false], 500);

            $facilityIds = [];
            foreach ($request->selectedValues as $val) {
                $facilityIds[] = $val;
            }
            $facility = PersonalLoanFacilityDetails::whereIn('id', $facilityIds)->get();
            $facility->each(function ($facility) use ($request) {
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

                $approval = new PersonalLoanFacilityHasActivation();
                $approval->facility_id = $facility->id;
                $approval->approved_user_id = auth()->user()->id;
                $approval->ip = $request->getClientIp();
                $approval->date_time = Carbon::now();
                $approval->status = 'activated';
                $approval->save();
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

    //     public function facilityWriteOffApprovalView(Request $request)
    //     {
    //         try {
    //             if ($request->ajax()) {
    //                 $data = GroupLoanFacilityWriteOff::with('facility', 'facility.customer')
    //                     ->where('status', 'pending')
    //                     ->get();
    //                 return Datatables::of($data)
    //                     ->addIndexColumn()
    //                     ->addColumn('id', function () {
    //                         static $id = 1;
    //                         return $id++;
    //                     })
    //                     ->addColumn('due_date', function ($data) {
    //                         return Carbon::now()->format('Y-m-d');
    //                     })
    //                     ->addColumn('action', function ($data) {
    //                         $buttons = '';
    //                         if (auth()->user()->can('personal_loan-approval-write_off_approval-view')) {
    //                             $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
    //                             $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
    //                         }
    //                         if (auth()->user()->can('personal_loan-approval-write_off_approval-approve')) {
    //                             $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
    //                             $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
    //                         }
    //                         return $buttons;
    //                     })->rawColumns(['action', 'check_box', 'due_date'])->make(true);
    //             }
    // //            $badge_nos = GroupLoanDataSheet::groupBy('badge_no')->pluck('badge_no');
    //             return view('grouploan::FacilityWriteOffApprove.index');
    //         } catch
    //         (\Throwable $th) {
    //             dd($th);
    //         }
    //     }

    // public function facility_writeoff_approve(Request $request)
    // {
    //     try {
    //         DB::beginTransaction();
    //         $facility = PersonalLoanFacilityDetails::where('id', $request->facility_id)->first();

    //         $approval = new PersonalLoanFacilityApproval();
    //         $approval->facility_id = $facility->id;
    //         $approval->approved_user_id = auth()->user()->id;
    //         $approval->ip = $ip = $request->getClientIp();
    //         $approval->date_time = Carbon::now();
    //         $approval->comment = $request->comment;
    //         $approval->status = 'write-off-approve';
    //         $approval->save();
    //         DB::commit();
    //         if ($facility) {
    //             return response()->json(['message' => 'Approved', 'status' => true], 200);
    //         } else {
    //             return response()->json(['message' => 'server error', 'status' => false], 500);
    //         }
    //     } catch (\Throwable $th) {
    //         DB::rollBack();
    //         return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
    //     }
    // }

    public function reject_verification(PersonalLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = PersonalLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->facility_status = 'rejected';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new PersonalLoanFacilityApproval();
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
    public function reject_call_center(PersonalLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = PersonalLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new PersonalLoanFacilityApproval();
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
    public function reject_bm(PersonalLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = PersonalLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new PersonalLoanFacilityApproval();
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
    public function reject_pm(PersonalLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = PersonalLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->facility_status = 'rejected';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new PersonalLoanFacilityApproval();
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
    public function reject_rm(PersonalLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = PersonalLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->facility_status = 'rejected';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new PersonalLoanFacilityApproval();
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
    public function reject_hoo(PersonalLoanFacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = PersonalLoanFacilityDetails::findOrFail($request->facility_id);
            $facility->facility_status = 'rejected';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new PersonalLoanFacilityApproval();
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
}
