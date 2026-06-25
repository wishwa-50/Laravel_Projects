<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Http\Requests\PaymentReturnRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceOtherPayment;
use Modules\Finance\app\Models\FinanceOtherPaymentHeader;
use Modules\Finance\app\Models\FinancePaymentReturn;
use Modules\Finance\app\Models\FinanceSupplierAdvancePayment;
use Modules\Finance\app\Models\FinanceSupplierPayment;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\Finance\app\Traits\FinanceProductStockTrait;
use Yajra\DataTables\DataTables;

class FinancePaymentReturnController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-payment_return-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-payment_return-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-payment_return-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-payment_return-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $otherPayments = FinanceOtherPaymentHeader::with(['other_payment_details', 'bank', 'bank_account', 'branch'])
                    ->select(
                        'finance_other_payment_headers.id',
                        'from_branch_id as branch_id',
                        'bank_id',
                        // 'gl_accounts.id as gl_id',
                        // 'gl_accounts.name as gl_name',
                        'finance_other_payment_headers.amount',
                        'voucher_no',
                        'ref_no',
                        'description',
                        DB::raw("'Other payment' as type"),
                        'approve_status',
                    )
                    ->join('finance_other_payment_details as other_payment_details', 'finance_other_payment_headers.id', '=', 'other_payment_details.other_payment_header_id')
                    ->join('finance_charts_of_accounts as gl_accounts', 'other_payment_details.gl_id', '=', 'gl_accounts.id')
                    ->groupBy('finance_other_payment_headers.id', 'from_branch_id', 'bank_id', 'finance_other_payment_headers.amount', 'voucher_no', 'ref_no', 'description', 'approve_status')
                    ->whereIn('approve_status', [1, 2]);

                $supplierPayments = FinanceSupplierPayment::with(['bank', 'branch', 'supplier.gl_account'])
                    ->select(
                        'finance_supplier_payments.id',
                        'branch_id',
                        'bank_id',
                        // 'suppliers.gl_id as gl_id',
                        // 'gl_accounts.name as gl_name',
                        'finance_supplier_payments.paid_amount as amount',
                        'voucher_no',
                        'ref_no',
                        'description',
                        DB::raw("'Supplier payment' as type"),
                        'approve_status'
                    )
                    ->join('finance_suppliers as suppliers', 'finance_supplier_payments.supplier_id', '=', 'suppliers.id')
                    ->join('finance_charts_of_accounts as gl_accounts', 'suppliers.gl_id', '=', 'gl_accounts.id')
                    ->whereIn('approve_status', [1, 2]);

                $advancePayments = FinanceSupplierAdvancePayment::with(['bank', 'branch', 'supplier.gl_account'])
                    ->select(
                        'finance_advance_payment.id',
                        'branch_id',
                        'bank_id',
                        // 'suppliers.gl_id as gl_id',
                        // 'gl_accounts.name as gl_name',
                        'finance_advance_payment.amount',
                        'voucher_no',
                        'ref_no',
                        'description',
                        DB::raw("'Advance payment' as type"),
                        'approve_status'
                    )
                    ->join('finance_suppliers as suppliers', 'finance_advance_payment.supplier_id', '=', 'suppliers.id')
                    ->join('finance_charts_of_accounts as gl_accounts', 'suppliers.gl_id', '=', 'gl_accounts.id')
                    ->whereIn('approve_status', [1, 2]);

                if ($request->bank_id) {
                    $otherPayments->where('bank_id', $request->bank_id);
                    $supplierPayments->where('bank_id', $request->bank_id);
                    $advancePayments->where('bank_id', $request->bank_id);
                }

                if ($request->branch_id) {
                    $otherPayments->where('from_branch_id', $request->branch_id);
                    $supplierPayments->where('branch_id', $request->branch_id);
                    $advancePayments->where('branch_id', $request->branch_id);
                }

                if ($request->gl_id) {
                    $otherPayments->where('gl_id', $request->gl_id);
                    $supplierPayments->where('suppliers.gl_id', $request->gl_id);
                    $advancePayments->where('suppliers.gl_id', $request->gl_id);
                }

                if ($request->payment_type == 1) {
                    $data = $otherPayments;
                } elseif ($request->payment_type == 2) {
                    $data = $supplierPayments;
                } elseif ($request->payment_type == 3) {
                    $data = $advancePayments;
                } else {
                    $data = $otherPayments->unionAll($supplierPayments)->unionAll($advancePayments);
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if ($data->approve_status === 1) {
                            if (auth()->user()->can('finance-finance-payment_return-view')) {
                                $buttons .= ' <button class="btn btn-outline-info btn-sm btn-return" data-ref_no=\'' . $data['ref_no'] . '\'>Return</button> ';
                            }
                        } else if ($data->approve_status === 2) {
                            $buttons .= ' <span class="badge bg-danger">Returned</span> ';
                        }
                        return $buttons;
                    })
                    ->addColumn('reason', function ($data) {
                        $input = '';
                        if ($data->approve_status === 1) {
                            $input .= ' <input class="form-control input-reason" data-ref_no=\'' . $data['ref_no'] . '\'>';
                        } else if ($data->approve_status === 2) {
                            $reason = FinancePaymentReturn::where('reference_no', $data['ref_no'])->first()->reason;
                            $input .= ' <p><small>'. $reason . '</small></p>';
                        }
                        return $input;
                    })
                    ->rawColumns(['action', 'reason'])
                    ->make(true);
            }
            $branches = Branch::all();
            $banks = Bank::all();
            $bank_accounts = BankAccount::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            return view('finance::payment_return', compact('branches', 'banks', 'gls', 'bank_accounts'));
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
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $type = FinanceGlTransaction::where('reference_no', $request->ref_no)->first()->transaction_category;
        $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
        DB::beginTransaction();
        try {
            $payment_return = new FinancePaymentReturn();
            $payment_return->branch_id = Auth::user()->branch_id;
            $payment_return->bank_id = $request->bank_id;
            $payment_return->gl_id = $request->gl_id;
            $payment_return->type = $type;
            $payment_return->reference_no = $request->ref_no;
            $payment_return->ref_no = $ref_no;
            $payment_return->reason = $request->reason;
            $payment_return->amount = $request->amount;
            $payment_return->return_date = now();
            $payment_return->created_by = Auth::user()->id;
            $payment_return->save();

            $paymentReturn = $this->paymentReturn($type, $request->ref_no, $ref_no);
            if ($paymentReturn['status'] == true) {
                DB::commit();
                return response()->json(['message' => 'Successfully Created Payment Return', 'status' => true]);
            } else {
                DB::rollBack();
                return response()->json(['message' => $paymentReturn['message'], 'status' => false], 500);
            }
        } catch (\Throwable $e) {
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
    public function update(PaymentReturnRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $payment_return = FinancePaymentReturn::find($id);
            $payment_return->update([
                'bank_id' => $request->bank_id,
                'bank_account_id' => $request->bank_account_id,
                'from_date' => $request->from_date,
                'to_date' => $request->to_date,
                'system_bank_balance' => $request->system_bank_balance,
                'statement_balance' => $request->statement_balance,
                'difference' => $request->difference,
                'updated_by' => Auth::user()->id,
            ]);
            DB::commit();
            return response()->json(['message' => 'Successfully Updated Payment Return', 'status' => true]);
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
            $payment_return = FinancePaymentReturn::find($id);
            $payment_return->deleted_by = Auth::user()->id;
            $payment_return->save();
            $payment_return->delete();
            if ($payment_return) {
                return response()->json(['message' => 'Successfully Deleted Payment Return', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function paymentReturn($type, $ref_no, $new_ref_no)
    {
        DB::beginTransaction();
        try {
            if ($type == 'OTP') {
                $other_payments = FinanceOtherPaymentHeader::where('ref_no', $ref_no)->first();
                $other_payments->approve_status = 2;
                $other_payments->save();
            } else if ($type == 'SPP') {
                $supplier_payment = FinanceSupplierPayment::where('ref_no', $ref_no)->first();
                $supplier_payment->approve_status = 2;
                $supplier_payment->save();
            } else if ($type == 'SAP') {
                $advance_payment = FinanceSupplierAdvancePayment::where('ref_no', $ref_no)->first();
                $advance_payment->approve_status = 2;
                $advance_payment->save();
            }

            $gl_transaction = $this->returnGlTransaction($ref_no, $new_ref_no);
            $gl_transaction = $this->approveOrRejectGlTransaction($new_ref_no, 1);

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            DB::commit();
            return ['status' => true];
        } catch (\Throwable $th) {
            DB::rollBack();
            return ['message' => $th->getMessage(), 'status' => false];
        }
    }

    public function getBankAccountsByBank($id)
    {
        return Bank::findOrFail($id)->bank_accounts;
    }

    public function getBankBalance($id)
    {
        return 0;
    }
}
