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
use Modules\Admin\app\Models\ChequeBookRegistry;
use Modules\Finance\app\Http\Requests\OtherPaymentRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceOtherPayment;
use Modules\Finance\app\Models\FinanceOtherPaymentDetail;
use Modules\Finance\app\Models\FinanceOtherPaymentHeader;
use Modules\Finance\app\Traits\FinanceGLMappingTrait;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use stdClass;
use Yajra\DataTables\DataTables;

class FinanceOtherPaymentsController extends Controller
{
    use FinanceGlTransactionTrait, FinanceGLMappingTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-other_payment-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-other_payment-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-other_payment-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-other_payment-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-other_payment-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-other_payment-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceOtherPaymentHeader::with('other_payment_details', 'other_payment_details.gl_account', 'bank', 'bank_account', 'from_branch', 'cheque');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($data) {
                        return $data->from_branch->name ?? '';
                    })
                    ->addColumn('bank', function ($data) {
                        return $data->bank->bank_name ?? '';
                    })
                    ->addColumn('bank_account', function ($data) {
                        return $data->bank_account->account_name ?? '';
                    })
                    ->addColumn('payment_method', function ($data) {
                        if($data->payment_method == 1){
                            return 'Cash';
                        }elseif($data->payment_method == 2){
                            return 'Fund Transfer';
                        }elseif($data->payment_method == 3){
                            return 'Cheque';
                        }else{
                            return '';
                        }
                    })
                    ->addColumn('approved_by', function ($data) {
                        if ($data->approve_status === 1) {
                            return $data->approved_user->name ?? '';
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_user->name ?? '';
                        } elseif ($data->approve_status === 2) {
                            return $data->return->returned_user->name ?? '';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('approved_date', function ($data) {
                        if ($data->approve_status === 1) {
                            return $data->approved_date;
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_date;
                        } elseif ($data->approve_status === 2) {
                            return $data->return->created_at ?? '';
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
                        } elseif ($item->approve_status === 2) {
                            return '<span class="badge bg-danger">Returned</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-other_payment-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-other_payment-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-other_payment-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.other_payment.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-other_payment-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-other_payment-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $voucher_no = FinanceOtherPaymentHeader::generateVoucherNo();
            $banks = Bank::whereHas('bank_accounts')->get();
            $bank_accounts = BankAccount::all();
            $gls = $this->getGlMapping('otherPayment', 'otherPaymentGls');
            $cheques = ChequeBookRegistry::all();
            return view('finance::other_payment', compact('branches', 'banks', 'bank_accounts', 'gls', 'cheques', 'voucher_no'));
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
    public function store(OtherPaymentRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no =  FinanceGlTransaction::maxReferenceNo() + 1;

            $other_payment_header = new FinanceOtherPaymentHeader();
            $other_payment_header->voucher_no = $request->voucher_no;
            $other_payment_header->from_branch_id = $request->from_branch_id ?? Auth::user()->branch_id;
            $other_payment_header->bank_id = $request->bank_id;
            $other_payment_header->bank_account_id = $request->bank_account_id;
            $other_payment_header->payment_method = $request->payment_method;
            $other_payment_header->cheque_id = $request->cheque_id;
            $other_payment_header->amount = 0;
            $other_payment_header->cheque_print_name = $request->cheque_print_name;
            $other_payment_header->fund_transfer_to = $request->fund_transfer_to;
            $other_payment_header->is_cash_cheque_print = $request->is_cash_cheque_print ?? 0;
            $other_payment_header->is_print_ac_payee = $request->is_print_ac_payee ?? 0;
            $other_payment_header->is_print_only_voucher = $request->is_print_only_voucher ?? 0;
            $other_payment_header->ref_no = $ref_no;
            $other_payment_header->description = $request->description;
            $other_payment_header->created_by = Auth::user()->id;
            $other_payment_header->created_date = now()->format('Y-m-d H:i:s');
            $other_payment_header->save();

            $total_amount = 0;
            foreach ($request->gl_id as $key => $gl_id) {
                $total_amount += $request->amount[$key];

                $other_payment_details = new FinanceOtherPaymentDetail();
                $other_payment_details->other_payment_header_id = $other_payment_header->id;
                $other_payment_details->to_branch_id = $request->to_branch_id[$key];
                $other_payment_details->gl_id = $gl_id;
                $other_payment_details->amount = $request->amount[$key];
                $other_payment_details->reference = $request->reference[$key];
                $other_payment_details->save();

                $gl_transaction = $this->storeGlTransaction(
                    $gl_id,
                    $request->to_branch_id[$key],
                    $ref_no,
                    $other_payment_header->description,
                    'DR',
                    'OTP',
                    $request->amount[$key],
                    $other_payment_header->cheque->cheque_no ?? ''
                );

                /* Inter Bank Transaction */
                $from_branch = $other_payment_header->from_branch_id;
                $to_branch = $request->to_branch_id[$key];
                $description = $other_payment_header->description;
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = 'DR';
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'OTPIT', $request->amount[$key]);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
            }

            if (!$other_payment_header->bank_account->branch_id) {
                return response()->json(['message' => 'No Branch Assigned to Bank Account', 'status' => false], 500);
            }

            $other_payment_header->amount = $total_amount;
            $other_payment_header->save();

            $gl_transaction = $this->storeGlTransaction(
                $other_payment_header->bank_account->gl_id,
                $other_payment_header->from_branch_id,
                $ref_no,
                $other_payment_header->description,
                'CR',
                'OTP',
                $total_amount,
                $other_payment_header->cheque->cheque_no ?? ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Created Other Payment', 'status' => true]);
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
    public function update(OtherPaymentRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $other_payment_header = FinanceOtherPaymentHeader::find($id);
            $other_payment_header->update([
                'bank_id' => $request->bank_id,
                'bank_account_id' => $request->bank_account_id,
                'payment_method' => $request->payment_method,
                'cheque_id' => $request->cheque_id,
                'amount' => $request->amount,
                'cheque_print_name' => $request->cheque_print_name,
                'fund_transfer_to' => $request->fund_transfer_to,
                'is_cash_cheque_print' => $request->is_cash_cheque_print ?? 0,
                'is_print_ac_payee' => $request->is_print_ac_payee ?? 0,
                'is_print_only_voucher' => $request->is_print_only_voucher ?? 0,
                'description' => $request->description,
                'updated_by' => Auth::user()->id,
                'updated_date' => now()->format('Y-m-d H:i:s'),
            ]);

            $ref_no = $other_payment_header->ref_no;
            $other_payment_detail = FinanceOtherPaymentDetail::where('other_payment_header_id', $other_payment_header->id)->delete();
            $gl_transaction = $this->deleteGlTransaction($ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $data = [];
            $total_amount = 0;
            foreach ($request->gl_id as $key => $gl_id) {
                $total_amount += $request->amount[$key];
                $other_payment_details = new FinanceOtherPaymentDetail();
                $other_payment_details->other_payment_header_id = $other_payment_header->id;
                $other_payment_details->to_branch_id = $request->to_branch_id[$key];
                $other_payment_details->gl_id = $gl_id;
                $other_payment_details->amount = $request->amount[$key];
                $other_payment_details->reference = $request->reference[$key];
                $other_payment_details->save();

                $gl_transaction = $this->storeGlTransaction(
                    $gl_id,
                    $request->to_branch_id[$key],
                    $ref_no,
                    $other_payment_header->description,
                    'DR',
                    'OTP',
                    $request->amount[$key],
                    $other_payment_header->cheque->cheque_no ?? ''
                );

                /* Inter Bank Transaction */
                $from_branch = $other_payment_header->from_branch_id;
                $to_branch = $request->to_branch_id[$key];
                $description = $other_payment_header->description;
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = 'DR';
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'OTPIT', $request->amount[$key]);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
            }

            $other_payment_header->total_amount = $total_amount;
            $other_payment_header->save();

            $gl_transaction = $this->storeGlTransaction(
                $other_payment_header->bank_account->gl_id,
                $other_payment_header->from_branch_id,
                $ref_no,
                $other_payment_header->description,
                'CR',
                'OTP',
                $total_amount,
                $other_payment_header->cheque->cheque_no ?? ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }
            DB::commit();
            return response()->json(['message' => 'Successfully Updated Other Payment', 'status' => true]);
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
            $other_payment_header = FinanceOtherPaymentHeader::find($id);

            $other_payment_detail = FinanceOtherPaymentDetail::where('other_payment_header_id', $other_payment_header->id)->delete();

            $other_payment_header->deleted_by = Auth::user()->id;
            $other_payment_header->save();
            $other_payment_header->delete();

            $this->deleteGlTransaction($other_payment_header->ref_no);

            if ($other_payment_header) {
                return response()->json(['message' => 'Successfully Deleted Other Payment', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve($id)
    {
        try {
            $other_payment_header = FinanceOtherPaymentHeader::find($id);
            $other_payment_header->approve_status = 1;
            $other_payment_header->approved_by = Auth::user()->id;
            $other_payment_header->approved_date = now();
            $other_payment_header->save();

            $this->approveOrRejectGlTransaction($other_payment_header->ref_no, 1);

            return response()->json(['message' => 'Successfully Approved Other Payment', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject($id)
    {
        try {
            $other_payment_header = FinanceOtherPaymentHeader::find($id);
            $other_payment_header->approve_status = 0;
            $other_payment_header->rejected_by = Auth::user()->id;
            $other_payment_header->rejected_date = now();
            $other_payment_header->save();

            $this->approveOrRejectGlTransaction($other_payment_header->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Other Payment', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
