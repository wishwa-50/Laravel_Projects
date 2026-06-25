<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\CashRegister;
use Modules\Admin\app\Models\FacilityCashOut;
use Modules\Admin\app\Models\PawningKT;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\Pawning\app\Http\Requests\LoanApprovalRequest;
use Modules\Pawning\app\Models\LoanChargesHasTransaction;
use Modules\Pawning\app\Models\PawningLoan;
use Modules\Pawning\app\Models\PawningLoanCharges;
use Yajra\DataTables\DataTables;

class LoanChashOutController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {

            if ($request->ajax()) {
                $query = PawningLoan::with(
                    'customer',
                    'product.early_settlements',
                    'type',
                    'articles.conditions.condition_names',
                    'articles.category',
                    'articles.sub_category',
                    'articles.actual_ct',
                    'articles.densimeter_ct',
                    'product.rates',
                    'product.charges.charge',
                    'period'
                )
                    ->where('is_approved', '1')
                    ->whereNotIn('loan_status', [2, 5])
                    ->latest('id')
                    ->when($request->filled('from'), function ($query) use ($request) {
                        $query->whereDate('created_at', '>=', $request->from);
                    })
                    ->when($request->filled('to'), function ($query) use ($request) {
                        $query->whereDate('created_at', '<=', $request->to);
                    })
                    ->when($request->filled('loan_code'), function ($query) use ($request) {
                        $query->where('code', $request->loan_code);
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->when($request->filled('customer_code'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('code', $request->customer_code);
                        });
                    });
                if ($request->has('search') && !empty($request->input('search')['value'])) {
                    $searchValue = $request->input('search')['value'];

                    $query->when($searchValue, function ($subquery) use ($searchValue) {
                        $subquery->orWhereHas('customer', function ($query) use ($searchValue) {
                            $query->where('name_with_initial', 'like', '%' . $searchValue . '%');
                        })
                            ->orWhereHas('customer', function ($query) use ($searchValue) {
                                $query->where('code', 'like', '%' . $searchValue . '%');
                            })
                            ->orWhereHas('product', function ($query) use ($searchValue) {
                                $query->where('product_id', 'like', '%' . $searchValue . '%');
                            })
                            ->orWhere('code', 'like', '%' . $searchValue . '%')
                            ->orWhere('max_loan_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('loan_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('interest_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('created_date', 'like', '%' . $searchValue . '%');
                    });
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('name_with_initial', function ($row) {
                        return $row->customer->name_with_initial ?? '';
                    })
                    ->addColumn('nic', function ($row) {
                        return $row->customer->nic ?? '';
                    })
                    ->addColumn('product_name', function ($row) {
                        return $row->product->name ?? '';
                    })
                    ->addColumn('is_approved', function ($row) {
                        return $row->is_approved == 1 ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-warning">Pending</span>';
                    })
                    ->addColumn('is_cash_issue', function ($row) {
                        return $row->is_cash_issue == 1 ? '<span class="badge bg-dark">Cash issued</span>' : '<span class="badge bg-warning">Pending</span>';
                    })
                    ->addColumn('loan_status', function ($row) {
                        $loan_status = '<span class="badge bg-warning">Pending</span>';
                        if ($row->loan_status == 1) {
                            $loan_status = '<span class="badge bg-primary">Active</span>';
                        }
                        if ($row->loan_status == 2) {
                            $loan_status = '<span class="badge bg-danger">Canceled</span>';
                        }
                        if ($row->loan_status == 3) {
                            $loan_status = '<span class="badge bg-warning">Matured</span>';
                        }
                        if ($row->loan_status == 4) {
                            $loan_status = '<span class="badge bg-secondary">Settled</span>';
                        }
                        if ($row->loan_status == 5) {
                            $loan_status = '<span class="badge bg-danger">Rejected</span>';
                        }
                        if ($row->loan_status == 6) {
                            $loan_status = '<span class="badge bg-warning">Pending Cancel</span>';
                        }
                        return $loan_status;
                    })
                    ->addColumn('action', function ($row) {
                        $buttons = '';
                        // if (auth()->user()->can('create-user')) {
                        //     $buttons .= '<a href="' . route('loans.show', $row->id) . '" class="btn btn-info btn-sm" target="_blank">Show</a> ';
                        // }
                        if (auth()->user()->can('pawning-application-facility-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanContentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($row) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('pawning-operation-facility-cash_out')) {
                            if ($row->is_approved == 1 && $row->is_cash_issue == 0 && $row->loan_status != 6) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#LoanCashOutModel" class="btn btn-success btn-sm my-1 btn-cash_out" data-id=\'' . json_encode($row) . '\'>Cash Out</button> ';
                            }
                        }
                        if (auth()->user()->can('pawning-operation-facility-cancel')) {
                            if ($row->day_count_early <= 0 && $row->loan_status != 2) {
                                if ($row->loan_status != 6) {
                                    $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanApproveRejectModal" class="btn btn-danger btn-sm btn-reject my-1" data-id=\'' . json_encode($row->id) . '\'>Cancel</button> ';
                                }
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'is_approved', 'loan_status', 'is_cash_issue'])
                    ->make(true);
            }
            $banks = Bank::all();
            return view('pawning::loan.chash_out', compact('banks'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pawning::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LoanApprovalRequest $request)
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            $facility = PawningLoan::where('id', $request->loan_id)->first();
            if (!$request->payment_type) {
                return response()->json(['message' => 'Please select payment type.', 'status' => false], 500);
            }
            if ($request->payment_type == 'cash') {
                if ($request->cash_in_hand < $facility->loan_amount) {
                    return response()->json(['message' => 'Cash in hand is less than facility amount. Please top up cashier or select another cashier.', 'status' => false], 500);
                }
            }
            $currentDateTime = now();
            $formattedDateTime = $currentDateTime->format('Y-m-d H:i:s');
            $facility = PawningLoan::find($request->loan_id);
            $facility->cash_issue_user_id = auth()->user()->id;
            $facility->cash_issue_date = $formattedDateTime;
            $facility->cash_issue_user_remark = $request->reference;
            $facility->is_cash_issue = 1;
            $facility->loan_status = 1;
            $facility->maturity_date = now()->addMonths($facility->period);
            $facility->due_date = now()->addMonths($facility->period);
            $facility->update();
            if ($facility) {
                $transaction = new LoanChargesHasTransaction;
                $transaction->loan_id = $facility->id;
                $transaction->product_id = $facility->product_id;
                $transaction->save();


                /* ** gl transaction ** */
                $debit_entry = 'Loan Stock (Curr Asset)';
                $credit_entry = null;
                $payment_type = $request->payment_type;
                $cr_gl_id = null;
                if ($payment_type == 'cash') {
                    //faclity transaction
                    $cash_register = CashRegister::where('user_id', $request->user_id)->where('status', '1')->latest('id')->first();
                    FacilityCashOut::create([
                        'cash_register_id' =>  $cash_register->id,
                        'cashier_id' => $cash_register->cashier_id,
                        'module' => 'Pawning',
                        'facility_id' => $facility->id,
                        'amount' => $facility->loan_amount,
                        'date' => now(),
                        'created_by' => Auth::user()->id,
                        'description' => 'Loan Cash Out ' . $facility->code,
                    ]);

                    // $credit_entry = 'Installment Payment to Cashier (Curr Asset)';
                    $cr_gl_id = $cash_register->cashier->gl_id;
                } elseif ($payment_type == 'banked') {
                    $cr_gl_id = BankAccount::findOrFail($request->detail_id)->gl_id;
                } elseif ($payment_type == 'fund_transfer') {
                    $cr_gl_id = BankAccount::findOrFail($request->detail_id)->gl_id;
                }

                $model = 'Modules\Pawning\app\Models\PawningProductGLMapping';
                $description = 'Loan Activation ' . $facility->code;
                $category = 'MSA';
                $amount = $facility->loan_amount;
                $ref_no = $ref_no ?? 0;
                $dr_branch = $facility->customer->branch_id;
                $cr_branch = Auth::user()->branch_id;
                $cheque_no = '';
                $date = $facility->cash_issue_date;
                $created_by = $facility->updated_by;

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
                $this->chargesGLTransactions($cash_register, $facility, $request);
                /* ********************** */
                DB::commit();
                return response()->json(['message' => 'success', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('pawning::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('pawning::edit');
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

    public function chargesGLTransactions($cash_register, $facility)
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            $charges = PawningLoanCharges::where('facility_id', $facility->id)
                ->where('status', 'pending')
                ->get();
            foreach ($charges as $charges) {
                $charges->status = 'paid';
                $charges->cash_register_id = $cash_register->id;
                $charges->update();

                if ($charges) {
                    /* ** gl transaction ** */
                    $dr_gl_id = null;
                    $debit_entry = null;

                    $cash_register = CashRegister::where('user_id', $cash_register->user_id)->where('status', '1')->latest('id')->first();
                    $dr_gl_id = $cash_register->cashier->gl_id;

                    $credit_entry = '';
                    $description = '';
                    $category = '';
                    if (str_contains($charges->charges_type, 'document')) {
                        $credit_entry = 'Document Fee';
                        $description = 'document charges for ' . $facility->intl_get_error_code;
                        $category = 'MDF';
                    } elseif (str_contains($charges->charges_type, 'service')) {
                        $credit_entry = 'Service Charge';
                        $description = 'service charge for ' . $facility->intl_get_error_code;
                        $category = 'MSC';
                    } else {
                        $credit_entry = 'Other Charges';
                        $description = 'other charges for ' . $facility->intl_get_error_code;
                        $category = 'MOC';
                    }
                    $model = 'Modules\Pawning\app\Models\PawningProductGLMapping';
                    $amount = $charges->amount;
                    $dr_branch = Auth::user()->branch_id;
                    $cr_branch = $facility->customer->branch_id;
                    $cheque_no = $request->cheque_no ?? null;
                    $date = $charges->created_at;
                    $created_by = $charges->created_by;
                    $gl_transaction = $this->loanGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, $dr_gl_id);
                    // if (!$gl_transaction['success']) {
                    //     return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    // }
                    /* Inter Bank Transaction */
                    $from_branch = Auth::user()->branch_id;
                    $to_branch = $facility->customer->branch_id;
                    $description = $description . ' (IBT)';
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = 'CR';
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category . 'IT', $amount, 1);
                        // if (!$interBranchGlTransaction['success']) {
                        //     return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        // }
                    }
                    /* ********************** */
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
        }
    }
}
