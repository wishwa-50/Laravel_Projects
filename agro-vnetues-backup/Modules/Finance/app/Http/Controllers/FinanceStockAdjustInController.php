<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Http\Requests\StockAdjustInRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceProduct;
use Modules\Finance\app\Models\FinanceProductStock;
use Modules\Finance\app\Models\FinanceStockAdjustInDetail;
use Modules\Finance\app\Models\FinanceStockAdjustInHeader;
use Modules\Finance\app\Models\FinanceSupplier;
use Modules\Finance\app\Traits\FinanceGLMappingTrait;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\Finance\app\Traits\FinanceProductStockTrait;
use Yajra\DataTables\DataTables;

class FinanceStockAdjustInController extends Controller
{
    use FinanceProductStockTrait, FinanceGlTransactionTrait, FinanceGLMappingTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-stock_adjust_in-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-stock_adjust_in-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-stock_adjust_in-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-stock_adjust_in-delete', ['only' => ['destroy']]);
        $this->middleware('permission:finance-finance-stock_adjust_in-approve', ['only' => ['approve']]);
        $this->middleware('permission:finance-finance-stock_adjust_in-reject', ['only' => ['reject']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceStockAdjustInHeader::with('stock_adjust_in_detail', 'stock_adjust_in_detail.item');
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
                        if (auth()->user()->can('finance-finance-stock_adjust_in-')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if ($data->approve_status === null) {
                            if (auth()->user()->can('finance-finance-stock_adjust_in-edit')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-stock_adjust_in-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.stock_adjust_in.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                            }
                            if (auth()->user()->can('finance-finance-stock_adjust_in-approve')) {
                                $buttons .= ' <button class="btn btn-outline-success btn-sm btn-approve" data-id=\'' . $data['id'] . '\'><i class="ri-check-fill"></i></button> ';
                            }
                            if (auth()->user()->can('finance-finance-stock_adjust_in-reject')) {
                                $buttons .= ' <button class="btn btn-outline-danger btn-sm btn-reject" data-id=\'' . $data['id'] . '\'><i class="ri-close-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            $suppliers = FinanceSupplier::where('type', 1)->get();
            $gls = $this->getGlMapping('stockAdjustIn', 'stockAdjustInGls');
            $items = FinanceProduct::all();
            return view('finance::stock_adjust_in', compact('suppliers', 'items', 'gls'));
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
    public function store(StockAdjustInRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;

            $stock_adjust_in_header = new FinanceStockAdjustInHeader();
            $stock_adjust_in_header->branch_id = Auth::user()->branch_id;
            $stock_adjust_in_header->type = $request->type;
            $stock_adjust_in_header->gl_id = $request->gl_id;
            $stock_adjust_in_header->supplier_id = $request->supplier_id;
            $stock_adjust_in_header->ref_no = $ref_no;
            $stock_adjust_in_header->reference = $request->reference;
            $stock_adjust_in_header->total_qty = 0;
            $stock_adjust_in_header->total_amount = 0;
            $stock_adjust_in_header->created_by =  Auth::user()->id;
            $stock_adjust_in_header->created_date = now();
            $stock_adjust_in_header->save();

            $total_qty = 0;
            $total_amount = 0;
            foreach ($request->item as $key => $item) {
                $total_qty += $request->qty[$key];
                $total_amount += $request->gross_amount[$key];
                $stock_adjust_in_detail = new FinanceStockAdjustInDetail();
                $stock_adjust_in_detail->stock_adjust_in_id = $stock_adjust_in_header->id;
                $stock_adjust_in_detail->item_id = $item;
                $stock_adjust_in_detail->qty = $request->qty[$key];
                $stock_adjust_in_detail->amount = $request->gross_amount[$key];
                // $stock_adjust_in_detail->serial_no = $request->serial_no[$key];
                $stock_adjust_in_detail->save();

                if ($request->type == 1) {
                    $transaction_type = 'DR';
                } else {
                    $transaction_type = 'CR';
                }

                $gl_transaction = $this->storeGlTransaction(
                    $stock_adjust_in_detail->item->inventory_gl_id,
                    $stock_adjust_in_header->branch_id,
                    $ref_no,
                    $stock_adjust_in_header->reference,
                    $transaction_type,
                    'SAD',
                    $request->gross_amount[$key],
                    ''
                );

                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }
            }

            if ($request->type == 1) {
                $transaction_type = 'CR';
            } else {
                $transaction_type = 'DR';
            }

            $gl_transaction = $this->storeGlTransaction(
                $stock_adjust_in_header->gl_id,
                $stock_adjust_in_header->branch_id,
                $ref_no,
                $stock_adjust_in_header->reference,
                $transaction_type,
                'SAD',
                $total_amount,
                ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            $stock_adjust_in_header->total_qty = $total_qty;
            $stock_adjust_in_header->total_amount = $total_amount;
            $stock_adjust_in_header->save();

            DB::commit();
            return response()->json(['message' => 'Successfully Created Stock Adjust In', 'status' => true]);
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
    public function update(StockAdjustInRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $stock_adjust_in_header = FinanceStockAdjustInHeader::find($id);
            $stock_adjust_in_header->update([
                'updated_date' => now(),
                'updated_by' => Auth::user()->id,
            ]);

            $stock_adjust_in_detail = FinanceStockAdjustInDetail::where('stock_adjust_in_id', $stock_adjust_in_header->id)->delete();

            $total_qty = 0;
            $total_amount = 0;
            foreach ($request->item as $key => $item) {
                $total_qty += $request->qty[$key];
                $total_amount += $request->gross_amount[$key];
                $stock_adjust_in_detail = new FinanceStockAdjustInDetail();
                $stock_adjust_in_detail->stock_adjust_in_id = $stock_adjust_in_header->id;
                $stock_adjust_in_detail->item_id = $item;
                $stock_adjust_in_detail->qty = $request->qty[$key];
                $stock_adjust_in_detail->amount = $request->gross_amount[$key];
                // $stock_adjust_in_detail->serial_no = $request->serial_no[$key];
                $stock_adjust_in_detail->save();
            }

            $stock_adjust_in_header->update([
                'total_qty' => $total_qty,
                'total_amount' => $total_amount,
            ]);

            DB::commit();
            return response()->json(['message' => 'Successfully Updated Stock Adjust In', 'status' => true]);
        } catch (\Throwable $e) {
            dd($e);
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
            $stock_adjust_in_header = FinanceStockAdjustInHeader::find($id);
            $stock_adjust_in_header->deleted_by = Auth::user()->id;
            $stock_adjust_in_header->save();

            FinanceStockAdjustInDetail::where('stock_adjust_in_id', $id)->delete();

            $stock_adjust_in_header->delete();
            if ($stock_adjust_in_header) {
                return response()->json(['message' => 'Successfully Deleted Stock Adjust In', 'status' => true], 200);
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
            $stock_adjust_in_header = FinanceStockAdjustInHeader::find($id);
            $stock_adjust_in_header->approve_status = 1;
            $stock_adjust_in_header->approve_comment = $request->reason;
            $stock_adjust_in_header->approved_by = Auth::user()->id;
            $stock_adjust_in_header->approved_date = now();
            $stock_adjust_in_header->save();

            $this->approveOrRejectGlTransaction($stock_adjust_in_header->ref_no, 1);

            foreach ($stock_adjust_in_header->stock_adjust_in_detail as $key => $item) {
                $product_stock = $this->productStock(
                    $item->item->inventory_gl_id,
                    $stock_adjust_in_header->branch_id,
                    $stock_adjust_in_header->supplier_id,
                    $item->item_id,
                    $item->amount / $item->qty,
                    $item->item->sales_amount,
                    $item->qty > 0 ? $item->qty : $item->qty * (-1),
                    $item->qty > 0 ? 'add' : 'remove',
                    4,
                    $stock_adjust_in_header->id
                );

                if ($product_stock !== true) {
                    DB::rollBack();
                    return response()->json(['message' => $product_stock, 'status' => false], 500);
                }
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Approved Stock Adjust In', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reject(Request $request, $id)
    {
        try {
            $stock_adjust_in_header = FinanceStockAdjustInHeader::find($id);
            $stock_adjust_in_header->approve_status = 0;
            $stock_adjust_in_header->reject_comment = $request->reason;
            $stock_adjust_in_header->rejected_by = Auth::user()->id;
            $stock_adjust_in_header->rejected_date = now();
            $stock_adjust_in_header->save();

            $this->approveOrRejectGlTransaction($stock_adjust_in_header->ref_no, 0);

            return response()->json(['message' => 'Successfully Rejected Stock Adjust In', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getSupplierProducts($id)
    {
        try {
            $product_ids = FinanceProductStock::where([['supplier_id', $id]])->pluck('product_id');
            $products = FinanceProduct::whereIn('id', $product_ids)->get();
            return $products;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getGls($id)
    {
        try {
            if ($id == 1) {
                $mainCategoryId = 4;
            } elseif ($id == 2) {
                $mainCategoryId = 5;
            }
            $gl_accounts = FinanceChartOfAccount::whereHas('sub_category', function ($q) use ($mainCategoryId) {
                $q->where('main_category_id', $mainCategoryId);
            })->get();
            return $gl_accounts;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
