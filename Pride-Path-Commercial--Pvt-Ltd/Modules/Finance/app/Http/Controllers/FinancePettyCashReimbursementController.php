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
use Modules\Finance\app\Http\Requests\FinancePettyCashReimbursementRequest;
use Modules\Finance\app\Http\Requests\PettyCashRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceOtherPayment;
use Modules\Finance\app\Models\FinancePettyCash;
use Modules\Finance\app\Models\FinancePettyCashHeader;
use Modules\Finance\app\Models\FinancePettyCashPayment;
use Modules\Finance\app\Models\FinancePettyCashReimbursementDetail;
use Modules\Finance\app\Models\FinancePettyCashReimbursementHeader;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\DataTables;

class FinancePettyCashReimbursementController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-petty_cash_reimbursement-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-petty_cash_reimbursement-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-petty_cash_reimbursement-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-petty_cash_reimbursement-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-petty_cash_reimbursement-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-petty_cash_reimbursement-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinancePettyCashReimbursementHeader::with('reimburse_details.petty_cash', 'payment');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('voucher_no', function ($data) {
                        return $data->reimburse_details->pluck('voucher_no')->implode(', ');
                    })
                    ->addColumn('created_by', function ($data) {
                        return $data->created_user->name ?? '';
                    })
                    ->addColumn('status', function ($data) {
                        if ($data->approve_status === null) {
                            return '<span class="badge bg-warning">Pending</span>';
                        } elseif ($data->approve_status) {
                            return '<span class="badge bg-success">Reimbersed</span>';
                        } elseif (!$data->approve_status) {
                            return '<span class="badge bg-danger">Rejected</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-petty_cash_reimbursement-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-petty_cash_reimbursement-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-petty_cash_reimbursement-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.petty_cash_reimbursement.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-petty_cash_reimbursement-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-petty_cash_reimbursement-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $petty_cash_accounts = FinanceChartOfAccount::where('name', 'LIKE', '%petty%')->get();
            $branch_id = Auth::user()->branch_id;
            $voucher_no = FinancePettyCashReimbursementHeader::voucherNo();
            $banks = Bank::whereHas('bank_accounts')->get();
            $bank_accounts = BankAccount::where('branch_id', Auth::user()->branch_id)->get();
            if (auth()->user()->hasRole('super_admin')) {
                $branches = Branch::all();
            } else {
                $branches = Branch::where('id', $branch_id)->get();
            }
            if (auth()->user()->hasRole('super_admin')) {
                $gls = FinanceChartOfAccount::whereNot('name', 'LIKE', '%petty cash%')->get();
            } else {
                $gls = FinanceChartOfAccount::where('show_to_branch', 1)->whereNot('name', 'LIKE', '%petty cash%')->get();
            }
            $cheques = ChequeBookRegistry::all();
            return view('finance::petty_cash_reimbursement', compact('banks', 'bank_accounts', 'branches', 'petty_cash_accounts', 'gls', 'voucher_no', 'cheques'));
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
    public function store(FinancePettyCashReimbursementRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $petty_cash_ids = $request->selectedPettyCash;
            $petty_cash = FinancePettyCashHeader::find($petty_cash_ids);

            if (!$petty_cash) {
                return response()->json(['message' => 'Select Atleast One Petty Cash', 'status' => false], 500);
            }

            $total_amount = $petty_cash->sum('total_amount');

            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;

            $petty_cash_reimburse_header = new FinancePettyCashReimbursementHeader();
            $petty_cash_reimburse_header->voucher_no = $request->voucher_no;
            $petty_cash_reimburse_header->from_branch_id = Auth::user()->branch_id;
            $petty_cash_reimburse_header->to_branch_id = $request->branch_id;
            $petty_cash_reimburse_header->bank_account_id = $request->bank_account_id;
            $petty_cash_reimburse_header->ref_no = $ref_no;
            $petty_cash_reimburse_header->description = $request->description;
            $petty_cash_reimburse_header->total_amount = $total_amount;
            $petty_cash_reimburse_header->created_by = Auth::user()->id;
            $petty_cash_reimburse_header->created_date = now()->format('Y-m-d H:i:s');
            $petty_cash_reimburse_header->save();

            foreach ($petty_cash as $item) {
                $petty_cash_reimburse_detail = new FinancePettyCashReimbursementDetail();
                $petty_cash_reimburse_detail->reimburse_header_id = $petty_cash_reimburse_header->id;
                $petty_cash_reimburse_detail->petty_cash_id = $item->id;
                $petty_cash_reimburse_detail->voucher_no = $item->voucher_no;
                $petty_cash_reimburse_detail->amount = $item->total_amount;
                $petty_cash_reimburse_detail->save();
            }

            $payment = new FinancePettyCashPayment();
            $payment->reimburse_header_id = $petty_cash_reimburse_header->id;
            $payment->voucher_no = $request->voucher_no;
            $payment->branch_id = $request->branch_id;
            $payment->bank_id = $request->bank_id;
            $payment->bank_account_id = $request->bank_account_id;
            $payment->gl_id = $petty_cash[0]->petty_cash_gl_id;
            $payment->payment_method = $request->payment_method;
            $payment->cheque_id = $request->cheque_id;
            $payment->amount = $total_amount;
            $payment->cheque_print_name = $request->cheque_print_name;
            $payment->fund_transfer_to = $request->fund_transfer_to;
            $payment->is_cash_cheque_print = $request->is_cash_cheque_print ?? 0;
            $payment->is_print_ac_payee = $request->is_print_ac_payee ?? 0;
            $payment->is_print_only_voucher = $request->is_print_only_voucher ?? 0;
            $payment->ref_no = $ref_no;
            $payment->description = $request->description;
            $payment->created_by = Auth::user()->id;
            $payment->created_date = now()->format('Y-m-d H:i:s');
            $payment->save();

            $gl_transaction = $this->storeGlTransaction(
                $petty_cash[0]->petty_cash_gl_id,
                $request->branch_id,
                $ref_no,
                $payment->description,
                'DR',
                'PTCRI',
                $total_amount,
                $payment->cheque->cheque_no ?? ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $gl_transaction = $this->storeGlTransaction(
                $petty_cash_reimburse_header->bank_account->gl_id,
                $petty_cash_reimburse_header->from_branch_id,
                $ref_no,
                $payment->description,
                'CR',
                'PTCRI',
                $total_amount,
                $payment->cheque->cheque_no ?? ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            /* Inter Bank Transaction */
            $from_branch = $petty_cash_reimburse_header->from_branch_id;
            $to_branch = $petty_cash_reimburse_header->to_branch_id;
            $description = $payment->description;
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'CR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'PTCRT', $total_amount);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }

            $this->approveOrRejectGlTransaction($ref_no, 1);

            DB::commit();
            return response()->json([
                'message' => 'Successfully Reimburse Petty Cash',
                'next' => true,
                'next_path' => route('finance.payment_voucher.print', ['ref_no' => $ref_no]),
                'next_process_name' => 'Voucher Print',
                'next_attribute' => 'target',
                'next_value' => '_blank',
                'status' => true
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            dd($e);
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
    public function update(FinancePettyCashReimbursementRequest $request, $id): \Illuminate\Http\JsonResponse 
    {
        DB::beginTransaction();
        try {
            $petty_cash_ids = $request->selectedPettyCash;
            $petty_cash = FinancePettyCashHeader::find($petty_cash_ids);

            if (!$petty_cash) {
                return response()->json(['message' => 'Select Atleast One Petty Cash', 'status' => false], 500);
            }

            $total_amount = $petty_cash->sum('total_amount');

            $petty_cash_reimburse = FinancePettyCashReimbursementHeader::find($id);
            $petty_cash_reimburse->update([
                'voucher_no' => $request->voucher_no,
                'from_branch_id' => Auth::user()->branch_id,
                'to_branch_id' => $request->branch_id,
                'bank_account_id' => $request->bank_account_id,
                'description' => $request->description,
                'total_amount' => $total_amount,
                'updated_by' => Auth::user()->id,
                'updated_date' => now()->format('Y-m-d H:i:s'),
            ]);

            FinancePettyCashReimbursementDetail::where('reimburse_header_id', $id)->delete();

            foreach ($petty_cash as $item) {
                $petty_cash_reimburse_detail = new FinancePettyCashReimbursementDetail();
                $petty_cash_reimburse_detail->reimburse_header_id = $petty_cash_reimburse->id;
                $petty_cash_reimburse_detail->petty_cash_id = $item->id;
                $petty_cash_reimburse_detail->voucher_no = $item->voucher_no;
                $petty_cash_reimburse_detail->amount = $item->total_amount;
                $petty_cash_reimburse_detail->save();
            }

            $payment = FinancePettyCashPayment::where('reimburse_header_id', $id)->first();
            $payment->update([
                'voucher_no' => $request->voucher_no,
                'branch_id' => $request->branch_id,
                'bank_id' => $request->bank_id,
                'bank_account_id' => $request->bank_account_id,
                'gl_id' => $petty_cash[0]->petty_cash_gl_id,
                'payment_method' => $request->payment_method,
                'cheque_id' => $request->cheque_id,
                'amount' => $total_amount,
                'cheque_print_name' => $request->cheque_print_name,
                'fund_transfer_to' => $request->fund_transfer_to,
                'is_cash_cheque_print' => $request->is_cash_cheque_print ?? 0,
                'is_print_ac_payee' => $request->is_print_ac_payee ?? 0,
                'is_print_only_voucher' => $request->is_print_only_voucher ?? 0,
                'description' => $request->description,
                'updated_by' => Auth::user()->id,
                'updated_date' => now()->format('Y-m-d H:i:s'),
                'approve_status' => NULL,
            ]);

            $gl_transaction = $this->deleteGlTransaction($petty_cash_reimburse->ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $gl_transaction = $this->storeGlTransaction(
                $petty_cash[0]->petty_cash_gl_id,
                $request->branch_id,
                $petty_cash_reimburse->ref_no,
                $payment->description,
                'DR',
                'PTCRI',
                $total_amount,
                $payment->cheque->cheque_no ?? ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $gl_transaction = $this->storeGlTransaction(
                $petty_cash_reimburse->bank_account->gl_id,
                $petty_cash_reimburse->from_branch_id,
                $petty_cash_reimburse->ref_no,
                $payment->description,
                'CR',
                'PTCRI',
                $total_amount,
                $payment->cheque->cheque_no ?? ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            /* Inter Bank Transaction */
            $from_branch = $petty_cash_reimburse->from_branch_id;
            $to_branch = $petty_cash_reimburse->to_branch_id;
            $description = $payment->description;
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'CR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $petty_cash_reimburse->ref_no, $description, 'PTCRT', $total_amount);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }

            DB::commit();
            return response()->json([
                'message' => 'Successfully Reimburse Petty Cash',
                'next' => true,
                'next_path' => route('finance.payment_voucher.print', ['ref_no' => $petty_cash_reimburse->ref_no]),
                'next_process_name' => 'Voucher Print',
                'next_attribute' => 'target',
                'next_value' => '_blank',
                'status' => true
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            dd($e);
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) 
    {
        try {
            $petty_cash_reimburse = FinancePettyCashReimbursementHeader::find($id);
            $petty_cash_reimburse->update([
                'deleted_by' => Auth::user()->id,
            ]);
            $petty_cash_reimburse->reimburse_details()->delete();
            $petty_cash_reimburse->delete();

            $gl_transaction = $this->deleteGlTransaction($petty_cash_reimburse->ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }
            return response()->json(['message' => 'Successfully Deleted', 'status' => true], 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    public function approve($id) 
    {
        try {
            $petty_cash_reimburse = FinancePettyCashReimbursementHeader::find($id);
            $petty_cash_reimburse->update([
                'approve_status' => 1,
                'approve_by' => Auth::user()->id,
                'approve_date' => now()->format('Y-m-d H:i:s'),
            ]);

            $petty_cash_ids = $petty_cash_reimburse->reimburse_details->pluck('petty_cash_id');
            $petty_cash = FinancePettyCashHeader::find($petty_cash_ids);
            foreach ($petty_cash as $item) {
                $item->update([
                    'is_remberse' => 1,
                    'remberse_by' => Auth::user()->id,
                    'remberse_date' => now(),
                ]);
            }

            $gl_transaction = $this->approveOrRejectGlTransaction($petty_cash_reimburse->ref_no, 1);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }
            return response()->json(['message' => 'Successfully Approved', 'status' => true], 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    public function reject($id) 
    {
        try {
            $petty_cash_reimburse = FinancePettyCashReimbursementHeader::find($id);
            $petty_cash_reimburse->update([
                'approve_status' => 0,
                'rejected_by' => Auth::user()->id,
                'rejected_date' => now()->format('Y-m-d H:i:s'),
            ]);

            $gl_transaction = $this->approveOrRejectGlTransaction($petty_cash_reimburse->ref_no, 0);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }
            return response()->json(['message' => 'Successfully Rejected', 'status' => true], 200);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    public function petty_cash(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinancePettyCashHeader::with('petty_cash_details.gl_account', 'from_branch', 'petty_cash')
                    ->where('is_remberse', 0)
                    ->where('approve_status', 1)
                    ->when($request->branch_id, function ($q) use ($request) {
                        $q->where('from_branch_id', $request->branch_id);
                    });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('check_box', function ($data) {
                        $checkBox = '';
                        $checkBox .= '<div class="form-check">';
                        $checkBox .= '<input class="form-check-input fs-15 checkAll" ';
                        $checkBox .= 'type="checkbox" "  value="' . $data->id . '" data-amount="' . $data->total_amount . '" name="selectedPettyCash[]" checked>';
                        $checkBox .= '</div>';
                        return $checkBox;
                    })
                    ->addColumn('petty_cash_account', function ($data) {
                        return $data->petty_cash->name ?? '';
                    })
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
                            return $data->approved_date;
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_date;
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('status', function ($item) {
                        if ($item->approve_status === null) {
                            return '<span class="badge bg-warning">Pending</span>';
                        } elseif ($item->approve_status) {
                            if ($item->is_remberse === 0) {
                                return '<span class="badge bg-success">Approved</span>';
                            } elseif ($item->is_remberse === 1) {
                                return '<span class="badge bg-primary">Reimbersed</span>';
                            }
                        } elseif (!$item->approve_status) {
                            return '<span class="badge bg-danger">Rejected</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-petty_cash-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-petty_cash-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-petty_cash-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.petty_cash.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-petty_cash-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-xs btn-approve" data-id=\'' . $data['id'] . '\'>Approve</button> ';
                            }
                            if (auth()->user()->can('finance-finance-petty_cash-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-xs btn-reject" data-id=\'' . $data['id'] . '\'>Reject</button> ';
                            }
                        }
                        if ($data->approve_status == 1 && $data->is_remberse == 0) {
                            if (auth()->user()->can('finance-finance-petty_cash-reimbursement')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-outline-primary btn-xs btn-reimbursement" data-data=\'' . json_encode($data) . '\'>Reimburse</button> ';
                            }
                        }

                        return $buttons;
                    })
                    ->rawColumns(['check_box', 'action', 'status'])
                    ->make(true);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function petty_cash_edit(Request $request)
    {
        try {
            if ($request->ajax()) {
                $petty_cash_ids = FinancePettyCashReimbursementDetail::where('reimburse_header_id', $request->reimburse_header_id)->pluck('petty_cash_id');
                $data = FinancePettyCashHeader::with('petty_cash_details.gl_account', 'from_branch', 'petty_cash')
                    ->where('approve_status', 1)
                    ->whereIn('id', $petty_cash_ids)
                    ->when($request->branch_id, function ($q) use ($request) {
                        $q->where('from_branch_id', $request->branch_id);
                    });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('check_box', function ($data) {
                        $checkBox = '';
                        $checkBox .= '<div class="form-check">';
                        $checkBox .= '<input class="form-check-input fs-15 checkAll" ';
                        $checkBox .= 'type="checkbox" "  value="' . $data->id . '" data-amount="' . $data->total_amount . '" name="selectedPettyCash[]" checked>';
                        $checkBox .= '</div>';
                        return $checkBox;
                    })
                    ->addColumn('petty_cash_account', function ($data) {
                        return $data->petty_cash->name ?? '';
                    })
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
                            return $data->approved_date;
                        } elseif ($data->approve_status === 0) {
                            return $data->rejected_date;
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('status', function ($item) {
                        if ($item->approve_status === null) {
                            return '<span class="badge bg-warning">Pending</span>';
                        } elseif ($item->approve_status) {
                            if ($item->is_remberse === 0) {
                                return '<span class="badge bg-success">Approved</span>';
                            } elseif ($item->is_remberse === 1) {
                                return '<span class="badge bg-primary">Reimbersed</span>';
                            }
                        } elseif (!$item->approve_status) {
                            return '<span class="badge bg-danger">Rejected</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-petty_cash-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-petty_cash-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-petty_cash-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.petty_cash.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-petty_cash-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-xs btn-approve" data-id=\'' . $data['id'] . '\'>Approve</button> ';
                            }
                            if (auth()->user()->can('finance-finance-petty_cash-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-xs btn-reject" data-id=\'' . $data['id'] . '\'>Reject</button> ';
                            }
                        }
                        if ($data->approve_status == 1 && $data->is_remberse == 0) {
                            if (auth()->user()->can('finance-finance-petty_cash-reimbursement')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-outline-primary btn-xs btn-reimbursement" data-data=\'' . json_encode($data) . '\'>Reimburse</button> ';
                            }
                        }

                        return $buttons;
                    })
                    ->rawColumns(['check_box', 'action', 'status'])
                    ->make(true);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
