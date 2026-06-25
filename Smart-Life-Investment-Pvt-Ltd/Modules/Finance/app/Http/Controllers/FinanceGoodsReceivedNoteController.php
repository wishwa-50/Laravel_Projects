<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Http\Requests\GoodsReceivedNoteRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceGoodsReceivedNoteDetail;
use Modules\Finance\app\Models\FinanceGoodsReceivedNoteHeader;
use Modules\Finance\app\Models\FinanceProduct;
use Modules\Finance\app\Models\FinanceProductStock;
use Modules\Finance\app\Models\FinancePurchaseOrderDetail;
use Modules\Finance\app\Models\FinancePurchaseOrderHeader;
use Modules\Finance\app\Models\FinanceSupplier;
use Modules\Finance\app\Traits\FinanceGLMappingTrait;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\Finance\app\Traits\FinanceProductStockTrait;
use stdClass;
use Yajra\DataTables\DataTables;

class FinanceGoodsReceivedNoteController extends Controller
{
    use FinanceGlTransactionTrait, FinanceProductStockTrait, FinanceGLMappingTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-goods_received_note-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-goods_received_note-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-goods_received_note-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-goods_received_note-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-goods_received_note-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-goods_received_note-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceGoodsReceivedNoteHeader::with('goods_received_note_details', 'supplier', 'gl_account', 'goods_received_note_details.item', 'po', 'branch');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($data) {
                        return $data->branch->name ?? '';
                    })
                    ->addColumn('supplier', function ($data) {
                        return $data->supplier->name ?? '';
                    })
                    ->addColumn('gl_account', function ($data) {
                        return $data->gl_account->name ?? '';
                    })
                    ->addColumn('po', function ($data) {
                        return $data->po->po_number ?? '';
                    })
                    ->addColumn('return_amount', function ($data) {
                        return $data->return_amount;
                    })
                    ->addColumn('paid_amount', function ($data) {
                        return $data->paid_amount;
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
                    ->addColumn('paid_status', function ($item) {
                        if ($item->is_paid === 0) {
                            return '<span class="badge bg-warning">Not Paid</span>';
                        } elseif ($item->is_paid === 1) {
                            return '<span class="badge bg-success">Paid</span>';
                        } else {
                            return '<span class="badge bg-info">???</span>';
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
                        if (auth()->user()->can('finance-finance-goods_received_note-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-goods_received_note-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-goods_received_note-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.goods_received_note.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-goods_received_note-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-goods_received_note-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'paid_status', 'status'])
                    ->make(true);
            }
            $suppliers = FinanceSupplier::where('type', 1)->get();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            $items = FinanceProduct::all();
            $grn_no = FinanceGoodsReceivedNoteHeader::generateGrnNo();
            $pos = FinancePurchaseOrderHeader::where('approve_status', 1)
                ->where('grn_completed', false)
                ->get();
            $taxGls = $this->getGlMapping('grn', 'taxGls');
            $shippingCostGls = $this->getGlMapping('grn', 'shippingCostGls');
            return view('finance::goods_received_note', compact('suppliers', 'gls', 'items', 'pos', 'grn_no', 'taxGls', 'shippingCostGls'));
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
    public function store(GoodsReceivedNoteRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;

            $purchase_order = FinancePurchaseOrderHeader::find($request->po_id);

            $goods_received_note_header = new FinanceGoodsReceivedNoteHeader();
            $goods_received_note_header->branch_id = $purchase_order->branch_id;
            $goods_received_note_header->grn_no = $request->grn_no;
            $goods_received_note_header->grn_date = $request->grn_date;
            $goods_received_note_header->supplier_id = $request->supplier_id;
            $goods_received_note_header->gl_id = $request->gl_id;
            $goods_received_note_header->po_id = $request->po_id;
            $goods_received_note_header->bill_no = $request->bill_no;
            $goods_received_note_header->reference = $request->reference;
            $goods_received_note_header->tax_rate = $request->tax_rate;
            $goods_received_note_header->total_cost = $request->total_cost;
            $goods_received_note_header->shipping_cost = $request->shipping_cost;
            $goods_received_note_header->tax = $request->tax;
            $goods_received_note_header->tax_gl_id = $request->tax_gl_id;
            $goods_received_note_header->shipping_gl_id = $request->shipping_gl_id;
            $goods_received_note_header->ref_no = $ref_no;
            $goods_received_note_header->total_qty = 0;
            $goods_received_note_header->total_amount = $request->total_amount;
            $goods_received_note_header->is_paid = 0;
            $goods_received_note_header->created_by =  Auth::user()->id;
            $goods_received_note_header->created_date = now();
            $goods_received_note_header->save();

            $total_qty = 0;
            $glArray = [];
            foreach ($request->item as $key => $item) {
                $total_qty += $request->qty[$key];
                $goods_received_note_detail = new FinanceGoodsReceivedNoteDetail();
                $goods_received_note_detail->grn_id = $goods_received_note_header->id;
                $goods_received_note_detail->item_id = $item;
                $goods_received_note_detail->request_qty = $request->request_qty[$key];
                $goods_received_note_detail->qty = $request->qty[$key];
                $goods_received_note_detail->available_qty = $request->qty[$key];
                $goods_received_note_detail->unit_price = $request->amount[$key];
                // $goods_received_note_detail->discount = $request->discount[$key];
                $goods_received_note_detail->amount = $request->gross_amount[$key];
                $goods_received_note_detail->tax_amount = $request->tax_amount[$key];
                $goods_received_note_detail->ora = $request->ora[$key] ?? NULL;
                $goods_received_note_detail->ula = $request->ula[$key] ?? NULL;
                $goods_received_note_detail->save();

                // $purchase_order_detail = FinancePurchaseOrderDetail::where('purchase_order_id', $request->po_id)->where('item_id', $item)->first();
                // $purchase_order_detail->remaining_qty -= $request->qty[$key];
                // $purchase_order_detail->save();

                $glArray[] = [
                    [
                        'gl_account_id' => $goods_received_note_detail->item->inventory_gl_id,
                        'transaction_type' => 'DR',
                        'amount' => $request->gross_amount[$key] + (float)$request->tax_amount[$key],
                    ],
                ];
            }

            $goods_received_note_header->total_qty = $total_qty;
            $goods_received_note_header->save();

            if ($request->is_partial_grn == 1) {
                $purchase_order->grn_completed = false;
            } else {
                $purchase_order->grn_completed = true;
            }
            $purchase_order->save();

            if ($request->tax_gl_id && $request->tax > 0) {
                $glArray[] = [
                    [
                        'gl_account_id' => $request->tax_gl_id,
                        'transaction_type' => 'CR',
                        'amount' => $request->tax,
                    ],

                ];
            }

            if ($request->shipping_gl_id && $request->shipping_cost > 0) {
                $glArray[] = [
                    [
                        'gl_account_id' => $request->shipping_gl_id,
                        'transaction_type' => 'DR',
                        'amount' => $request->shipping_cost,
                    ],
                ];
            }

            $glArray[] = [
                [
                    'gl_account_id' => $goods_received_note_header->supplier->gl_id,
                    'transaction_type' => 'CR',
                    'amount' => $request->total_amount,
                ],
            ];

            foreach ($glArray as $glGroup) {
                foreach ($glGroup as $gl) {
                    $gl_transaction = $this->storeGlTransaction(
                        $gl['gl_account_id'],
                        $goods_received_note_header->branch_id,
                        $ref_no,
                        $goods_received_note_header->reference,
                        $gl['transaction_type'],
                        'GRN',
                        $gl['amount'],
                        ''
                    );

                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                    /* Start Inter Bank Transaction */
                    $from_branch = auth()->user()->branch_id;
                    $to_branch = $purchase_order->branch_id;
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = $gl['transaction_type'];
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $goods_received_note_header->reference, 'GRNIT', $gl['amount']);

                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* End Inter Bank Transaction */
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Created Goods Received Note', 'status' => true]);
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
    public function update(GoodsReceivedNoteRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $goods_received_note_header = FinanceGoodsReceivedNoteHeader::find($id);
            $goods_received_note_header->update([
                'grn_date' => $request->grn_date,
                'supplier_id' => $request->supplier_id,
                'gl_id' => $request->gl_id,
                'bill_no' => $request->bill_no,
                'tax_rate' => $request->tax_rate,
                'reference' => $request->reference,
                'total_cost' => $request->total_cost,
                'shipping_cost' => $request->shipping_cost,
                'tax' => $request->tax,
                'total_amount' => $request->total_amount,
                'tax_gl_id' => $request->tax_gl_id,
                'shipping_gl_id' => $request->shipping_gl_id,
                'updated_date' => now(),
                'updated_by' => Auth::user()->id,
            ]);

            $goods_received_note_detail = FinanceGoodsReceivedNoteDetail::where('grn_id', $goods_received_note_header->id)->delete();

            $gl_transaction = $this->deleteGlTransaction($goods_received_note_header->ref_no);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $glArray = [];
            $total_qty = 0;
            foreach ($request->item as $key => $item) {
                $total_qty += $request->qty[$key];
                $goods_received_note_detail = new FinanceGoodsReceivedNoteDetail();
                $goods_received_note_detail->grn_id = $goods_received_note_header->id;
                $goods_received_note_detail->item_id = $item;
                $goods_received_note_detail->request_qty = $request->request_qty[$key];
                $goods_received_note_detail->qty = $request->qty[$key];
                $goods_received_note_detail->unit_price = $request->amount[$key];
                $goods_received_note_detail->available_qty = $request->qty[$key];
                // $goods_received_note_detail->discount = $request->discount[$key];
                $goods_received_note_detail->amount = $request->gross_amount[$key];
                $goods_received_note_detail->tax_amount = $request->tax_amount[$key];
                $goods_received_note_detail->ora = $request->ora[$key] ?? NULL;
                $goods_received_note_detail->ula = $request->ula[$key] ?? NULL;
                $goods_received_note_detail->save();

                $glArray[] = [
                    [
                        'gl_account_id' => $goods_received_note_detail->item->inventory_gl_id,
                        'transaction_type' => 'DR',
                        'amount' => $request->gross_amount[$key],
                    ],
                ];
            }

            $goods_received_note_header->update([
                'total_qty' => $total_qty,
            ]);

            $purchase_order = FinancePurchaseOrderHeader::find($goods_received_note_header->po_id);

            if ($request->is_partial_grn == 1) {
                $purchase_order->grn_completed = false;
            } else {
                $purchase_order->grn_completed = true;
            }
            $purchase_order->save();

            if ($request->tax_gl_id) {
                $glArray[] = [
                    [
                        'gl_account_id' => $request->tax_gl_id,
                        'transaction_type' => 'DR',
                        'amount' => $request->tax,
                    ],

                ];
            }

            if ($request->shipping_gl_id) {
                $glArray[] = [
                    [
                        'gl_account_id' => $request->shipping_gl_id,
                        'transaction_type' => 'DR',
                        'amount' => $request->shipping_cost,
                    ],
                ];
            }

            $glArray[] = [
                [
                    'gl_account_id' => $goods_received_note_header->supplier->gl_id,
                    'transaction_type' => 'CR',
                    'amount' => $request->total_amount,
                ],
            ];

            foreach ($glArray as $glGroup) {
                foreach ($glGroup as $gl) {
                    $gl_transaction = $this->storeGlTransaction(
                        $gl['gl_account_id'],
                        $goods_received_note_header->branch_id,
                        $goods_received_note_header->ref_no,
                        $goods_received_note_header->reference,
                        $gl['transaction_type'],
                        'GRN',
                        $gl['amount'],
                        ''
                    );

                    if (!$gl_transaction['success']) {
                        return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                    }

                    /* Start Inter Bank Transaction */
                    $from_branch = auth()->user()->branch_id;
                    $to_branch = $purchase_order->branch_id;
                    if ($from_branch != $to_branch) {
                        $from_branch_transaction_type = $gl['transaction_type'];
                        $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $goods_received_note_header->ref_no, $goods_received_note_header->reference, 'GRNIT', $gl['amount']);

                        if (!$interBranchGlTransaction['success']) {
                            return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                        }
                    }
                    /* End Inter Bank Transaction */
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Goods Received Note', 'status' => true]);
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
        DB::beginTransaction();
        try {
            $goods_received_note_header = FinanceGoodsReceivedNoteHeader::find($id);
            $goods_received_note_header->deleted_by = Auth::user()->id;
            $goods_received_note_header->save();

            FinanceGoodsReceivedNoteDetail::where('grn_id', $id)->delete();

            $goods_received_note_header->delete();

            $this->deleteGlTransaction($goods_received_note_header->ref_no);

            if ($goods_received_note_header) {
                DB::commit();
                return response()->json(['message' => 'Successfully Deleted Goods Received Note', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function approve(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $goods_received_note_header = FinanceGoodsReceivedNoteHeader::find($id);
            $goods_received_note_header->approve_status = 1;
            $goods_received_note_header->approve_comment = $request->reason;
            $goods_received_note_header->approved_by = Auth::user()->id;
            $goods_received_note_header->approved_date = now();
            $goods_received_note_header->save();

            $this->approveOrRejectGlTransaction($goods_received_note_header->ref_no, 1);

            $purchase_order = FinancePurchaseOrderHeader::find($goods_received_note_header->po_id);
            $purchase_order->shipping_cost_blns -= $goods_received_note_header->shipping_cost;
            $purchase_order->save();

            $purchase_order_detail = FinancePurchaseOrderDetail::where('purchase_order_id', $goods_received_note_header->po_id);
            foreach ($goods_received_note_header->goods_received_note_details as $key => $item) {
                $purchase_order_detail = $purchase_order_detail->where('item_id', $item->item_id)->first();
                $purchase_order_detail->grn_blns = $purchase_order_detail->grn_blns - $item->qty;
                $purchase_order_detail->save();

                $product_stock = $this->ProductStock(
                    $item->item->inventory_gl_id,
                    $goods_received_note_header->branch_id,
                    $goods_received_note_header->supplier_id,
                    $item->item_id,
                    $item->unit_price,
                    $item->item->sales_amount,
                    $item->qty,
                    'add',
                    1,
                    $goods_received_note_header->id
                );

                if ($product_stock !== true) {
                    DB::rollBack();
                    return response()->json(['message' => $product_stock, 'status' => false], 500);
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Approved Goods Received Note', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $goods_received_note_header = FinanceGoodsReceivedNoteHeader::find($id);
            $goods_received_note_header->approve_status = 0;
            $goods_received_note_header->reject_comment = $request->reason;
            $goods_received_note_header->rejected_by = Auth::user()->id;
            $goods_received_note_header->rejected_date = now();
            $goods_received_note_header->save();

            $this->approveOrRejectGlTransaction($goods_received_note_header->ref_no, 0);

            DB::commit();
            return response()->json(['message' => 'Successfully Rejected Goods Received Note', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getItems($id)
    {
        $grn_header = FinanceGoodsReceivedNoteHeader::with('goods_received_note_details')->find($id);
        $details = $grn_header->goods_received_note_details;
        $tax_rate = $grn_header->tax_rate;

        $items = [];
        foreach ($details as $key => $entry) {
            $itemObject = new stdClass;
            $itemObject->id = $entry->item->id;
            $itemObject->name = $entry->item->product_name;
            $itemObject->amount = $entry->item->sales_amount;
            $itemObject->qty = $entry->qty;
            $itemObject->available_qty = $entry->available_qty;
            $itemObject->tax_rate = $tax_rate;
            $itemObject->cost_amount = $entry->unit_price;

            $items[] = $itemObject;
        }

        return response()->json($items);
    }
}
