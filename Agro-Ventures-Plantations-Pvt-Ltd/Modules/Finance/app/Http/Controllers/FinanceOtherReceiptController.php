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
use Modules\Finance\app\Http\Requests\OtherReceiptRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceCustomer;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceOtherReceipt;
use Modules\Finance\app\Models\FinanceOtherReceiptDetail;
use Modules\Finance\app\Traits\FinanceGLMappingTrait;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\DataTables;

class FinanceOtherReceiptController extends Controller
{
    use FinanceGlTransactionTrait, FinanceGLMappingTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-other_receipt-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-other_receipt-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-other_receipt-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-other_receipt-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-other_receipt-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-other_receipt-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceOtherReceipt::with('details', 'bank', 'bank_account', 'branch', 'gl_account');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($data) {
                        return $data->branch->name ?? '';
                    })
                    ->addColumn('bank_account', function ($data) {
                        return $data->bank_account->account_name ?? '-';
                    })
                    ->addColumn('gl_account', function ($data) {
                        return $data->gl_account->name ?? '';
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
                        if (auth()->user()->can('finance-finance-other_receipt-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-other_receipt-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-other_receipt-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.other_receipt.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-other_receipt-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-other_receipt-reject')) {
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
            $creditGls = $this->getGlMapping('otherReceipt', 'otherReceiptGls');
            $receipt_no = FinanceOtherReceipt::generateReceiptNo();
            return view('finance::other_receipt', compact('branches', 'banks', 'bank_accounts', 'gls', 'receipt_no', 'creditGls'));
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
    public function store(OtherReceiptRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no =  FinanceGlTransaction::maxReferenceNo() + 1;

            $other_receipt = new FinanceOtherReceipt();
            $other_receipt->branch_id = $request->branch_id ?? Auth::user()->branch_id;
            $other_receipt->receipt_no = $request->receipt_no;
            $other_receipt->date = $request->date;
            $other_receipt->received_from = $request->received_from;
            $other_receipt->payment_method = $request->payment_method;
            $other_receipt->bank_id = $request->bank_id;
            $other_receipt->bank_account_id = $request->bank_account_id;
            $other_receipt->gl_id = $request->gl_id;
            $other_receipt->paid_amount = $request->total_paid;
            $other_receipt->description = $request->description;
            $other_receipt->ref_no = $ref_no;
            $other_receipt->created_by = Auth::user()->id;
            $other_receipt->created_date = now()->format('Y-m-d H:i:s');
            $other_receipt->save();

            $glArray = [];
            foreach ($request->credit_gl_id as $key => $credit_gl_id) {
                $other_receipt_details = new FinanceOtherReceiptDetail();
                $other_receipt_details->receipt_id = $other_receipt->id;
                $other_receipt_details->gl_id = $credit_gl_id;
                $other_receipt_details->paid_amount = $request->paid_amount[$key];
                $other_receipt_details->save();

                $glArray[] = [
                    [
                        'gl_account_id' => $other_receipt_details->gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->paid_amount[$key],
                        'branch' => $other_receipt->branch_id,
                    ]
                ];
            }

            $glArray[] = [
                [
                    'gl_account_id' => $other_receipt->gl_id,
                    'transaction_type' => 'DR',
                    'amount' => $request->total_paid,
                    'branch' => $other_receipt->branch_id,
                ],
            ];

            foreach ($glArray as $glGroup) {
                foreach ($glGroup as $gl) {
                    $gl_transaction = $this->storeGlTransaction(
                        $gl['gl_account_id'],
                        $gl['branch'],
                        $other_receipt->ref_no,
                        $other_receipt->description,
                        $gl['transaction_type'],
                        'OTR',
                        $gl['amount'],
                        ''
                    );

                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                    /* Start Inter Bank Transaction */
                    $from_branch = null;
                    $to_branch = null;
                    $description = $other_receipt->description;
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = $gl['transaction_type'];
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $other_receipt->ref_no, $description, 'OTRIT', $gl['amount']);

                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* End Inter Bank Transaction */
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Created Other Receipt', 'status' => true]);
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
    public function update(OtherReceiptRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $other_receipt = FinanceOtherReceipt::find($id);
            $other_receipt->update([
                'date' => $request->date,
                'received_from' => $request->received_from,
                'payment_method' => $request->payment_method,
                'bank_id' => $request->bank_id,
                'bank_account_id' => $request->bank_account_id,
                'gl_id' => $request->gl_id,
                'description' => $request->description,
                'updated_by' => Auth::user()->id,
                'updated_date' => now()->format('Y-m-d H:i:s'),
            ]);

            $other_receipt_details = FinanceOtherReceiptDetail::where('receipt_id', $id)->delete();
            $gl_transaction = $this->deleteGlTransaction($other_receipt->ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $glArray = [];
            foreach ($request->credit_gl_id as $key => $credit_gl_id) {
                $other_receipt_details = new FinanceOtherReceiptDetail();
                $other_receipt_details->receipt_id = $other_receipt->id;
                $other_receipt_details->gl_id = $credit_gl_id;
                $other_receipt_details->paid_amount = $request->paid_amount[$key];
                $other_receipt_details->save();

                $glArray[] = [
                    [
                        'gl_account_id' => $other_receipt_details->gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->paid_amount[$key],
                    ]
                ];
            }

            $glArray[] = [
                [
                    'gl_account_id' => $other_receipt->gl_id,
                    'transaction_type' => 'DR',
                    'amount' => $request->total_paid,
                ],
            ];

            foreach ($glArray as $glGroup) {
                foreach ($glGroup as $gl) {
                    $gl_transaction = $this->storeGlTransaction(
                        $gl['gl_account_id'],
                        null,
                        $other_receipt->ref_no,
                        $other_receipt->description,
                        $gl['transaction_type'],
                        'OTR',
                        $gl['amount'],
                        ''
                    );

                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                    /* Start Inter Bank Transaction */
                    $from_branch = null;
                    $to_branch = null;
                    $description = $other_receipt->description;
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = $gl['transaction_type'];
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $other_receipt->ref_no, $description, 'OTRIT', $gl['amount']);

                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* End Inter Bank Transaction */
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Other Receipt', 'status' => true]);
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
            $other_receipt = FinanceOtherReceipt::find($id);
            $other_receipt->deleted_by = Auth::user()->id;
            $other_receipt->save();
            $other_receipt->delete();

            $this->deleteGlTransaction($other_receipt->ref_no);

            if ($other_receipt) {
                return response()->json(['message' => 'Successfully Deleted Other Receipt', 'status' => true], 200);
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
            $other_receipt = FinanceOtherReceipt::find($id);
            $other_receipt->approve_status = 1;
            $other_receipt->approved_by = Auth::user()->id;
            $other_receipt->approved_date = now();
            $other_receipt->save();

            $this->approveOrRejectGlTransaction($other_receipt->ref_no, 1);

            return response()->json(['message' => 'Successfully Approved Other Receipt', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject($id)
    {
        try {
            $other_receipt = FinanceOtherReceipt::find($id);
            $other_receipt->approve_status = 0;
            $other_receipt->rejected_by = Auth::user()->id;
            $other_receipt->rejected_date = now();
            $other_receipt->save();

            $this->approveOrRejectGlTransaction($other_receipt->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Other Receipt', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
