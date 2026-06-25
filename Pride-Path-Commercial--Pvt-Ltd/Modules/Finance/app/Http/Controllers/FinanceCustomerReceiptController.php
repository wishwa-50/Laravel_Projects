<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Egulias\EmailValidator\Result\Reason\Reason;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Http\Requests\CustomerReceiptRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceCustomer;
use Modules\Finance\app\Models\FinanceCustomerReceipt;
use Modules\Finance\app\Models\FinanceCustomerReceiptDetail;
use Modules\Finance\app\Models\FinanceCutomerReceiptOtherChargeDetail;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceInvoice;
use Modules\Finance\app\Models\FinanceOtherCharge;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\DataTables;

class FinanceCustomerReceiptController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-customer_receipt-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-customer_receipt-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-customer_receipt-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-customer_receipt-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-customer_receipt-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-customer_receipt-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceCustomerReceipt::with('details.invoice', 'other_charges.otherCharge', 'customer.gl_account', 'bank', 'bankAccount', 'branch');
                return DataTables::of($data)
                    ->addIndexColumn()
                    // ->addColumn('branch', function ($data) {
                    //     return $data->branch->name ?? '';
                    // })
                    ->addColumn('payment_method', function ($data) {
                        return ucwords(str_replace('_', ' ', $data->payment_method));
                    })
                    ->addColumn('bank_account', function ($data) {
                        return $data->bankAccount->account_name ?? '-';
                    })
                    ->addColumn('gl_account', function ($data) {
                        return $data->customer->gl_account->name ?? '';
                    })
                    ->addColumn('customer', function ($data) {
                        return $data->customer->name ?? '';
                    })
                    ->addColumn('approved_by', function ($data) {
                        if ($data->approve_status === 1) {
                            return $data->approved_user->name ?? '';
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_user->name ?? '';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('approved_date', function ($data) {
                        if ($data->approve_status === 1) {
                            return $data->approved_at;
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_at;
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('status', function ($item) {
                        if ($item->approve_status === null) {
                            return '<span class="badge bg-warning">Pending</span>';
                        } elseif ($item->approve_status === 1) {
                            return '<span class="badge bg-success">Approved</span>';
                        } elseif ($item->approve_status === 0) {
                            return '<span class="badge bg-danger">Rejected</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-customer_receipt-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-customer_receipt-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-customer_receipt-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.customer_receipt.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-customer_receipt-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-customer_receipt-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $banks = Bank::whereHas('bank_accounts')->get();
            $bank_accounts = BankAccount::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            $customers = FinanceCustomer::all();
            $receipt_no = FinanceCustomerReceipt::generateReceiptNo();
            $otherCharges = FinanceOtherCharge::all();
            return view('finance::customer_receipt', compact('branches', 'banks', 'bank_accounts', 'gls', 'customers', 'receipt_no', 'otherCharges'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('finance::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CustomerReceiptRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no =  FinanceGlTransaction::maxReferenceNo() + 1;

            $customer_receipt = new FinanceCustomerReceipt();
            $customer_receipt->branch_id = $request->branch_id ?? Auth::user()->branch_id;
            $customer_receipt->receipt_no = $request->receipt_no;
            $customer_receipt->date = $request->date;
            $customer_receipt->customer_id = $request->customer_id;
            $customer_receipt->payment_method = $request->payment_method;
            $customer_receipt->bank_id = $request->bank_id;
            $customer_receipt->bank_account_id = $request->bank_account_id;
            $customer_receipt->gl_id = $request->gl_id;
            $customer_receipt->outstanding_amount = $request->total_outstanding;
            $customer_receipt->invoice_paid_amount = $request->total_invoice_paid;
            $customer_receipt->paid_amount = $request->total_paid;
            $customer_receipt->balance_amount = $request->total_balance;
            $customer_receipt->other_charges_amount = $request->total_other_charges;
            $customer_receipt->description = $request->description;
            $customer_receipt->ref_no = $ref_no;
            $customer_receipt->created_by = Auth::user()->id;
            $customer_receipt->save();

            if (!$request->invoice_id) {
                DB::rollBack();
                return response()->json(['message' => 'Please select at least one Invoice', 'status' => false], 500);
            }

            foreach ($request->invoice_id as $key => $invoice) {
                $customer_receipt_detail = new FinanceCustomerReceiptDetail();
                $customer_receipt_detail->receipt_id = $customer_receipt->id;
                $customer_receipt_detail->invoice_id = $invoice;
                $customer_receipt_detail->due_amount = $request->due_amount[$key];
                $customer_receipt_detail->paid_amount = $request->paid_amount[$key];
                $customer_receipt_detail->balance_amount = $request->balance_amount[$key];
                $customer_receipt_detail->save();
            }

            $glArray = [];
            foreach ($request->other_charges as $key => $other_charge) {
                if ($other_charge && $request->charges_amount[$key]) {
                    $customer_receipt_other_charge_detail = new FinanceCutomerReceiptOtherChargeDetail();
                    $customer_receipt_other_charge_detail->receipt_id = $customer_receipt->id;
                    $customer_receipt_other_charge_detail->other_charge_id = $other_charge;
                    $customer_receipt_other_charge_detail->amount = $request->charges_amount[$key];
                    $customer_receipt_other_charge_detail->save();

                    $other_charge_gl = $customer_receipt_other_charge_detail->otherCharge->gl_id;

                    $glArray[] = [
                        [
                            'gl_account_id' => $other_charge_gl,
                            'transaction_type' => 'CR',
                            'amount' => $request->charges_amount[$key],
                        ]
                    ];
                }
            }

            $glArray[] = [
                [
                    'gl_account_id' => $customer_receipt->customer->gl_id,
                    'transaction_type' => 'CR',
                    'amount' => $request->total_invoice_paid,
                ],
                [
                    'gl_account_id' => $request->gl_id,
                    'transaction_type' => 'DR',
                    'amount' => $request->total_paid,
                ]
            ];

            foreach ($glArray as $glGroup) {
                foreach ($glGroup as $gl) {
                    $gl_transaction = $this->storeGlTransaction(
                        $gl['gl_account_id'],
                        null,
                        $customer_receipt->ref_no,
                        $customer_receipt->description,
                        $gl['transaction_type'],
                        'CUR',
                        $gl['amount'],
                        ''
                    );

                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                    /* Start Inter Bank Transaction */
                    $from_branch = null;
                    $to_branch = null;
                    $description = $customer_receipt->description;
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = $gl['transaction_type'];
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $customer_receipt->ref_no, $description, 'CURIT', $gl['amount']);

                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* End Inter Bank Transaction */
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Created Customer Receipt', 'status' => true]);
        } catch (\Throwable $e) {
            dd($e);
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('finance::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('finance::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CustomerReceiptRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $customer_receipt = FinanceCustomerReceipt::find($id);
            $customer_receipt->update([
                'date' => $request->date,
                'customer_id' => $request->customer_id,
                'payment_method' => $request->payment_method,
                'bank_id' => $request->bank_id,
                'bank_account_id' => $request->bank_account_id,
                'gl_id' => $request->gl_id,
                'outstanding_amount' => $request->total_outstanding,
                'invoice_paid_amount' => $request->total_invoice_paid,
                'paid_amount' => $request->total_paid,
                'balance_amount' => $request->total_balance,
                'other_charges_amount' => $request->total_other_charges,
                'description' => $request->description,
                'updated_by' => Auth::user()->id,
            ]);

            if (!$request->invoice_id) {
                DB::rollBack();
                return response()->json(['message' => 'Please select at least one Invoice', 'status' => false], 500);
            }
            $customer_receipt_detail = $customer_receipt->details()->delete();

            foreach ($request->invoice_id as $key => $invoice) {
                $customer_receipt_detail = new FinanceCustomerReceiptDetail();
                $customer_receipt_detail->receipt_id = $customer_receipt->id;
                $customer_receipt_detail->invoice_id = $invoice;
                $customer_receipt_detail->due_amount = $request->due_amount[$key];
                $customer_receipt_detail->paid_amount = $request->paid_amount[$key];
                $customer_receipt_detail->balance_amount = $request->balance_amount[$key];
                $customer_receipt_detail->save();
            }

            $customer_receipt_other_charge_detail = $customer_receipt->other_charges()->delete();

            $glArray = [];
            foreach ($request->other_charges as $key => $other_charge) {
                if ($other_charge && $request->charges_amount[$key]) {   
                    $customer_receipt_other_charge_detail = new FinanceCutomerReceiptOtherChargeDetail();
                    $customer_receipt_other_charge_detail->receipt_id = $customer_receipt->id;
                    $customer_receipt_other_charge_detail->other_charge_id = $other_charge;
                    $customer_receipt_other_charge_detail->amount = $request->charges_amount[$key];
                    $customer_receipt_other_charge_detail->save();

                    $other_charge_gl = $customer_receipt_other_charge_detail->otherCharge->gl_id;

                    $glArray[] = [
                        [
                            'gl_account_id' => $other_charge_gl,
                            'transaction_type' => 'CR',
                            'amount' => $request->charges_amount[$key],
                        ]
                    ];
                }
            }

            $gl_transaction = $this->deleteGlTransaction($customer_receipt->ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $glArray[] = [
                [
                    'gl_account_id' => $customer_receipt->customer->gl_id,
                    'transaction_type' => 'CR',
                    'amount' => $request->total_invoice_paid,
                ],
                [
                    'gl_account_id' => $request->gl_id,
                    'transaction_type' => 'DR',
                    'amount' => $request->total_paid,
                ]
            ];

            foreach ($glArray as $glGroup) {
                foreach ($glGroup as $gl) {
                    $gl_transaction = $this->storeGlTransaction(
                        $gl['gl_account_id'],
                        null,
                        $customer_receipt->ref_no,
                        $customer_receipt->description,
                        $gl['transaction_type'],
                        'CUR',
                        $gl['amount'],
                        ''
                    );

                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                    /* Start Inter Bank Transaction */
                    $from_branch = null;
                    $to_branch = null;
                    $description = $customer_receipt->description;
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = $gl['transaction_type'];
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $customer_receipt->ref_no, $description, 'CURIT', $gl['amount']);

                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* End Inter Bank Transaction */
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Customer Receipt', 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $customer_receipt = FinanceCustomerReceipt::find($id);
            $customer_receipt->deleted_by = Auth::user()->id;
            $customer_receipt->save();
            $customer_receipt->details()->delete();
            $customer_receipt->delete();

            $this->deleteGlTransaction($customer_receipt->ref_no);

            if ($customer_receipt) {
                return response()->json(['message' => 'Successfully Deleted Customer Receipt', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve(Request $request, $id)
    {
        try {
            $customer_receipt = FinanceCustomerReceipt::find($id);
            $customer_receipt->approve_status = 1;
            $customer_receipt->approve_comment = $request->reason;
            $customer_receipt->approved_by = Auth::user()->id;
            $customer_receipt->approved_at = now();
            $customer_receipt->save();

            foreach ($customer_receipt->details as $detail) {
                $invoice = $detail->invoice;
                $invoice->paid_status = $detail->balance_amount > 0 ? 'pending' : 'paid';
                $invoice->paid_amount = $invoice->paid_amount + $detail->paid_amount;
                $invoice->save();
            }

            $this->approveOrRejectGlTransaction($customer_receipt->ref_no, 1);

            return response()->json(['message' => 'Successfully Approved Customer Receipt', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        try {
            $customer_receipt = FinanceCustomerReceipt::find($id);
            $customer_receipt->approve_status = 0;
            $customer_receipt->approve_comment = $request->reason;
            $customer_receipt->rejected_by = Auth::user()->id;
            $customer_receipt->rejected_at = now();
            $customer_receipt->save();

            $this->approveOrRejectGlTransaction($customer_receipt->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Customer Receipt', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
