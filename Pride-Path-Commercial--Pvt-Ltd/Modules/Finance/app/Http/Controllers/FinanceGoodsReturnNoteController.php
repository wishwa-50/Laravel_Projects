<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Http\Requests\GoodsReturnNoteRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceGoodsReceivedNoteDetail;
use Modules\Finance\app\Models\FinanceGoodsReceivedNoteHeader;
use Modules\Finance\app\Models\FinanceGoodsReturnNoteDetail;
use Modules\Finance\app\Models\FinanceGoodsReturnNoteHeader;
use Modules\Finance\app\Models\FinanceProduct;
use Modules\Finance\app\Models\FinanceProductStock;
use Modules\Finance\app\Models\FinanceReasonCategory;
use Modules\Finance\app\Models\FinanceSupplier;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\Finance\app\Traits\FinanceProductStockTrait;
use stdClass;
use Yajra\DataTables\DataTables;

class FinanceGoodsReturnNoteController extends Controller
{
    use FinanceGlTransactionTrait, FinanceProductStockTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-goods_return_note-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-goods_return_note-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-goods_return_note-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-goods_return_note-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-goods_return_note-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-goods_return_note-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceGoodsReturnNoteHeader::with('goods_return_note_details', 'supplier', 'supplier.gl_account', 'goods_return_note_details.item', 'grn');
                return DataTables::of($data)
                    ->addIndexColumn()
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
                        if (auth()->user()->can('finance-finance-goods_return_note-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-goods_return_note-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-goods_return_note-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.goods_return_note.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-goods_return_note-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-goods_return_note-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $suppliers = FinanceSupplier::where('type', 1)->get();
            $grns = FinanceGoodsReceivedNoteHeader::all();
            if (auth()->user()->hasRole('super_admin')) {
                $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            } else {
                $gls = FinanceChartOfAccount::where('show_to_branch', 1)->get();
            }
            $items = FinanceProduct::all();
            $reasons = FinanceReasonCategory::where('model', 'GoodsReturnNote')->where('reason_type', 'return')->get();
            $returnNoteNo = FinanceGoodsReturnNoteHeader::generateReturnNoteNo();
            return view('finance::goods_return_note', compact('suppliers', 'grns', 'gls', 'items', 'reasons', 'returnNoteNo'));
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
    public function store(GoodsReturnNoteRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;

            $goods_return_note_header = new FinanceGoodsReturnNoteHeader();
            $goods_return_note_header->bill_no = $request->bill_no;
            $goods_return_note_header->branch_id = Auth::user()->branch_id;
            $goods_return_note_header->supplier_id = $request->supplier_id;
            $goods_return_note_header->grn_should_return = $request->grn_should_return;
            $goods_return_note_header->tax_rate = $request->tax_rate;
            $goods_return_note_header->reference = $request->reference;
            // $goods_return_note_header->reason = $request->reason;
            $goods_return_note_header->ref_no = $ref_no;
            $goods_return_note_header->total_qty = 0;
            $goods_return_note_header->total_cost = $request->total_cost;
            $goods_return_note_header->tax = $request->tax;
            $goods_return_note_header->total_amount = $request->total_amount;
            $goods_return_note_header->created_by =  Auth::user()->id;
            $goods_return_note_header->created_date = now();
            $goods_return_note_header->save();

            $total_qty = 0;
            $glArray = [];

            foreach ($request->item as $key => $item) {
                $total_qty += $request->qty[$key];
                $goods_return_note_detail = new FinanceGoodsReturnNoteDetail();
                $goods_return_note_detail->grn_id = $goods_return_note_header->id;
                $goods_return_note_detail->item_id = $item;
                $goods_return_note_detail->received_qty = $request->available_qty[$key];
                $goods_return_note_detail->qty = $request->qty[$key];
                $goods_return_note_detail->amount = $request->gross_amount[$key];
                $goods_return_note_detail->tax_amount = $request->tax_amount[$key];
                // $goods_return_note_detail->serial_no = $request->serial_no[$key];
                $goods_return_note_detail->reason_id = $request->reason_id[$key];
                $goods_return_note_detail->save();

                $glArray[] = [
                    [
                        'gl_account_id' => $goods_return_note_detail->item->inventory_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->gross_amount[$key],
                    ],
                ];
            }

            $goods_return_note_header->total_qty = $total_qty;
            $goods_return_note_header->save();

            $tax_gl_id = FinanceGoodsReceivedNoteHeader::find($request->grn_should_return)->tax_gl_id;

            if ($tax_gl_id != null && $request->tax > 0) {
                $glArray[] = [
                    [
                        'gl_account_id' => $tax_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->tax,
                    ],

                ];
            }

            $glArray[] = [
                [
                    'gl_account_id' => $goods_return_note_header->supplier->gl_id,
                    'transaction_type' => 'DR',
                    'amount' => $request->total_amount,
                ],
            ];

            foreach ($glArray as $glGroup) {
                foreach ($glGroup as $gl) {
                    $gl_transaction = $this->storeGlTransaction(
                        $gl['gl_account_id'],
                        $goods_return_note_header->branch_id,
                        $ref_no,
                        $goods_return_note_header->reference,
                        $gl['transaction_type'],
                        'GRT',
                        $gl['amount'],
                        ''
                    );

                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                    /* Start Inter Bank Transaction */
                    $from_branch = auth()->user()->branch_id;
                    $to_branch = $goods_return_note_header->branch_id;
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = $gl['transaction_type'];
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $goods_return_note_header->reference, 'GRTIT', $gl['amount']);

                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* End Inter Bank Transaction */
                }
            }

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Created Goods Return Note', 'status' => true]);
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
    public function update(GoodsReturnNoteRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $goods_return_note_header = FinanceGoodsReturnNoteHeader::find($id);
            $goods_return_note_header->update([
                'reference' => $request->reference,
                'total_cost' => $request->total_cost,
                'tax' => $request->tax,
                'total_amount' => $request->total_amount,
                'updated_date' => now(),
                'updated_by' => Auth::user()->id,
            ]);

            $grn_details = FinanceGoodsReceivedNoteDetail::where('grn_id', $request->grn_should_return);

            $goods_return_note_detail = FinanceGoodsReturnNoteDetail::where('grn_id', $goods_return_note_header->id)->delete();

            $gl_transaction = $this->deleteGlTransaction($goods_return_note_header->ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $glArray = [];
            $total_qty = 0;
            foreach ($request->item as $key => $item) {
                $total_qty += $request->qty[$key];
                $goods_return_note_detail = new FinanceGoodsReturnNoteDetail();
                $goods_return_note_detail->grn_id = $goods_return_note_header->id;
                $goods_return_note_detail->item_id = $item;
                $goods_return_note_detail->qty = $request->qty[$key];
                $goods_return_note_detail->received_qty = $request->available_qty[$key];
                $goods_return_note_detail->amount = $request->gross_amount[$key];
                // $goods_return_note_detail->serial_no = $request->serial_no[$key];
                $goods_return_note_detail->tax_amount = $request->tax_amount[$key];
                $goods_return_note_detail->reason_id = $request->reason_id[$key];
                $goods_return_note_detail->save();

                $net_change = $request->qty[$key] - $request->old_qty[$key];
                $grn_details->where('item_id', $item)->increment('available_qty', -$net_change);

                $glArray[] = [
                    [
                        'gl_account_id' => $goods_return_note_detail->item->inventory_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->gross_amount[$key],
                    ],
                ];
            }

            $goods_return_note_header->update([
                'total_qty' => $total_qty,
            ]);

            $tax_gl_id = FinanceGoodsReceivedNoteHeader::find($request->grn_should_return)->tax_gl_id;

            if ($tax_gl_id) {
                $glArray[] = [
                    [
                        'gl_account_id' => $tax_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->tax,
                    ],

                ];
            }

            $glArray[] = [
                [
                    'gl_account_id' => $goods_return_note_header->supplier->gl_id,
                    'transaction_type' => 'DR',
                    'amount' => $request->total_amount,
                ],
            ];

            foreach ($glArray as $glGroup) {
                foreach ($glGroup as $gl) {
                    $gl_transaction = $this->storeGlTransaction(
                        $gl['gl_account_id'],
                        $goods_return_note_header->branch_id,
                        $goods_return_note_header->ref_no,
                        $goods_return_note_header->reference,
                        $gl['transaction_type'],
                        'GRT',
                        $gl['amount'],
                        ''
                    );

                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                    /* Start Inter Bank Transaction */
                    $from_branch = auth()->user()->branch_id;
                    $to_branch = $goods_return_note_header->branch_id;
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = $gl['transaction_type'];
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $goods_return_note_header->ref_no, $goods_return_note_header->reference, 'GRTIT', $gl['amount']);

                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* End Inter Bank Transaction */
                }
            }

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Goods Return Note', 'status' => true]);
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
            $goods_return_note_header = FinanceGoodsReturnNoteHeader::find($id);
            $goods_return_note_header->deleted_by = Auth::user()->id;
            $goods_return_note_header->save();

            FinanceGoodsReturnNoteDetail::where('grn_id', $id)->delete();

            $goods_return_note_header->delete();

            $this->deleteGlTransaction($goods_return_note_header->ref_no);

            if ($goods_return_note_header) {
                return response()->json(['message' => 'Successfully Deleted Goods Return Note', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $goods_return_note_header = FinanceGoodsReturnNoteHeader::find($id);
            $goods_return_note_header->approve_status = 1;
            $goods_return_note_header->approve_comment = $request->reason;
            $goods_return_note_header->approved_by = Auth::user()->id;
            $goods_return_note_header->approved_date = now();
            $goods_return_note_header->save();

            $this->approveOrRejectGlTransaction($goods_return_note_header->ref_no, 1);
            $grn_details = FinanceGoodsReceivedNoteDetail::where('grn_id', $goods_return_note_header->grn_should_return);

            foreach ($goods_return_note_header->goods_return_note_details as $key => $item) {
                $grn_item = $grn_details->where('item_id', $item->item_id)->first();
                $product_stock = $this->productStock(
                    $item->item->inventory_gl_id,
                    $goods_return_note_header->branch_id,
                    $goods_return_note_header->supplier_id,
                    $item->item_id,
                    $grn_item->unit_price,
                    $item->item->sales_amount,
                    $item->qty,
                    'remove',
                    2,
                    $goods_return_note_header->id
                );

                $grn_details->where('item_id', $item->item_id)
                    ->decrement('available_qty', $item->qty);

                if ($product_stock !== true) {
                    DB::rollBack();
                    return response()->json(['message' => $product_stock, 'status' => false], 500);
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Approved Goods Return Note', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        try {
            $goods_return_note_header = FinanceGoodsReturnNoteHeader::find($id);
            $goods_return_note_header->approve_status = 0;
            $goods_return_note_header->reject_comment = $request->reason;
            $goods_return_note_header->rejected_by = Auth::user()->id;
            $goods_return_note_header->rejected_date = now();
            $goods_return_note_header->save();

            $this->approveOrRejectGlTransaction($goods_return_note_header->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Goods Return Note', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
