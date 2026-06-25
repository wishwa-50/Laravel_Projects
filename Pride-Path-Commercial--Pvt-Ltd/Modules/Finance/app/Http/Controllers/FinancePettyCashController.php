<?php

namespace Modules\Finance\app\Http\Controllers;

use stdClass;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use NumberToWords\NumberToWords;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Modules\Finance\app\Models\FinancePettyCash;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Traits\FinanceGLMappingTrait;
use Modules\Finance\app\Models\FinancePettyCashDetail;
use Modules\Finance\app\Models\FinancePettyCashHeader;
use Modules\Finance\app\Http\Requests\PettyCashRequest;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;

class FinancePettyCashController extends Controller
{
    use FinanceGlTransactionTrait, FinanceGLMappingTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-petty_cash-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-petty_cash-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-petty_cash-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-petty_cash-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-petty_cash-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-petty_cash-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinancePettyCashHeader::with('petty_cash_details', 'from_branch', 'petty_cash')->where('from_branch_id', Auth::user()->branch_id);
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('from_branch', function ($data) {
                        return $data->from_branch->name ?? '';
                    })
                    ->addColumn('voucher_no', function ($data) {
                        return $data->voucher_no ?? '';
                    })
                    ->addColumn('petty_cash_gl', function ($data) {
                        return $data->petty_cash->name ?? '';
                    })
                    ->addColumn('description', function ($data) {
                        return $data->description ?? '';
                    })
                    ->addColumn('total_amount', function ($data) {
                        return $data->total_amount ?? '';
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
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-petty_cash-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        if ($data->approve_status === 1) {
                            if (auth()->user()->can('finance-finance-petty_cash-edit')) {
                                $buttons .= ' <a href="' . route('finance.petty_cash.voucher_print', ['id' => $data['id']]) . '" target="_blank" class="btn btn-outline-primary btn-sm"><i class="ri-printer-fill"></i></a> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            // changed this because of  mr harsh's request
            $branchName = trim(Auth::user()?->branch?->name);

            $petty_cash_accounts = $this->getGlMapping('pettyCash', 'pettyCashGls')
                ->filter(function ($item) use ($branchName) {
                    return Str::contains($item->name, $branchName);
                });
            $branch_id = Auth::user()->branch_id;

            $voucher_no = FinancePettyCashHeader::voucherNo($branch_id);
            if (auth()->user()->hasRole('super_admin')) {
                $branches = Branch::all();
            } else {
                $branches = Branch::where('id', $branch_id)->get();
            }
            $pettyCashExpenseGls = $this->getGlMapping('pettyCash', 'pettyCashExpenseGls');
            return view('finance::petty_cash', compact('branches', 'petty_cash_accounts', 'pettyCashExpenseGls', 'voucher_no'));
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
    public function store(PettyCashRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;

            $petty_cash_header = new FinancePettyCashHeader();
            $petty_cash_header->from_branch_id = Auth::user()->branch_id;
            $petty_cash_header->voucher_no = $request->voucher_no;
            $petty_cash_header->petty_cash_gl_id = $request->petty_cash_gl_id;
            $petty_cash_header->description = $request->description;
            $petty_cash_header->total_amount = 0;
            $petty_cash_header->balance = $request->balance;
            $petty_cash_header->ref_no = $ref_no;
            $petty_cash_header->payee = $request->payee;
            $petty_cash_header->created_by = Auth::user()->id;
            $petty_cash_header->created_date = now()->format('Y-m-d H:i:s');
            $petty_cash_header->save();

            $total_amount = 0;
            foreach ($request->to_branch_id as $key => $to_branch) {
                $total_amount += $request->amount[$key];
                $petty_cash_detail = new FinancePettyCashDetail();
                $petty_cash_detail->petty_cash_header_id = $petty_cash_header->id;
                $petty_cash_detail->to_branch_id = $to_branch;
                $petty_cash_detail->gl_id = $request->gl_id[$key];
                $petty_cash_detail->amount = $request->amount[$key];
                $petty_cash_detail->reference = $request->reference[$key];
                $petty_cash_detail->save();

                $gl_transaction = $this->storeGlTransaction(
                    $petty_cash_detail->gl_id,
                    $petty_cash_detail->to_branch_id,
                    $ref_no,
                    $petty_cash_header->description,
                    'DR',
                    'PTC',
                    $request->amount[$key],
                    ''
                );

                /* Inter Bank Transaction */
                $from_branch = $petty_cash_header->from_branch_id;
                $to_branch = $petty_cash_detail->to_branch_id;
                $description = $petty_cash_header->description;
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = 'DR';
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'PTCIT', $request->amount[$key]);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
            }

            $petty_cash_header->total_amount = $total_amount;
            $petty_cash_header->save();

            $gl_transaction = $this->storeGlTransaction(
                $petty_cash_header->petty_cash_gl_id,
                $petty_cash_header->from_branch_id,
                $ref_no,
                $petty_cash_header->description,
                'CR',
                'PTC',
                $total_amount,
                ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Created Petty Cash', 'status' => true]);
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
    public function update(PettyCashRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $petty_cash = FinancePettyCashHeader::find($id);
            $petty_cash->update([
                'petty_cash_gl_id' => $request->petty_cash_gl_id,
                'gl_id' => $request->gl_id,
                'reference' => $request->reference,
                'description' => $request->description,
                'amount' => $request->amount,
                'balance' => $request->balance,
                'payee' => $request->payee,
                'updated_by' => Auth::user()->id,
                'updated_date' => now()->format('Y-m-d H:i:s'),
            ]);

            $petty_cash_header = $petty_cash;
            $ref_no = $petty_cash_header->ref_no;
            $petty_cash_detail = FinancePettyCashDetail::where('petty_cash_header_id', $petty_cash_header->id)->delete();
            $gl_transaction = $this->deleteGlTransaction($ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $data = [];
            $total_amount = 0;
            foreach ($request->to_branch_id as $key => $to_branch) {
                $total_amount += $request->amount[$key];
                $petty_cash_detail = new FinancePettyCashDetail();
                $petty_cash_detail->petty_cash_header_id = $petty_cash_header->id;
                $petty_cash_detail->to_branch_id = $to_branch;
                $petty_cash_detail->gl_id = $request->gl_id[$key];
                $petty_cash_detail->amount = $request->amount[$key];
                $petty_cash_detail->reference = $request->reference[$key];
                $petty_cash_detail->save();

                $gl_transaction = $this->storeGlTransaction(
                    $petty_cash_detail->gl_id,
                    $petty_cash_detail->to_branch_id,
                    $ref_no,
                    $petty_cash_header->description,
                    'DR',
                    'PTC',
                    $request->amount[$key],
                    ''
                );

                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }

                /* Inter Bank Transaction */
                $from_branch = $petty_cash_header->from_branch_id;
                $to_branch = $petty_cash_detail->to_branch_id;
                $description = $petty_cash_header->description;
                if ($from_branch != $to_branch) {
                    $from_branch_transaction_type = 'DR';
                    $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'PTCIT', $request->amount[$key]);

                    if (!$interBranchGlTransaction['success']) {
                        return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                    }
                }
                /* ********************** */
            }

            $petty_cash_header->total_amount = $total_amount;
            $petty_cash_header->save();

            $gl_transaction = $this->storeGlTransaction(
                $petty_cash_header->petty_cash_gl_id,
                $petty_cash_header->from_branch_id,
                $ref_no,
                $petty_cash_header->description,
                'CR',
                'PTC',
                $total_amount,
                ''
            );
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Petty Cash', 'status' => true]);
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
            $petty_cash = FinancePettyCashHeader::find($id);
            $petty_cash->deleted_by = Auth::user()->id;
            $petty_cash->save();
            $petty_cash->delete();

            $this->deleteGlTransaction($petty_cash->ref_no);

            if ($petty_cash) {
                return response()->json(['message' => 'Successfully Deleted Petty Cash', 'status' => true], 200);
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
            $petty_cash = FinancePettyCashHeader::find($id);
            $petty_cash->approve_status = 1;
            $petty_cash->approved_by = Auth::user()->id;
            $petty_cash->approved_date = now();
            $petty_cash->save();

            $this->approveOrRejectGlTransaction($petty_cash->ref_no, 1);

            return response()->json(['message' => 'Successfully Approved Petty Cash', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject($id)
    {
        try {
            $petty_cash = FinancePettyCashHeader::find($id);
            $petty_cash->approve_status = 0;
            $petty_cash->rejected_by = Auth::user()->id;
            $petty_cash->rejected_date = now();
            $petty_cash->save();

            $this->approveOrRejectGlTransaction($petty_cash->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Petty Cash', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getVoucherNo($id)
    {
        try {
            $voucher_no = FinancePettyCashHeader::voucherNo($id);
            return json_encode($voucher_no);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function printVoucher($id)
    {
        $petty_cash = FinancePettyCashHeader::find($id);

        function convertAmountToWords($amount)
        {
            $numberToWords = new NumberToWords();
            $numberTransformer = $numberToWords->getNumberTransformer('en');
            return $numberTransformer->toWords($amount);
        }

        $amount = $petty_cash->total_amount;
        $amountInWords = convertAmountToWords($amount);

        $details = $petty_cash->petty_cash_details->toArray();

        $details = array_map(function ($detail) {
            $amount = $detail['amount'] ?? 0;
            $amountParts = explode('.', number_format($amount, 2, '.', ''));
            return [
                'reference' => $detail['reference'],
                'ac_code' => FinanceChartOfAccount::find($detail['gl_id'])->gl_code,
                'ac_name' => FinanceChartOfAccount::find($detail['gl_id'])->name ?? '',
                'branch' => Branch::find($detail['to_branch_id'])->name ?? '',
                'amount' => $amountParts[0],
                'decimals' => $amountParts[1] ?? '00',
            ];
        }, $details);

        $debit = FinanceGlTransaction::with('gl_account')
            ->whereHas('gl_account', function ($q) {
                $q->whereNull('inter_branch');
            })
            ->where('reference_no', $petty_cash->ref_no)->where('transaction_type', 'DR')
            ->get();
        $debitarray = [];
        foreach ($debit as $key => $value) {
            $debitarray[] = [
                'account' => $value->gl_account->name,
                'amount' => $value->transaction_amount,
            ];
        }

        $credit = FinanceGlTransaction::with('gl_account')
            ->whereHas('gl_account', function ($q) {
                $q->whereNull('inter_branch');
            })
            ->where('reference_no', $petty_cash->ref_no)->where('transaction_type', 'CR')
            ->get();
        $creditarray = [];
        foreach ($credit as $key => $value) {
            $creditarray[] = [
                'account' => $value->gl_account->name,
                'amount' => $value->transaction_amount,
            ];
        }

        $total = 0;
        $advance = 0;
        $total = $petty_cash->total_amount ?? 0;
        $amountParts = explode('.', number_format($total, 2, '.', ''));
        $data = [
            'payee' => $petty_cash->payee ?? '',
            'date' => $petty_cash->approved_date,
            'voucher_no' => $petty_cash->voucher_no,
            'branch' => $petty_cash->from_branch->name,
            'cheque_no' => $petty_cash->petty_cash_method == 3 ? $petty_cash->cheque->cheque_no : ($petty_cash->petty_cash_method == 2 ? 'Fund Transfr' : 'Cash'),
            'description' => $petty_cash->description,
            'total' => $amountParts[0],
            'total_decimal' => $amountParts[1] ?? '00',
            'grandTotal' => $petty_cash->amount ?? $petty_cash->paid_amount,
            'amountInWords' => $amountInWords,
            'details' => $details,
            'debitarray' => $debitarray,
            'creditarray' => $creditarray,
            'ref_no' =>  $petty_cash->ref_no,
            'if_copy' => false,
            'company_name' => '',
            'company_address' => '',
            'nic_no' => '123456789V',
        ];

        /**
         * Used print_voucher.balde.php file to print petty cash voucher.
         * If need another format please create new blade file.
         * This file also used to payments voucher.
         */
        return view('finance::print_voucher_petty_cash', compact('data'));
    }
}
