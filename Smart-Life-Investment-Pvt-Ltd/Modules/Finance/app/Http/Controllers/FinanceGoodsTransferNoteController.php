<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Http\Requests\GoodsTransferNoteRequest;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceGoodsTransferNoteDetail;
use Modules\Finance\app\Models\FinanceGoodsTransferNoteHeader;
use Modules\Finance\app\Models\FinanceProduct;
use Modules\Finance\app\Models\FinanceSupplier;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\Finance\app\Traits\FinanceProductStockTrait;
use stdClass;
use Yajra\DataTables\DataTables;

class FinanceGoodsTransferNoteController extends Controller
{
    use FinanceGlTransactionTrait, FinanceProductStockTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-goods_transfer_note-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-goods_transfer_note-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-goods_transfer_note-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-goods_transfer_note-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-goods_transfer_note-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-goods_transfer_note-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceGoodsTransferNoteHeader::with('goods_transfer_note_details', 'from_branch', 'to_branch', 'goods_transfer_note_details.item');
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
                        if (auth()->user()->can('finance-finance-goods_transfer_note-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-goods_transfer_note-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-goods_transfer_note-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.goods_transfer_note.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-goods_transfer_note-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-goods_transfer_note-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $branches = Branch::whereNot('id', Auth::user()->branch_id)->get();
            $suppliers = FinanceSupplier::where('type', 1)->get();
            $items = FinanceProduct::all();
            return view('finance::goods_transfer_note', compact('branches', 'suppliers', 'items'));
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
    public function store(GoodsTransferNoteRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;

            $goods_transfer_note_header = new FinanceGoodsTransferNoteHeader();
            $goods_transfer_note_header->from_branch_id = $request->from_branch;
            $goods_transfer_note_header->to_branch_id = $request->to_branch;
            $goods_transfer_note_header->supplier_id = $request->supplier_id;
            $goods_transfer_note_header->ref_no = $ref_no;
            $goods_transfer_note_header->total_qty = 0;
            $goods_transfer_note_header->total_amount = 0;
            $goods_transfer_note_header->created_by =  Auth::user()->id;
            $goods_transfer_note_header->created_date = now();
            $goods_transfer_note_header->save();

            $total_qty = 0;
            $total_amount = 0;
            foreach ($request->item as $key => $item) {
                $total_qty += $request->qty[$key];
                $total_amount += $request->gross_amount[$key];
                $goods_transfer_note_detail = new FinanceGoodsTransferNoteDetail();
                $goods_transfer_note_detail->gtn_id = $goods_transfer_note_header->id;
                $goods_transfer_note_detail->item_id = $item;
                $goods_transfer_note_detail->available_qty = $request->available_qty[$key];
                $goods_transfer_note_detail->qty = $request->qty[$key];
                $goods_transfer_note_detail->unit_price = $request->amount[$key];
                $goods_transfer_note_detail->amount = $request->gross_amount[$key];
                $goods_transfer_note_detail->save();

                $item_name = FinanceProduct::findOrFail($item)->name;

                $glArray = [
                    [
                        'gl_account_id' => $goods_transfer_note_detail->item->inventory_gl_id,
                        'transaction_type' => 'DR',
                        'amount' => $request->gross_amount[$key],
                        'branch' => $goods_transfer_note_header->to_branch_id,
                    ],
                    [
                        'gl_account_id' => $goods_transfer_note_detail->item->inventory_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->gross_amount[$key],
                        'branch' => $goods_transfer_note_header->from_branch_id,
                    ]
                ];

                foreach ($glArray as $gl) {
                    $gl_transaction = $this->storeGlTransaction(
                        $gl['gl_account_id'],
                        $gl['branch'],
                        $ref_no,
                        'Goods Transfer from ' . $goods_transfer_note_header->from_branch->name . ' to ' . $goods_transfer_note_header->to_branch->name,
                        $gl['transaction_type'],
                        'GTN',
                        $gl['amount'],
                        ''
                    );

                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                }
            }
            /* Start Inter Bank Transaction */
            $from_branch = $goods_transfer_note_header->from_branch_id;
            $to_branch = $goods_transfer_note_header->to_branch_id;
            $description = 'Goods Transfer from ' . $goods_transfer_note_header->from_branch->name . ' to ' . $goods_transfer_note_header->to_branch->name;
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'DR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'GTNIT', $total_amount);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }
            /* End Inter Bank Transaction */

            $goods_transfer_note_header->total_qty = $total_qty;
            $goods_transfer_note_header->total_amount = $total_amount;
            $goods_transfer_note_header->save();

            DB::commit();
            return response()->json(['message' => 'Successfully Created Goods Transfer Note', 'status' => true]);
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
    public function update(GoodsTransferNoteRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $goods_transfer_note_header = FinanceGoodsTransferNoteHeader::find($id);
            $goods_transfer_note_header->update([
                'updated_date' => now(),
                'updated_by' => Auth::user()->id,
            ]);

            $goods_transfer_note_detail = FinanceGoodsTransferNoteDetail::where('gtn_id', $goods_transfer_note_header->id)->delete();
            $gl_transaction = $this->deleteGlTransaction($goods_transfer_note_header->ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $total_qty = 0;
            $total_amount = 0;
            foreach ($request->item as $key => $item) {
                $total_qty += $request->qty[$key];
                $total_amount += $request->gross_amount[$key];
                $goods_transfer_note_detail = new FinanceGoodsTransferNoteDetail();
                $goods_transfer_note_detail->gtn_id = $goods_transfer_note_header->id;
                $goods_transfer_note_detail->item_id = $item;
                $goods_transfer_note_detail->available_qty = $request->available_qty[$key];
                $goods_transfer_note_detail->qty = $request->qty[$key];
                $goods_transfer_note_detail->unit_price = $request->amount[$key];
                $goods_transfer_note_detail->amount = $request->gross_amount[$key];
                $goods_transfer_note_detail->save();

                $glArray = [
                    [
                        'gl_account_id' => $goods_transfer_note_detail->item->inventory_gl_id,
                        'transaction_type' => 'DR',
                        'amount' => $request->gross_amount[$key],
                        'branch' => $goods_transfer_note_header->to_branch_id,
                    ],
                    [
                        'gl_account_id' => $goods_transfer_note_detail->item->inventory_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->gross_amount[$key],
                        'branch' => $goods_transfer_note_header->from_branch_id,
                    ]
                ];

                foreach ($glArray as $gl) {
                    $gl_transaction = $this->storeGlTransaction(
                        $gl['gl_account_id'],
                        $gl['branch'],
                        $goods_transfer_note_header->ref_no,
                        'Goods Transfer from ' . $goods_transfer_note_header->from_branch->name . ' to ' . $goods_transfer_note_header->to_branch->name,
                        $gl['transaction_type'],
                        'GTN',
                        $gl['amount'],
                        ''
                    );

                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                }
            }
            /* Start Inter Bank Transaction */
            $from_branch = $goods_transfer_note_header->from_branch_id;
            $to_branch = $goods_transfer_note_header->to_branch_id;
            $description = 'Goods Transfer from ' . $goods_transfer_note_header->from_branch->name . ' to ' . $goods_transfer_note_header->to_branch->name;
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'DR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $goods_transfer_note_header->ref_no, $description, 'GTNIT', $total_amount);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }
            /* End Inter Bank Transaction */

            $goods_transfer_note_header->update([
                'total_qty' => $total_qty,
                'total_amount' => $total_amount,
            ]);

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Goods Transfer Note', 'status' => true]);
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
            $goods_transfer_note_header = FinanceGoodsTransferNoteHeader::find($id);
            $goods_transfer_note_header->deleted_by = Auth::user()->id;
            $goods_transfer_note_header->save();

            FinanceGoodsTransferNoteDetail::where('gtn_id', $id)->delete();

            $goods_transfer_note_header->delete();

            $this->deleteGlTransaction($goods_transfer_note_header->ref_no);

            if ($goods_transfer_note_header) {
                return response()->json(['message' => 'Successfully Deleted Goods Transfer Note', 'status' => true], 200);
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
            $goods_transfer_note_header = FinanceGoodsTransferNoteHeader::find($id);
            $goods_transfer_note_header->approve_status = 1;
            $goods_transfer_note_header->approve_comment = $request->reason;
            $goods_transfer_note_header->approved_by = Auth::user()->id;
            $goods_transfer_note_header->approved_date = now();
            $goods_transfer_note_header->save();

            $this->approveOrRejectGlTransaction($goods_transfer_note_header->ref_no, 1);

            foreach ($goods_transfer_note_header->goods_transfer_note_details as $key => $item) {
                $product_stock = $this->productStock(
                    $item->item->inventory_gl_id,
                    $goods_transfer_note_header->from_branch_id,
                    $goods_transfer_note_header->supplier_id,
                    $item->item_id,
                    $item->unit_price,
                    $item->item->sales_amount,
                    $item->qty,
                    'remove',
                    3,
                    $goods_transfer_note_header->id
                );

                if ($product_stock !== true) {
                    DB::rollBack();
                    return response()->json(['message' => $product_stock, 'status' => false], 500);
                }

                $product_stock = $this->productStock(
                    $item->item->inventory_gl_id,
                    $goods_transfer_note_header->to_branch_id,
                    $goods_transfer_note_header->supplier_id,
                    $item->item_id,
                    $item->unit_price,
                    $item->item->sales_amount,
                    $item->qty,
                    'add',
                    3,
                    $goods_transfer_note_header->id
                );
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Approved Goods Transfer Note', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        try {
            $goods_transfer_note_header = FinanceGoodsTransferNoteHeader::find($id);
            $goods_transfer_note_header->approve_status = 0;
            $goods_transfer_note_header->approve_comment = $request->reason;
            $goods_transfer_note_header->rejected_by = Auth::user()->id;
            $goods_transfer_note_header->rejected_date = now();
            $goods_transfer_note_header->save();

            $this->approveOrRejectGlTransaction($goods_transfer_note_header->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Goods Transfer Note', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getItems(Request $request)
    {
        try {
            return FinanceProduct::whereHas('stocks', function ($query) use ($request) {
                $query->where('branch_id', $request->branch_id);
            })->get()->map(function ($product) use ($request) {
                $product->setAttribute('available_qty', $product->getRemainingQtyAttribute($request->branch_id));
                return $product;
            });
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getSupplierItems(Request $request)
    {
        try {
            return FinanceProduct::whereHas('stocks', function ($query) use ($request) {
                $query->where('supplier_id', $request->supplier_id)->where('branch_id', $request->branch_id);
            })->get()->map(function ($product) use ($request) {
                $product->setAttribute('available_qty', $product->getRemainingQtyBySupplier($request->supplier_id));
                return $product;
            });
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
