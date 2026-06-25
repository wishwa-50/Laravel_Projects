<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Admin\app\Models\CashRegister;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanFacilityChargeRequest;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityCharge;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanPaymentTransactionSummery;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\DataTables;

class BusinessLoanFacilityChargeController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:business_loan-cashier-facility_charges-view', ['only' => ['index', 'show']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $data = BusinessLoanFacilityDetails::with('customer', 'approvals', 'charges.charge_name','route.fdo')
                        ->where('facility_charges_status', 'pending')
                        ->whereIn('approved_status', ['pm-approve', 'hoo-approve'])
                        // ->branchFilter($request->branch_id)
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        });
                        // ->when($request->filled('facility_code'), function ($query) use ($request) {
                        //     $query->where('facility_code', $request->facility_code);
                        // })
                        // ->when($request->filled('customer_code'), function ($query) use ($request) {
                        //     $query->whereHas('customer', function ($query) use ($request) {
                        //         $query->where('code', $request->customer_code);
                        //     });
                        // })
                        // ->when($request->filled('from'), function ($query) use ($request) {
                        //     $query->whereDate('created_at', '>=', $request->from);
                        // })
                        // ->when($request->filled('to'), function ($query) use ($request) {
                        //     $query->whereDate('created_at', '<=', $request->to);
                        // });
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
                                return $data->route->fdo->name ?? "";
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
                        if (auth()->user()->can('business_loan-cashier-facility_charges-create')) {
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
            $active_banks = BankAccount::pluck('bank')->toArray();;
            $banks = Bank::whereIn('id', $active_banks)->get();
            return view('businessloan::FacilityCharges.index', compact('branchs', 'banks'));
        } catch (\Throwable $th) {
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
    public function store(BusinessLoanFacilityChargeRequest $request)
    {
        DB::beginTransaction();
        try {
            if ($request->paid_amount == $request->charge_amount) {
                $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
                $facility = BusinessLoanFacilityDetails::where('facility_code', $request->facility_code)->first();
                $getCharges = BusinessLoanPaymentTransactionSummery::where('facility_code', $request->facility_code)->where('status', 'pending')->latest('id')->get();
                $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', '1')->latest('id')->first();
                foreach ($getCharges as $charge) {
                    $groupLoanCharges = BusinessLoanFacilityCharge::create([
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
                        'created_by'=>auth()->user()->id,
                        'receipt_no' => $this->getReceiptNumber(),
                        'account_id' => $request->account_id,
                        'bank_id' => $request->bank_id,
                        'cash_register_id' => $cash_register ? $cash_register->id : null,
                    ]);
                    $data = BusinessLoanPaymentTransactionSummery::create([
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
                        'receipt_no' => $groupLoanCharges->receipt_no,
                        'payment_type' => $request->payment_type,
                        'cheque_no' => $request->cheque_no,
                        'ref_no' => $ref_no,

                    ]);
                    $charge->update([
                        'status' => 'confirm',
                    ]);

                    /* ** gl transaction ** */
                    $dr_gl_id = null;
                    $debit_entry = null;
                    if ($request->payment_type == 'transfer') {
                        $dr_gl_id = $groupLoanCharges->account->gl_id;
                    } else {
                        // $debit_entry = 'Installment Payment to Cashier (Curr Asset)';
                        $dr_gl_id = CashierHasUser::getActiveCashier()->gl_id;
                    }
                    $credit_entry = '';
                    $description = '';
                    $category = '';
                    if (str_contains($data->transaction_category, 'document')) {
                        $credit_entry = 'Document Fee';
                        $description = 'document charges for ' . $data->facility_code;
                        $category = 'BDF';
                    } elseif (str_contains($data->transaction_category, 'service')) {
                        $credit_entry = 'Service Charge';
                        $description = 'service charge for ' . $data->facility_code;
                        $category = 'BSC';
                    } else {
                        $credit_entry = 'Other Charges';
                        $description = 'other charges for ' . $data->facility_code;
                        $category = 'BOC';
                    }
                    $model = 'Modules\BusinessLoan\app\Models\BusinessLoanProductGlMapping';
                    $amount = $data->amount;
                    $dr_branch = Auth::user()->branch_id;
                    $cr_branch = $facility->customer->branch_id;
                    $cheque_no = $request->cheque_no ?? null;
                    $date = $data->date;
                    $created_by = $data->created_by;
                    $gl_transaction = $this->loanGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, $dr_gl_id);
                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }
                    /* Inter Bank Transaction */
                    $from_branch = Auth::user()->branch_id;
                    $to_branch = $facility->customer->branch_id;
                    $description = $description . ' (IBT)';
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = 'CR';
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category . 'IT', $amount, 1);
                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* ********************** */
                }

                $facility->update(['facility_charges_status' => 'paid']);
                DB::commit();
                return response()->json(['message' => 'Facility Charges Paid Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => "Only paid the total charge amount..!", 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function getReceiptNumber()
    {
        $data = BusinessLoanFacilityCharge::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 7, '0', STR_PAD_LEFT);
            $receiptNumber = 'BL/CH/' . $newId;
        } else {
            $receiptNumber = 'BL/CH/0000001';
        }
        return $receiptNumber;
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
}
