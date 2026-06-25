<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\app\Http\Requests\LeasingChargesCancelRequest;
use Modules\Leasings\app\Models\LeasingChargesCancel;
use Modules\Leasings\app\Models\LeasingFacilityCharge;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingPaymentTransactionSummery;
use Yajra\DataTables\Facades\DataTables;

class LeasingChargesCancelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $data = LeasingFacilityCharge::with('facility.customer')
                        ->when($request->filled('branch_id'), function ($query) use ($request) {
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
            return view('leasings::Charges.index', compact('branchs'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leasings::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LeasingChargesCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $updatePayment = LeasingFacilityCharge::find($request->charges_id);
            $request->merge([
                'request_user' => auth()->user()->id,
                'request_date' => Carbon::now()->format('Y-m-d'),
                'facility_id' => $updatePayment->facility_id
            ]);
            $data = LeasingChargesCancel::create($request->all());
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


    public function facility_charges_cancel_approved(LeasingChargesCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo()+1;
            $leasingChargesCancel = LeasingChargesCancel::find($request->record_id);
            if ($leasingChargesCancel) {
                $leasingChargesCancel->update([
                    'approved_user_remark' => $request->request_user_remark,
                    'approved_user' => auth()->user()->id,
                    'status' => 'approved',
                    'approved_date' => Carbon::now()->format('Y-m-d')
                ]);
                $updateCharges = LeasingFacilityCharge::find($leasingChargesCancel->charges_id);
                if ($updateCharges) {
                    $updateCharges->update([
                        'status' => 'cancled'
                    ]);
                    $updateSummary = LeasingPaymentTransactionSummery::where('facility_id', $leasingChargesCancel->facility_id)
                        ->where('transaction_category', $updateCharges->charges_type)
                        ->get();
                    foreach ($updateSummary as $data) {
                        $data->update(['status' => 'reject']);
                        /* ** gl transaction ** */
                        $facility = LeasingFacilityDetail::find($data->facility_id);
                        // $credit_entry = 'Installment Payment to Cashier (Curr Asset)';
                        $credit_entry = null;
                        $cr_gl_id = CashierHasUser::getActiveCashier()->gl_id;

                        $debit_entry = '';
                        $description = '';
                        $category = '';
                        switch ($data->transaction_category) {
                            case 'document_charges':
                                $debit_entry = 'Document Fee';
                                $description = 'document charges for ' . $data->facility_code;
                                $category = 'LDF';
                                break;
                            case 'document_fees':
                                $debit_entry = 'Document Fee';
                                $description = 'document charges for ' . $data->facility_code;
                                $category = 'LDF';
                                break;
                            case 'service_charge':
                                $debit_entry = 'Service Charge';
                                $description = 'service charge for ' . $data->facility_code;
                                $category = 'LSC';
                                break;
                            case 'service_charges':
                                $debit_entry = 'Service Charge';
                                $description = 'service charge for ' . $data->facility_code;
                                $category = 'LSC';
                                break;
                            default:
                                $debit_entry = 'Other Charges';
                                $description = 'other charges for ' . $data->facility_code;
                                $category = 'LOC';
                                break;
                        }

                        $model = 'Modules\Leasings\app\Models\LeasingProductGlMapping';
                        $amount = $data->amount;
                        $dr_branch = $facility->customer->branch_id;
                        $cr_branch = Auth::user()->branch_id;
                        $cheque_no = $request->cheque_no;
                        $date = $leasingChargesCancel->approved_date;
                        $created_by = $leasingChargesCancel->approved_user;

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
    public function facility_charges_cancel_reject(LeasingChargesCancelRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = LeasingChargesCancel::find($request->record_id);
            if ($data) {
                $data->update([
                    'reject_user_remark' => $request->request_user_remark,
                    'reject_user' => auth()->user()->id,
                    'status' => 'rejected',
                ]);
                $updateCharges = LeasingFacilityCharge::find($data->charges_id);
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
                    $data = LeasingChargesCancel::with('facility.customer', 'request_user', 'approved_user_name', 'reject_user_name', 'charges')->latest('id');
                } else {
                    // $branch_customer_ids = Customer::where('branch_id', \auth()->user()->branch_id)->pluck('id')->toArray();
                    // $data = LeasingChargesCancel::with('facility.customer', 'request_user', 'approved_user_name', 'reject_user_name', 'charges')->latest('id');
                    // $data->whereHas('facility.customer', function ($data) use ($branch_customer_ids) {
                    //     $data->whereIn('branch_id', [$branch_customer_ids]);
                    // });
                    $branchId = auth()->user()->branch_id;

                    $data = LeasingChargesCancel::with('facility.customer', 'request_user', 'approved_user_name', 'reject_user_name', 'charges')
                        ->whereHas('facility.customer', function ($q) use ($branchId) {
                            $q->where('branch_id', $branchId);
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
            return view('leasings::Charges.approval');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('leasings::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('leasings::edit');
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
