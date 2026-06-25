<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Http\Requests\FixedAssetDisposalRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceFixedAsset;
use Modules\Finance\app\Models\FinanceFixedAssetDisposal;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGLMappingTrait;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\DataTables;

class FinanceFixedAssetDisposalController extends Controller
{
    use FinanceGlTransactionTrait, FinanceGLMappingTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-fixed_asset_disposal-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-fixed_asset_disposal-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-fixed_asset_disposal-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-fixed_asset_disposal-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-fixed_asset_disposal-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-fixed_asset_disposal-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceFixedAssetDisposal::with('fixedAsset');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('fixed_asset', function ($data) {
                        return $data->fixedAsset->name ?? '';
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
                        if (auth()->user()->can('finance-finance-fixed_asset_disposal-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-fixed_asset_disposal-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-fixed_asset_disposal-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.fixed_asset_disposal.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-fixed_asset_disposal-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-fixed_asset_disposal-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $fixedAssets = FinanceFixedAsset::where('status', 1)->get();
            $banks = Bank::whereHas('bank_accounts')->get();
            $branches = Branch::all();
            $bankAccounts = BankAccount::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            $donationGls = $this->getGlMapping('fixedAssetDisposal', 'donationGls');
            $lossOnDisposalGls = $this->getGlMapping('fixedAssetDisposal', 'lossOnDisposalGls');
            return view('finance::fixed_asset_disposal', compact('fixedAssets', 'banks', 'bankAccounts', 'donationGls', 'lossOnDisposalGls', 'branches'));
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
    public function store(FixedAssetDisposalRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no =  FinanceGlTransaction::maxReferenceNo() + 1;

            $fixed_asset_disposal = new FinanceFixedAssetDisposal();
            $fixed_asset_disposal->branch_id = $request->branch_id ?? Auth::user()->branch_id;
            $fixed_asset_disposal->fixed_asset_id = $request->fixed_asset_id;
            $fixed_asset_disposal->disposal_date = $request->disposal_date;
            $fixed_asset_disposal->disposal_amount = $request->disposal_amount;
            $fixed_asset_disposal->disposal_type = $request->disposal_type;
            $fixed_asset_disposal->disposal_reason = $request->disposal_reason;
            $fixed_asset_disposal->bank_id = $request->bank_id;
            $fixed_asset_disposal->bank_account_id = $request->bank_account_id;
            $fixed_asset_disposal->sold_method = $request->sold_method;
            $fixed_asset_disposal->sold_gl_id = $request->sold_gl_id;
            $fixed_asset_disposal->donation_expense_gl_id = $request->donation_expense_gl_id;
            $fixed_asset_disposal->loss_on_disposal_gl_id = $request->loss_on_disposal_gl_id;
            $fixed_asset_disposal->ref_no = $ref_no;
            $fixed_asset_disposal->created_by = Auth::id();
            $fixed_asset_disposal->save();

            $accumulated_depreciation_gl_account_id = $fixed_asset_disposal->fixedAsset->accumilated_depreciation_id;
            $fixed_asset_gl_account_id = $fixed_asset_disposal->fixedAsset->item->inventory_gl_id;
            $cash_or_bank_gl_account_id = $fixed_asset_disposal->sold_gl_id;
            $disposal_income_gl_account_id = $fixed_asset_disposal->fixedAsset->fa_sub_category->fa_main_category->disposal_income;
            $donation_expense_gl_account_id = $fixed_asset_disposal->donation_expense_gl_id;
            $loss_on_disposal_gl_account_id = $fixed_asset_disposal->loss_on_disposal_gl_id;

            $gain_or_lost_amount = $fixed_asset_disposal->disposal_amount - ($fixed_asset_disposal->fixedAsset->cost_amount - $fixed_asset_disposal->fixedAsset->accumilated_depreciation_amount);

            if ($fixed_asset_disposal->disposal_type == 'sold') {
                $glArray = [
                    [
                        'gl_account_id' => $accumulated_depreciation_gl_account_id,
                        'transaction_type' => 'DR',
                        'amount' => $fixed_asset_disposal->fixedAsset->accumilated_depreciation_amount,
                    ],
                    [
                        'gl_account_id' => $fixed_asset_gl_account_id,
                        'transaction_type' => 'CR',
                        'amount' => $fixed_asset_disposal->fixedAsset->cost_amount,
                    ],
                    [
                        'gl_account_id' => $cash_or_bank_gl_account_id,
                        'transaction_type' => 'DR',
                        'amount' => $fixed_asset_disposal->disposal_amount,
                    ],
                    [
                        'gl_account_id' => $disposal_income_gl_account_id,
                        'transaction_type' => $gain_or_lost_amount > 0 ? 'CR' : 'DR',
                        'amount' => $gain_or_lost_amount > 0 ? $gain_or_lost_amount : $gain_or_lost_amount * (-1),
                    ],
                ];
            }

            $donated_amount = $fixed_asset_disposal->fixedAsset->accumilated_depreciation_amount - $fixed_asset_disposal->fixedAsset->cost_amount;

            if ($fixed_asset_disposal->disposal_type == 'donated') {
                $glArray = [
                    [
                        'gl_account_id' => $accumulated_depreciation_gl_account_id,
                        'transaction_type' => 'DR',
                        'amount' => $fixed_asset_disposal->fixedAsset->accumilated_depreciation_amount,
                    ],
                    [
                        'gl_account_id' => $fixed_asset_gl_account_id,
                        'transaction_type' => 'CR',
                        'amount' => $fixed_asset_disposal->fixedAsset->cost_amount,
                    ],
                    [
                        'gl_account_id' => $donation_expense_gl_account_id,
                        'transaction_type' => 'DR',
                        'amount' => $donated_amount,
                    ],
                ];
            }

            $loss_on_disposal_amount = $fixed_asset_disposal->fixedAsset->accumilated_depreciation_amount - $fixed_asset_disposal->fixedAsset->cost_amount;

            if ($fixed_asset_disposal->disposal_type == 'write_off') {
                $glArray = [
                    [
                        'gl_account_id' => $accumulated_depreciation_gl_account_id,
                        'transaction_type' => 'DR',
                        'amount' => $fixed_asset_disposal->fixedAsset->accumilated_depreciation_amount,
                    ],
                    [
                        'gl_account_id' => $fixed_asset_gl_account_id,
                        'transaction_type' => 'CR',
                        'amount' => $fixed_asset_disposal->fixedAsset->cost_amount,
                    ],
                    [
                        'gl_account_id' => $loss_on_disposal_gl_account_id,
                        'transaction_type' => 'DR',
                        'amount' => $loss_on_disposal_amount,
                    ],
                ];
            }

            foreach ($glArray as $gl) {
                $gl_transaction = $this->storeGlTransaction(
                    $gl['gl_account_id'],
                    $fixed_asset_disposal->branch_id,
                    $ref_no,
                    'Fixed Asset Disposal - ' . $fixed_asset_disposal->fixedAsset->name,
                    $gl['transaction_type'],
                    'FAD',
                    $gl['amount'],
                    ''
                );

                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }

            }
            if ($fixed_asset_disposal->disposal_type == 'sold') {
                /* Inter Bank Transaction */
                $from_branch = Auth::user()->branch_id;
                $to_branch = $fixed_asset_disposal->branch_id;
                $description = $fixed_asset_disposal->description;
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = 'CR';
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'FADIT', $fixed_asset_disposal->disposal_amount);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
            }


            DB::commit();
            return response()->json(['message' => 'Successfully Created Fixed Asset Disposal', 'status' => true]);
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
    public function update(FixedAssetDisposalRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $fixed_asset_disposal = FinanceFixedAssetDisposal::find($id);
            $fixed_asset_disposal->update([
                'branch_id' => $request->branch_id ?? $fixed_asset_disposal->branch_id,
                'disposal_date' => $request->disposal_date,
                'disposal_amount' => $request->disposal_amount,
                'disposal_type' => $request->disposal_type,
                'disposal_reason' => $request->disposal_reason,
                'bank_id' => $request->bank_id,
                'bank_account_id' => $request->bank_account_id,
                'sold_gl_id' => $request->sold_gl_id,
                'donation_expense_gl_id' => $request->donation_expense_gl_id,
                'loss_on_disposal_gl_id' => $request->loss_on_disposal_gl_id,
                'updated_by' => Auth::user()->id,
            ]);

            $accumulated_depreciation_gl_account_id = $fixed_asset_disposal->fixedAsset->accumilated_depreciation_id;
            $fixed_asset_gl_account_id = $fixed_asset_disposal->fixedAsset->item->inventory_gl_id;
            $cash_or_bank_gl_account_id = $fixed_asset_disposal->sold_gl_id;
            $disposal_income_gl_account_id = $fixed_asset_disposal->fixedAsset->fa_sub_category->fa_main_category->disposal_income;
            $donation_expense_gl_account_id = $fixed_asset_disposal->donation_expense_gl_id;
            $loss_on_disposal_gl_account_id = $fixed_asset_disposal->loss_on_disposal_gl_id;

            $gain_or_lost_amount = $fixed_asset_disposal->disposal_amount - ($fixed_asset_disposal->fixedAsset->cost_amount - $fixed_asset_disposal->fixedAsset->accumilated_depreciation_amount);

            if ($fixed_asset_disposal->disposal_type == 'sold') {
                $glArray = [
                    [
                        'gl_account_id' => $accumulated_depreciation_gl_account_id,
                        'transaction_type' => 'DR',
                        'amount' => $fixed_asset_disposal->fixedAsset->accumilated_depreciation_amount,
                    ],
                    [
                        'gl_account_id' => $fixed_asset_gl_account_id,
                        'transaction_type' => 'CR',
                        'amount' => $fixed_asset_disposal->fixedAsset->cost_amount,
                    ],
                    [
                        'gl_account_id' => $cash_or_bank_gl_account_id,
                        'transaction_type' => 'DR',
                        'amount' => $fixed_asset_disposal->disposal_amount,
                    ],
                    [
                        'gl_account_id' => $disposal_income_gl_account_id,
                        'transaction_type' => $gain_or_lost_amount > 0 ? 'CR' : 'DR',
                        'amount' => $gain_or_lost_amount > 0 ? $gain_or_lost_amount : $gain_or_lost_amount * (-1),
                    ],
                ];
            }

            $donated_amount = $fixed_asset_disposal->fixedAsset->accumilated_depreciation_amount - $fixed_asset_disposal->fixedAsset->cost_amount;

            if ($fixed_asset_disposal->disposal_type == 'donated') {
                $glArray = [
                    [
                        'gl_account_id' => $accumulated_depreciation_gl_account_id,
                        'transaction_type' => 'DR',
                        'amount' => $fixed_asset_disposal->fixedAsset->accumilated_depreciation_amount,
                    ],
                    [
                        'gl_account_id' => $fixed_asset_gl_account_id,
                        'transaction_type' => 'CR',
                        'amount' => $fixed_asset_disposal->fixedAsset->cost_amount,
                    ],
                    [
                        'gl_account_id' => $donation_expense_gl_account_id,
                        'transaction_type' => 'DR',
                        'amount' => $donated_amount,
                    ],
                ];
            }

            $loss_on_disposal_amount = $fixed_asset_disposal->fixedAsset->cost_amount - $fixed_asset_disposal->fixedAsset->accumilated_depreciation_amount;

            if ($fixed_asset_disposal->disposal_type == 'write_off') {
                $glArray = [
                    [
                        'gl_account_id' => $accumulated_depreciation_gl_account_id,
                        'transaction_type' => 'DR',
                        'amount' => $fixed_asset_disposal->fixedAsset->accumilated_depreciation_amount,
                    ],
                    [
                        'gl_account_id' => $fixed_asset_gl_account_id,
                        'transaction_type' => 'CR',
                        'amount' => $fixed_asset_disposal->fixedAsset->cost_amount,
                    ],
                    [
                        'gl_account_id' => $loss_on_disposal_gl_account_id,
                        'transaction_type' => 'DR',
                        'amount' => $loss_on_disposal_amount,
                    ],
                ];
            }
            $delete_old_transaction = $this->deleteGlTransaction($fixed_asset_disposal->ref_no);

            if (!$delete_old_transaction['success']) {
                return response()->json(['message' => $delete_old_transaction['message'], 'status' => false], 500);
            }
            foreach ($glArray as $gl) {
                $gl_transaction = $this->storeGlTransaction(
                    $gl['gl_account_id'],
                    $fixed_asset_disposal->branch_id,
                    $fixed_asset_disposal->ref_no,
                    'Fixed Asset Disposal - ' . $fixed_asset_disposal->fixedAsset->name,
                    $gl['transaction_type'],
                    'FAD',
                    $gl['amount'],
                    ''
                );

                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }

            }
            if ($fixed_asset_disposal->disposal_type == 'sold') {
                /* Inter Bank Transaction */
                $from_branch = Auth::user()->branch_id;
                $to_branch = $fixed_asset_disposal->branch_id;
                $description = $fixed_asset_disposal->description;
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = 'CR';
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $fixed_asset_disposal->ref_no, $description, 'FADIT', $fixed_asset_disposal->disposal_amount);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Fixed Asset Disposal', 'status' => true]);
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
            $fixed_asset_disposal = FinanceFixedAssetDisposal::find($id);
            $fixed_asset_disposal->deleted_by = Auth::user()->id;
            $fixed_asset_disposal->save();
            $fixed_asset_disposal->delete();

            $this->deleteGlTransaction($fixed_asset_disposal->ref_no);

            if ($fixed_asset_disposal) {
                return response()->json(['message' => 'Successfully Deleted Fixed Asset Disposal', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve($id)
    {
        DB::beginTransaction();
        try {
            $fixed_asset_disposal = FinanceFixedAssetDisposal::find($id);
            $fixed_asset_disposal->approve_status = 1;
            $fixed_asset_disposal->approved_by = Auth::user()->id;
            $fixed_asset_disposal->approved_at = now();
            $fixed_asset_disposal->save();

            $gl_transaction = $this->approveOrRejectGlTransaction($fixed_asset_disposal->ref_no, 1);

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $fixed_asset_disposal->fixedAsset->status = 0;
            $fixed_asset_disposal->fixedAsset->save();
            DB::commit();
            return response()->json(['message' => 'Successfully Approved Fixed Asset Disposal', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject($id)
    {
        DB::beginTransaction();
        try {
            $fixed_asset_disposal = FinanceFixedAssetDisposal::find($id);
            $fixed_asset_disposal->approve_status = 0;
            $fixed_asset_disposal->rejected_by = Auth::user()->id;
            $fixed_asset_disposal->rejected_at = now();
            $fixed_asset_disposal->save();

            $gl_transaction = $this->approveOrRejectGlTransaction($fixed_asset_disposal->ref_no, 0);

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }
            DB::commit();
            return response()->json(['message' => 'Successfully Rejected Fixed Asset Disposal', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
