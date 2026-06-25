<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Modules\Admin\app\Models\ApprovalLimits;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Customer\app\Models\Customer;
use Modules\Finance\app\Models\FinanceEntryPostingCategory;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\GroupLoan\app\Http\Requests\FacilityApprovalRequest;
use Modules\GroupLoan\app\Models\FacilityApproval;
use Modules\GroupLoan\app\Models\GroupLoanDataSheet;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanFacilityHasActivation;
use Modules\GroupLoan\app\Models\GroupLoanFacilityHasCharge;
use Modules\GroupLoan\app\Models\GroupLoanFacilityWriteOff;
use Modules\GroupLoan\app\Models\GroupLoanPayment;
use Modules\GroupLoan\app\Models\GroupLoanProduct;
use Modules\GroupLoan\app\Models\GroupLoanProductGlMapping;
use Modules\GroupLoan\app\Models\GroupMapping;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;
use Modules\GroupLoan\app\Models\WriteOffApproval;
use Modules\GroupLoan\app\Traits\GroupLoanRepaymnetTrait;
use Yajra\DataTables\Facades\DataTables;

class FacilityApprovalController extends Controller
{
    use FinanceGlTransactionTrait, GroupLoanRepaymnetTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-finance-activate_facility-view', ['only' => ['loanActiveView']]);

        $this->middleware('permission:micro_loan-approval-verification-approve', ['only' => ['approve_verification']]);
        $this->middleware('permission:micro_loan-approval-verification-view', ['only' => ['index']]);

        $this->middleware('permission:micro_loan-approval-call_center_approval-view', ['only' => ['call_center']]);
        $this->middleware('permission:micro_loan-approval-call_center_approval-approve', ['only' => ['approve_call_center']]);

        $this->middleware('permission:micro_loan-approval-bm_approval-view', ['only' => ['bmApprovalView']]);
        $this->middleware('permission:micro_loan-approval-bm_approval-approve', ['only' => ['approve_bm']]);

        $this->middleware('permission:micro_loan-approval-rm_approval-view', ['only' => ['rmApprovalView']]);
        $this->middleware('permission:micro_loan-approval-rm_approval-approve', ['only' => ['approve_rm']]);

        $this->middleware('permission:micro_loan-approval-pm_approval-view', ['only' => ['pmApprovalView']]);
        $this->middleware('permission:micro_loan-approval-pm_approval-approve', ['only' => ['approve_pm']]);

        $this->middleware('permission:micro_loan-approval-hoo_approval-view', ['only' => ['hooApprovalView']]);
        $this->middleware('permission:micro_loan-approval-hoo_approval-approve', ['only' => ['approve_hoo']]);

        $this->middleware('permission:micro_loan-approval-write_off_approval-view', ['only' => ['facilityWriteOffApprovalView']]);
        $this->middleware('permission:micro_loan-approval-write_off_approval-approve', ['only' => ['facility_writeoff_approve']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $group_mapped_list = GroupMapping::pluck('facility_code')->toArray();
                if (auth()->user()->hasRole('super_admin')) {
                    $data = GroupLoanFacilityDetail::with('customer', 'approvals')
                        ->whereIn('facility_code', $group_mapped_list)
                        ->whereNotIn('facility_status', ['rejected', 'canceled'])
                        ->whereIn('approved_status', ['pending', 'reject']);
                } else {
                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = GroupLoanFacilityDetail::with('customer', 'approvals')
                        ->whereIn('customer_id', $branch_customer_ids)
                        ->whereIn('facility_code', $group_mapped_list)
                        ->whereNotIn('facility_status', ['rejected'])
                        ->where('approved_status', '=', 'pending');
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
                    ->addColumn('attachment', function ($data) {
                        if ($data->attachment) {
                            return '<a href="' . asset('storage/' . $data->attachment) . '" target="_blank" class="btn btn-sm btn-success"><i class="ri-download-2-fill" title="Download"> PDF</i></a>';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('micro_loan-approval-verification-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-application-facility-edit')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-warning " id="btnEdit"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-edit-fill"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-verification-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success " id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-verification-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'attachment'])->make(true);
            }
            $products = GroupLoanProduct::all();
            $periods = LoanPeriods::all();
            $cros = User::all();
            $charges = LoanChargesType::all();
            $banks = Bank::all();
            return view('grouploan::Verification.index', compact('periods', 'charges', 'cros', 'products', 'banks'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve_verification(FacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();
            $facility = GroupLoanFacilityDetail::findOrFail($request->facility_id);
            $facility->approved_status = 'loan-verification';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new FacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'loan-verification';
            $approval->save();

            DB::commit();
            if ($facility) {
                return response()->json(['message' => 'Approved Loan Verification', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function reject_verification(FacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = GroupLoanFacilityDetail::findOrFail($request->facility_id);
            $facility->facility_status = 'rejected';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new FacilityApproval();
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

    public function call_center(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = GroupLoanFacilityDetail::with('customer')
                        ->whereNotIn('facility_status', ['rejected', 'canceled'])
                        ->where('approved_status', '=', 'loan-verification');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = GroupLoanFacilityDetail::with('customer')
                        ->whereIn('customer_id', $branch_customer_ids)
                        ->whereNotIn('facility_status', ['rejected', 'canceled'])
                        ->where('approved_status', '=', 'loan-verification');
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
                        if (auth()->user()->can('micro_loan-approval-call_center_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-call_center_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-call_center_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action'])->make(true);
            }
            return view('grouploan::CallCenter.index');
        } catch (\Throwable $th) {
            return Redirect::back()->with('msg', 'The Message: ' . $th->getMessage());
        }
    }

    public function approve_call_center(FacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = GroupLoanFacilityDetail::findOrFail($request->facility_id);
            $facility->approved_status = 'call-center';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new FacilityApproval();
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

    public function reject_call_center(FacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = GroupLoanFacilityDetail::findOrFail($request->facility_id);
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new FacilityApproval();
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

    public function bmApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = GroupLoanFacilityDetail::with('customer')
                        ->whereNotIn('facility_status', ['rejected', 'canceled'])
                        ->where('approved_status', '=', 'call-center');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = GroupLoanFacilityDetail::with('customer')
                        ->whereIn('customer_id', $branch_customer_ids)
                        ->whereNotIn('facility_status', ['rejected', 'canceled'])
                        ->where('approved_status', '=', 'call-center');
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
                    ->addColumn('attachment', function ($data) {
                        if ($data->attachment) {
                            return '<a href="' . asset('storage/' . $data->attachment) . '" target="_blank" class="btn btn-sm btn-success"><i class="ri-download-2-fill" title="Download"> PDF</i></a>';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('micro_loan-approval-bm_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-bm_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-bm_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'attachment'])->make(true);
            }
            return view('grouploan::BMApprove.index');
        } catch (\Throwable $th) {
            return Redirect::back()->with('msg', 'The Message: ' . $th->getMessage());
        }
    }

    public function approve_bm(FacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;

            $facility = GroupLoanFacilityDetail::findOrFail($request->facility_id);
            $facility->approved_status = 'bm-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            foreach ($facility->products->charges as $charges) {
                if ($charges->value_type === 'rate') {
                    $loanCharges = ($facility->facility_amount * $charges->value) / 100 ?? 0;
                } else {
                    $loanCharges = $charges->value ?? 0;
                }
                $latestBalance = PaymentTransactionSummery::where('facility_code', $facility->facility_code)
                    ->latest('id')
                    ->pluck('balance')
                    ->first();

                if ($latestBalance === null) {
                    $balance = $loanCharges;
                } else {
                    $balance = $latestBalance + $loanCharges;
                }
                $data = PaymentTransactionSummery::updateOrCreate([
                    'facility_id' => $facility->id,
                    'transaction_category' => str_replace(' ', '_', strtolower($charges->charge->loan_charge)),
                ],[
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
                    'ref_no' => $ref_no,
                ]);
            }

            $approval = new FacilityApproval();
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

    public function reject_bm(FacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = GroupLoanFacilityDetail::findOrFail($request->facility_id);
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new FacilityApproval();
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
    public function pmApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = GroupLoanFacilityDetail::with('customer')
                        ->whereNotIn('facility_status', ['rejected', 'canceled'])
                        ->whereIn('approved_status', ['rm-approve']);
                } else {
                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                    // $branch_customer_ids = Customer::pluck('id')->toArray();
                    $data = GroupLoanFacilityDetail::with('customer')
                        ->whereIn('customer_id', $branch_customer_ids)
                        ->whereNotIn('facility_status', ['rejected', 'canceled'])
                        ->whereIn('approved_status', ['rm-approve']);
                    // dd($data->get());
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
                    ->addColumn('attachment', function ($data) {
                        if ($data->attachment) {
                            return '<a href="' . asset('storage/' . $data->attachment) . '" target="_blank" class="btn btn-sm btn-success"><i class="ri-download-2-fill" title="Download"> PDF</i></a>';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('micro_loan-approval-pm_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-pm_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-pm_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'attachment'])->make(true);
            }
            return view('grouploan::PMApprove.index');
        } catch (\Throwable $th) {
            return Redirect::back()->with('msg', 'The Message: ' . $th->getMessage());
        }
    }

    public function approve_pm(FacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = GroupLoanFacilityDetail::findOrFail($request->facility_id);
            $facility->approved_status = 'pm-approve';
            $facility->transfer_to_final_approval = $request->transfer_to_final_approval;
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new FacilityApproval();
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

    public function reject_pm(FacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = GroupLoanFacilityDetail::findOrFail($request->facility_id);
            $facility->facility_status = 'pending';
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new FacilityApproval();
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

    public function rmApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = GroupLoanFacilityDetail::with('customer')
                        ->whereNotIn('facility_status', ['rejected', 'canceled'])
                        ->where('approved_status', '=', 'bm-approve');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = GroupLoanFacilityDetail::with('customer')->whereIn('customer_id', $branch_customer_ids)
                        ->whereNotIn('facility_status', ['rejected', 'canceled'])
                        ->where('approved_status', '=', 'bm-approve');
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
                    ->addColumn('attachment', function ($data) {
                        if ($data->attachment) {
                            return '<a href="' . asset('storage/' . $data->attachment) . '" target="_blank" class="btn btn-sm btn-success"><i class="ri-download-2-fill" title="Download"> PDF</i></a>';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';

                        if (auth()->user()->can('micro_loan-approval-rm_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-rm_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-rm_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'attachment'])->make(true);
            }
            return view('grouploan::RMApprove.index');
        } catch (\Throwable $th) {
            return Redirect::back()->with('msg', 'The Message: ' . $th->getMessage());
        }
    }

    public function approve_rm(FacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = GroupLoanFacilityDetail::findOrFail($request->facility_id);
            $facility->approved_status = 'rm-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new FacilityApproval();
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

    public function reject_rm(FacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = GroupLoanFacilityDetail::findOrFail($request->facility_id);
            //request by QA to change status to pending so it appears in verification list again when rejected
            $facility->facility_status = 'pending';
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new FacilityApproval();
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

    public function hooApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = GroupLoanFacilityDetail::with('customer')
                        ->whereNotIn('facility_status', ['rejected', 'canceled'])
                        ->where('transfer_to_final_approval', 1)
                        ->where('approved_status', '=', 'pm-approve');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = GroupLoanFacilityDetail::with('customer')
                        ->whereNotIn('facility_status', ['rejected', 'canceled'])
                        ->whereIn('customer_id', $branch_customer_ids)
                        ->where('transfer_to_final_approval', 1)
                        ->where('approved_status', '=', 'pm-approve');
                }

                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('attachment', function ($data) {
                        if ($data->attachment) {
                            return '<a href="' . asset('storage/' . $data->attachment) . '" target="_blank" class="btn btn-sm btn-success"><i class="ri-download-2-fill" title="Download"> PDF</i></a>';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('micro_loan-approval-hoo_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-hoo_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-hoo_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'attachment'])->make(true);
            }
            return view('grouploan::HOOApprove.index');
        } catch (\Throwable $th) {
            return Redirect::back()->with('msg', 'The Message: ' . $th->getMessage());
        }
    }

    public function approve_hoo(FacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = GroupLoanFacilityDetail::with('products.charges', 'products.charges.charge')
                ->findOrFail($request->facility_id);
            $facility->approved_status = 'hoo-approve';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new FacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $request->ip();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'hoo-approve';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'HOO Approval Approved', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject_hoo(FacilityApprovalRequest $request)
    {
        try {
            DB::beginTransaction();

            $facility = GroupLoanFacilityDetail::findOrFail($request->facility_id);
            $facility->facility_status = 'pending';
            $facility->approved_status = 'pending';
            $facility->updated_by = auth()->user()->id;
            $facility->update();

            $approval = new FacilityApproval();
            $approval->facility_id = $request->facility_id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'reject';
            $approval->save();

            DB::commit();
            if ($facility && $approval) {
                return response()->json(['message' => 'HOO Approval Rejected', 'status' => true], 200);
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
                $data = GroupLoanDataSheet::with('bank', 'facility', 'facility.customer.branch', 'details')
                    ->whereHas('facility.customer', function ($query) {
                        // $query->where('branch_id', auth()->user()->branch_id);
                    })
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
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('micro_loan-approval-activate_facility-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->facility_id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-finance-activate_facility-cash')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnCash" id="btnCash"';
                            $buttons .= 'data-id="' . $data->facility_id . '"><i class="ri ri-wallet-2-fill"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'check_box'])->make(true);
            }
            $banks = Bank::all();
            $badge_nos = GroupLoanDataSheet::groupBy('badge_no')->where('is_activated', 'pending')->pluck('badge_no');
            return view('grouploan::Facility.LoanActive.index', ['badge_nos' => $badge_nos, 'banks' => $banks]);
        } catch (\Throwable $th) {
            return Redirect::back()->with('msg', 'The Message: ' . $th->getMessage());
        }
    }

    public function loan_active(Request $request)
    {
        try {
            DB::beginTransaction();
            $facilityId = $request->selectedValues;

            if (empty($request->selectedValues)) {
                return response()->json(['message' => 'Please Choose Facility Details', 'status' => false], 500);
            }

            $facility = GroupLoanFacilityDetail::whereIn('id', $facilityId)->get();
            $facility->each(function ($facility) use ($request) {
                $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
                $due_date = '';
                $maturity_date = '';
                $center = $facility->customer->family_details[0]->center;

                if ($facility->repayment_type == "weekly") {
                    $center_day = $center->center_day;
                    $next_due_date = Carbon::now()->next($center_day)->addWeek();
                    $due_date = $next_due_date->toDateString();
                    $maturity_date = $next_due_date->copy()->addWeeks($facility->period)->toDateString();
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
                    $center_day = $center->center_day;
                    $twoWeeksLater = Carbon::now()->addWeeks(2);
                    $due_date = $twoWeeksLater->next($center_day)->toDateString();
                    $maturity_date = Carbon::now()->addWeeks(2 * $facility->period)->toDateString();
                }
                $facility->update([
                    'facility_status' => 'activated',
                    'maturity_date' => $maturity_date,
                    'due_date' => $due_date,
                    'grunting_date' => now(),
                    'updated_by' => auth()->user()->id,
                ]);

                $approval = new GroupLoanFacilityHasActivation();
                $approval->facility_id = $facility->id;
                $approval->approved_user_id = auth()->user()->id;
                $approval->ip = $request->getClientIp();
                $approval->date_time = Carbon::now();
                $approval->status = 'activated';
                $approval->save();

                //data sheet update
                GroupLoanDataSheet::whereIn('facility_id', $request->selectedValues)
                    ->update(['is_activated' => 'activated']);

                /* ** gl transaction ** */
                $debit_entry = 'Loan Stock (Curr Asset)';
                $credit_entry = '';
                $bank_acc_id = GroupLoanDataSheet::where('facility_id', $facility->id)->first()->detail_id;
                $bankAccount = BankAccount::findOrFail($bank_acc_id);
                $cr_branch = $bankAccount->branch_id;
                $cr_gl_id = $bankAccount->gl_id;

                $model = 'Modules\GroupLoan\app\Models\GroupLoanProductGlMapping';
                $description = 'Loan Activation ' . $facility->facility_code;
                $category = 'MLA';
                $amount = $facility->facility_amount;
                $dr_branch = $facility->customer->branch_id;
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

    public function facilityWriteOffApprovalView(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = GroupLoanFacilityWriteOff::with('facility', 'facility.customer')->whereNotIn('status', ['approved', 'rejected']);
                } else {
                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                    $branch_facility_ids = GroupLoanFacilityDetail::whereIn('customer_id', $branch_customer_ids)->pluck('id')->toArray();
                    $data = GroupLoanFacilityWriteOff::with('facility', 'facility.customer')->whereIn('facility_id', $branch_facility_ids)->whereNotIn('status', ['approved', 'rejected']);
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
                        if (auth()->user()->can('micro_loan-approval-write_off_approval-view')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-info btnView" id="btnView"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-file-list-fill"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-write_off_approval-approve')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-success btnApprove" id="btnApprove"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-task-line"></i></button>';
                        }
                        if (auth()->user()->can('micro_loan-approval-write_off_approval-reject')) {
                            $buttons .= '<button class="btn btn-sm m-1 btn-danger btnReject" id="btnReject"';
                            $buttons .= 'data-id="' . $data->id . '"><i class="ri ri-close-line"></i></button>';
                        }
                        return $buttons;
                    })->rawColumns(['action', 'check_box', 'due_date', 'write_off_attachment'])->make(true);
            }
            //            $badge_nos = GroupLoanDataSheet::groupBy('badge_no')->pluck('badge_no');
            return view('grouploan::FacilityWriteOffApprove.index');
        } catch (\Throwable $th) {
            return Redirect::back()->with('msg', 'The Message: ' . $th->getMessage());
        }
    }

    public function facility_writeoff_approve(Request $request)
    {
        try {
            DB::beginTransaction();
            $writeOff = GroupLoanFacilityWriteOff::findOrFail($request->facility_id);
            $facility = GroupLoanFacilityDetail::where('id', $writeOff->facility_id)->first();
            $approval = new WriteOffApproval();
            $approval->facility_id = $facility->id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->comment = $request->comment;
            $approval->approved_status = 'write-off-approve';
            $approval->save();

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

                $paymnet = GroupLoanPayment::create($input);
                if ($paymnet) {
                    $this->group_loan_repayment($paymnet, $facility);
                }
            }
            $writeOff->status = 'approved';
            $writeOff->update();

            $facility->facility_status='write-off';
            $facility->update();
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
    public function facility_writeoff_reject(Request $request)
    {
        try {
            // dd($request->all());
            DB::beginTransaction();
            $facility = GroupLoanFacilityDetail::where('id', $request->facility_id)->first();
            $writeOff = GroupLoanFacilityWriteOff::findOrFail($request->facility_id);
            $approval = new WriteOffApproval();
            $approval->facility_id = $facility->id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $request->getClientIp();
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
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getReceiptNumber()
    {
        $data = GroupLoanPayment::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 6, '0', STR_PAD_LEFT);
            $receiptNumber = 'MF/' . $newId;
        } else {
            $receiptNumber = 'MF/000001';
        }
        return $receiptNumber;
    }
}
