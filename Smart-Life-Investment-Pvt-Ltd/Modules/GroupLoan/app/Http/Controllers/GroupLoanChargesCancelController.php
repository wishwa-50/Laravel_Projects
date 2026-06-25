<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Customer\app\Models\Customer;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\GroupLoan\app\Http\Requests\GroupLoanChargesCancelRequest;
use Modules\GroupLoan\app\Models\GroupLoanCharges;
use Modules\GroupLoan\app\Models\GroupLoanChargesCancel;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;
use Yajra\DataTables\Facades\DataTables;

class GroupLoanChargesCancelController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $data = GroupLoanCharges::with('facility.customer')
                        ->whereHas('facility', function ($query) {
                            $query->whereNotIn('facility_status', ['activated', 'matured', 'settled']);
                        })
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('acility.customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('acility.customer', function ($query) use ($request) {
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
                        ->when($request->filled('from'), function ($query) use ($request) {
                            $query->whereDate('created_at', '>=', $request->from);
                        })
                        ->when($request->filled('to'), function ($query) use ($request) {
                            $query->whereDate('created_at', '<=', $request->to);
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
            return view('grouploan::Charges.index', compact('branchs'));
        } catch (\Throwable $th) {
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
     * Store a newly created resource in storage.
     */
    public function store(GroupLoanChargesCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $updatePayment = GroupLoanCharges::find($request->charges_id);
            $request->merge([
                'request_user' => auth()->user()->id,
                'request_date' => Carbon::now()->format('Y-m-d'),
                'facility_id' => $updatePayment->facility_id
            ]);
            $data = GroupLoanChargesCancel::create($request->all());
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

    public function facility_charges_cancel_approved(GroupLoanChargesCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo()+1;
            $groupLoanChargesCancel = GroupLoanChargesCancel::find($request->record_id);
            if ($groupLoanChargesCancel) {
                $groupLoanChargesCancel->update([
                    'approved_user_remark' => $request->request_user_remark,
                    'approved_user' => auth()->user()->id,
                    'status' => 'approved',
                    'approved_date' => Carbon::now()->format('Y-m-d')
                ]);
                $updateCharges = GroupLoanCharges::find($groupLoanChargesCancel->charges_id);
                if ($updateCharges) {
                    $updateCharges->update([
                        'status' => 'cancled'
                    ]);
                    $updateSummary = PaymentTransactionSummery::where('facility_id', $groupLoanChargesCancel->facility_id)
                        ->where('transaction_category', $updateCharges->charges_type)
                        ->get();

                    $chargesPayrefNo = $updateSummary->whereIn('payment_type', ['cash', 'cheque'])->first()->ref_no;
                    foreach ($updateSummary as $data) {
                        $data->update(['status' => 'reject']);
                    }

                    //Bug Fix for Charges cancel approve
                    $updateSummary = PaymentTransactionSummery::where('facility_id', $groupLoanChargesCancel->facility_id)->latest('id')->first(); // get last record
                    
                    /* ** gl transaction ** */
                    $facility = GroupLoanFacilityDetail::find($updateSummary->facility_id);
                    $cr_gl_id = null;
                    $credit_entry = null;
                    if ($updateCharges->payment_type == 'transfer') {
                        $cr_gl_id = $updateCharges->account->gl_id;
                    } else {
                        // $credit_entry = 'Installment Payment to Cashier (Curr Asset)';
                        $cr_gl_id = FinanceGlTransaction::where('reference_no', $chargesPayrefNo)->where('transaction_type', 'CR')->where('status', 1)->first()?->gl_id;
                    }

                    $debit_entry = '';
                    $description = '';
                    $category = '';
                    if (str_contains($updateSummary->transaction_category, 'document')) {
                        $debit_entry = 'Document Fee';
                        $description = 'cancel document charges for ' . $updateSummary->facility_code;
                        $category = 'MCD';
                    } elseif (str_contains($updateSummary->transaction_category, 'service')) {
                        $debit_entry = 'Service Charge';
                        $description = 'cancel service charge for ' . $updateSummary->facility_code;
                        $category = 'MCS';
                    } else {
                        $debit_entry = 'Other Charges';
                        $description = 'cancel other charges for ' . $updateSummary->facility_code;
                        $category = 'MCO';
                    }

                    $model = 'Modules\GroupLoan\app\Models\GroupLoanProductGlMapping';
                    $amount = $updateSummary->amount;
                    $dr_branch = $facility->customer->branch_id;
                    $cr_branch = Auth::user()->branch_id;
                    $cheque_no = $request->cheque_no;
                    $date = $groupLoanChargesCancel->approved_date;
                    $created_by = $groupLoanChargesCancel->approved_user;

                    $gl_transaction = $this->loanGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, null, $cr_gl_id);
                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                    /* Inter Bank Transaction */
                    $from_branch = Auth::user()->branch_id;
                    $to_branch = $facility->customer->branch_id;
                    $description = $description.' (IBT)';
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = 'DR';
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category.'IT', $amount, 1);

                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* ********************** */
                    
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
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function facility_charges_cancel_reject(GroupLoanChargesCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = GroupLoanChargesCancel::find($request->record_id);
            if ($data) {
                $data->update([
                    'reject_user_remark' => $request->request_user_remark,
                    'reject_user' => auth()->user()->id,
                    'status' => 'rejected',
                ]);
                $updateCharges = GroupLoanCharges::find($data->charges_id);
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
                    $data = GroupLoanChargesCancel::with('facility.customer', 'request_user', 'approved_user_name', 'reject_user_name', 'charges')->latest('id');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', \auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = GroupLoanChargesCancel::with('facility.customer', 'request_user', 'approved_user_name', 'reject_user_name', 'charges')->latest('id');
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
                            return '
                            <div style="display: flex; gap: 0.5rem;">
                                <button class="btn btn-sm btn-success btnApprove" data-id="' . $data->id . '" title="Approve">
                                    <i class="ri-check-fill"></i>
                                </button>
                                <button class="btn btn-sm btn-danger btnReject" data-id="' . $data->id . '" title="Reject">
                                    <i class="ri-close-circle-line"></i>
                                </button>
                            </div>';
                        }
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            return view('grouploan::Charges.approval');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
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

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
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
