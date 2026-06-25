<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\Leasings\app\Http\Requests\LeasingFacilityChargeRequest;
use Modules\Leasings\app\Models\LeasingFacilityCharge;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingFacilityHasCharges;
use Modules\Leasings\app\Models\LeasingPaymentTransactionSummery;
use Yajra\DataTables\DataTables;

class LeasingFacilityChargeController extends Controller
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
                    $data = LeasingFacilityDetail::with('customer', 'approvals', 'charges.charge_name','fdo')
                        ->where('facility_charges_status', 'pending')
                        ->whereIn('approved_status', ['pm-approve', 'hoo-approve'])
                        ->when($request->filled('branch_id'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('customer_code'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('code', $request->customer_code);
                            });
                        })
                        ->when($request->filled('from'), function ($query) use ($request) {
                            $query->whereDate('created_at', '>=', $request->from);
                        })
                        ->when($request->filled('to'), function ($query) use ($request) {
                            $query->whereDate('created_at', '<=', $request->to);
                        })->get();
                        //dd($data);
                } else {
                    $data = [];
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                     ->addColumn('fdo', function ($data) {
                        $findFdo = $data->fdo;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->fdo_status == "active") {
                                return $fdo->fdo->name ?? "";
                            }
                        }
                    })
                    ->addColumn('facility_charges_status', function ($data) {
                        return $data->facility_charges_status == "paid" ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_charges_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_status . '</span>';
                    })
                    ->addColumn('approved_status', function ($data) {
                        return $data->approved_status == "hoo-approve" ? '<span class="badge bg-success">HOO-approve</span>' : '<span class="badge bg-info" style=" text-transform: capitalize;">' . $data->approved_status . '</span>';
                    })
                    ->addColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('cashier-micro_loan-facility_charges-create')) {
                            $buttons .= '<button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-success btn-sm btn-payment" data-data=\'' . json_encode($data) . '\'><i class="ri-money-dollar-circle-fill" title="Payment"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'facility_charges_status', 'facility_status', 'approved_status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('leasings::FacilityCharges.index', compact('branchs'));
        } catch (\Throwable $th) {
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
    public function store(LeasingFacilityChargeRequest $request)
    {
        DB::beginTransaction();
        try {
            if ($request->paid_amount == $request->charge_amount) {
                $facility = LeasingFacilityDetail::where('facility_code', $request->facility_code)->first();
                $ref_no = $facility->ref_no ?? 0;
                $getCharges = LeasingPaymentTransactionSummery::where('facility_code', $request->facility_code)->where('status', 'pending')->latest('id')->get();
                foreach ($getCharges as $charge) {
                    $leasingCharge = LeasingFacilityCharge::create([
                        'facility_code' => $charge->facility_code,
                        'facility_id' => $facility->id,
                        'charges_type' => $charge->transaction_category,
                        'charge_amount' => $charge->amount,
                        'payment_amount' => $charge->amount,
                        'balance_amount' => 0,
                        'payment_type' => $request->payment_type,
                        'cheque_no' => $request->cheque_no,
                        'cheque_date' => $request->cheque_date,
                        'reference_no' => $request->reference_no,
                        'status' => 'paid',
                        'remark' => $request->remark,
                        'status_by' => auth()->user()->id,
                        'created_by' => auth()->user()->id,
                        'receipt_no' => $this->getReceiptNumber(),
                    ]);
                    $data = LeasingPaymentTransactionSummery::create([
                        'facility_code' => $charge->facility_code,
                        'facility_id' => $facility->id,
                        'amount' => $charge->amount,
                        'credit' => $charge->amount,
                        'transaction_category' => $charge->transaction_category,
                        'date' => now(),
                        'balance' => $charge->balance - $charge->amount,
                        'status' => 'confirm',
                        'remark' => $request->remark,
                        'created_ip' => $request->ip(),
                        'created_by' => auth()->user()->id,
                        'receipt_no' => $leasingCharge->receipt_no,
                        'payment_type' => $request->payment_type,
                        'cheque_no' => $request->cheque_no,

                    ]);

                    /* ** gl transaction ** */
                    // $debit_entry = 'Installment Payment to Cashier (Curr Asset)';

                    // $credit_entry = '';
                    // $description = '';
                    // $category = '';
                    // switch ($charge->transaction_category) {
                    //     case 'document_charges':
                    //         $credit_entry = 'Document Fee';
                    //         $description = 'document charges for ' . $charge->facility_code;
                    //         $category = 'LDC';
                    //         break;

                    //     case 'service_charge':
                    //         $credit_entry = 'Service Charge';
                    //         $description = 'service charge for ' . $charge->facility_code;
                    //         $category = 'LSC';
                    //         break;

                    //     default:
                    //         return response()->json(['message' => 'Invalid transaction category.', 'status' => false], 400);
                    // }

                    // $model = 'Modules\Leasings\app\Models\LeasingProductGlMapping';
                    // $amount = $charge->amount;
                    // $dr_branch = Auth::user()->branch_id;
                    // $cr_branch = $facility->customer->branch_id;
                    // $cheque_no = $request->cheque_no;
                    // $date = $charge->date;
                    // $created_by = 1;

                    // $gl_transaction = $this->loanGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by);
                    // if (!$gl_transaction['success']) {
                    //     return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    // }

                    // /* Inter Bank Transaction */
                    // $from_branch = Auth::user()->branch_id;
                    // $to_branch = $facility->customer->branch_id;
                    // $description = $description . ' (IBT)';
                    // if ($from_branch != $to_branch) {
                    //     $from_branch_transaction_type = 'DR';
                    //     $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category . 'IT', $amount);

                    //     if (!$interBranchGlTransaction['success']) {
                    //         return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    //     }
                    // }
                    /* ********************** */

                    $charge->update([
                        'status' => 'confirm',
                    ]);
                }

                $facility->update(['facility_charges_status' => 'paid']);
                DB::commit();
                return response()->json(['message' => 'Facility Charges Paid Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => "Only paid the total charge amount..!", 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getReceiptNumber()
    {
        $data = LeasingFacilityHasCharges::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 7, '0', STR_PAD_LEFT);
            $receiptNumber = 'HP/CH/' . $newId;
        } else {
            $receiptNumber = 'HP/CH/0000001';
        }
        return $receiptNumber;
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
    public function get_transactions(Request $request)
    {

        $chargesTransactions = LeasingPaymentTransactionSummery::where('facility_code', $request->code)->where('status', 'pending')->get();
        return $chargesTransactions;
    }
}
