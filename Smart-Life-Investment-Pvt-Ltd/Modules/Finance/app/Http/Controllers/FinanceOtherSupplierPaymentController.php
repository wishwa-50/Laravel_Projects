<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Http\Requests\OtherSupplierPaymentRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceOtherSupplierPayment;
use Modules\Finance\app\Models\FinanceOtherSupplierPaymentDetail;
use Modules\Finance\app\Models\FinanceScheduledPayment;
use Modules\Finance\app\Models\FinanceScheduledPaymentDetail;
use Modules\Finance\app\Models\FinanceSupplier;
use Modules\Finance\app\Traits\FinanceGLMappingTrait;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\DataTables;

class FinanceOtherSupplierPaymentController extends Controller
{
    use FinanceGlTransactionTrait, FinanceGLMappingTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-other_supplier_payment-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-other_supplier_payment-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-other_supplier_payment-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-other_supplier_payment-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-other_supplier_payment-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-other_supplier_payment-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceOtherSupplierPayment::with('details', 'details.debit_gl', 'from_branch');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($data) {
                        return $data->from_branch->name ?? '';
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
                        if (auth()->user()->can('finance-finance-other_supplier_payment-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-other_supplier_payment-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-other_supplier_payment-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.other_supplier_payment.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-other_supplier_payment-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-other_supplier_payment-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $suppliers = FinanceSupplier::where('type', 'other')->get();
            $branches = Branch::all();
            $banks = Bank::whereHas('bank_accounts')->get();
            $gls = $this->getGlMapping('otherSupplierPayment', 'otherSupplierPaymentGls');
            $voucher_no = FinanceOtherSupplierPayment::generateVoucherNo();
            return view('finance::other_supplier_payment', compact('branches', 'gls', 'banks', 'suppliers', 'voucher_no'));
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
    public function store(OtherSupplierPaymentRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;

            $other_supplier_payment = new FinanceOtherSupplierPayment();
            $other_supplier_payment->from_branch_id = Auth::user()->branch_id;
            $other_supplier_payment->voucher_no = $request->voucher_no;
            $other_supplier_payment->supplier_id = $request->supplier_id;
            $other_supplier_payment->payment_date = $request->payment_date ?? now();
            $other_supplier_payment->payment_method = $request->payment_method;
            $other_supplier_payment->bank_id = $request->bank_id;
            $other_supplier_payment->bank_account_id = $request->bank_account_id;
            $other_supplier_payment->cheque_id = $request->cheque_id;
            $other_supplier_payment->amount = $request->payment_amount;
            $other_supplier_payment->fund_transfer_to = $request->fund_transfer_to;
            $other_supplier_payment->cheque_print_name = $request->cheque_print_name;
            $other_supplier_payment->is_cash_cheque_print = $request->is_cash_cheque_print;
            $other_supplier_payment->is_print_ac_payee = $request->is_print_ac_payee;
            $other_supplier_payment->is_print_only_voucher = $request->is_print_only_voucher;
            $other_supplier_payment->is_print_voucher = $request->is_print_voucher;
            $other_supplier_payment->credit_gl_id = $request->gl_id;
            $other_supplier_payment->description = $request->description;
            $other_supplier_payment->ref_no = $ref_no;
            $other_supplier_payment->created_by = Auth::user()->id;
            $other_supplier_payment->save();

            $total_amount = 0;
            foreach ($request->debit_gl_id as $key => $debit_gl_id) {
                $total_amount += $request->amount[$key];

                $other_supplier_payment_details = new FinanceOtherSupplierPaymentDetail();
                $other_supplier_payment_details->other_supplier_payment_id = $other_supplier_payment->id;
                $other_supplier_payment_details->to_branch_id = $request->to_branch_id[$key];
                $other_supplier_payment_details->amount = $request->amount[$key];
                $other_supplier_payment_details->debit_gl_id = $debit_gl_id;
                $other_supplier_payment_details->reference = $request->reference[$key];
                $other_supplier_payment_details->save();


                $gl_transaction = $this->storeGlTransaction(
                    $debit_gl_id,
                    $request->to_branch_id[$key],
                    $ref_no,
                    $request->description,
                    'DR',
                    'OSP',
                    $request->amount[$key],
                    $other_supplier_payment->cheque->cheque_no ?? ''
                );

                /* Inter Bank Transaction */
                $from_branch = $other_supplier_payment->from_branch_id;
                $to_branch = $request->to_branch_id[$key];
                $description = $request->description;
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = 'DR';
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'OSPIT', $request->amount[$key]);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
            }

            $gl_transaction = $this->storeGlTransaction(
                $other_supplier_payment->credit_gl_id,
                $other_supplier_payment->from_branch_id,
                $ref_no,
                $other_supplier_payment->description,
                'CR',
                'OSP',
                $request->payment_amount,
                $other_supplier_payment->cheque->cheque_no ?? ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Created Other Supplier Payment', 'status' => true]);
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
    public function update(OtherSupplierPaymentRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $other_supplier_payment = FinanceOtherSupplierPayment::find($id);
            $other_supplier_payment->update([
                'supplier_id' => $request->supplier_id,
                'payment_date' => $request->payment_date,
                'payment_method' => $request->payment_method,
                'bank_id' => $request->bank_id,
                'bank_account_id' => $request->bank_account_id,
                'cheque_id' => $request->cheque_id,
                'amount' => $request->payment_amount,
                'fund_transfer_to' => $request->fund_transfer_to,
                'cheque_print_name' => $request->cheque_print_name,
                'is_cash_cheque_print' => $request->is_cash_cheque_print,
                'is_print_ac_payee' => $request->is_print_ac_payee,
                'is_print_only_voucher' => $request->is_print_only_voucher,
                'is_print_voucher' => $request->is_print_voucher,
                'credit_gl_id' => $request->gl_id,
                'description' => $request->description,
                'updated_by' => Auth::user()->id,
            ]);

            $ref_no = $other_supplier_payment->ref_no;
            FinanceOtherSupplierPaymentDetail::where('other_supplier_payment_id', $other_supplier_payment->id)->delete();
            $gl_transaction = $this->deleteGlTransaction($ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $total_amount = 0;
            foreach ($request->debit_gl_id as $key => $debit_gl_id) {
                $total_amount += $request->amount[$key];
                $other_supplier_payment_details = new FinanceOtherSupplierPaymentDetail();
                $other_supplier_payment_details->other_supplier_payment_id = $other_supplier_payment->id;
                $other_supplier_payment_details->to_branch_id = $request->to_branch_id[$key];
                $other_supplier_payment_details->debit_gl_id = $debit_gl_id;
                $other_supplier_payment_details->amount = $request->amount[$key];
                $other_supplier_payment_details->reference = $request->reference[$key];
                $other_supplier_payment_details->save();

                $gl_transaction = $this->storeGlTransaction(
                    $debit_gl_id,
                    $request->to_branch_id[$key],
                    $ref_no,
                    $other_supplier_payment->description,
                    'DR',
                    'OSP',
                    $request->amount[$key],
                    $other_supplier_payment->cheque->cheque_no ?? ''
                );

                /* Inter Bank Transaction */
                $from_branch = $other_supplier_payment->from_branch_id;
                $to_branch = $request->to_branch_id[$key];
                $description = $other_supplier_payment->description;
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = 'DR';
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'OSPIT', $request->amount[$key]);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
            }

            $gl_transaction = $this->storeGlTransaction(
                $other_supplier_payment->bank_account->gl_id,
                $other_supplier_payment->from_branch_id,
                $ref_no,
                $other_supplier_payment->description,
                'CR',
                'OSP',
                $request->payment_amount,
                $other_supplier_payment->cheque->cheque_no ?? ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }
            DB::commit();
            return response()->json(['message' => 'Successfully Updated Other Supplier Payment', 'status' => true]);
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
            $other_supplier_payment = FinanceOtherSupplierPayment::find($id);

            FinanceOtherSupplierPaymentDetail::where('other_supplier_payment_id', $other_supplier_payment->id)->delete();

            $other_supplier_payment->deleted_by = Auth::user()->id;
            $other_supplier_payment->save();
            $other_supplier_payment->delete();

            $this->deleteGlTransaction($other_supplier_payment->ref_no);

            if ($other_supplier_payment) {
                return response()->json(['message' => 'Successfully Deleted Other Supplier Payment', 'status' => true], 200);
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
            $other_supplier_payment = FinanceOtherSupplierPayment::find($id);
            $other_supplier_payment->approve_status = 1;
            $other_supplier_payment->approve_comment = $request->reason;
            $other_supplier_payment->approved_by = Auth::user()->id;
            $other_supplier_payment->approved_at = now();
            $other_supplier_payment->save();

            $this->approveOrRejectGlTransaction($other_supplier_payment->ref_no, 1);

            return response()->json(['message' => 'Successfully Approved Other Supplier Payment', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        try {
            $other_supplier_payment = FinanceOtherSupplierPayment::find($id);
            $other_supplier_payment->approve_status = 0;
            $other_supplier_payment->approve_comment = $request->reason;
            $other_supplier_payment->rejected_by = Auth::user()->id;
            $other_supplier_payment->rejected_at = now();
            $other_supplier_payment->save();

            $this->approveOrRejectGlTransaction($other_supplier_payment->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Other Supplier Payment', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
