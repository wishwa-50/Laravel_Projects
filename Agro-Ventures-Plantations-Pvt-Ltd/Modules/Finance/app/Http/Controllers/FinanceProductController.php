<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Http\Requests\ProductRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceProduct;
use Modules\Finance\app\Traits\FinanceGLMappingTrait;
use Yajra\DataTables\DataTables;

class FinanceProductController extends Controller
{
    use FinanceGLMappingTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-finance_products-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-finance_products-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-finance_products-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-finance_products-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceProduct::all();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('product_type', function ($model) {
                        if ($model->product_type == 1) {
                            return 'Raw Materials';
                        } elseif ($model->product_type == 2) {
                            return 'Finish Goods';
                        } elseif ($model->product_type == 3) {
                            return 'Consumables';
                        } elseif ($model->product_type == 4) {
                            return 'Fixed Assets';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-finance_products-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-finance_products-edit')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        }
                        if (auth()->user()->can('finance-finance-finance_products-delete')) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.finance_products.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $productCode = FinanceProduct::generateProductCode();
            $inventoryGls = $this->getGlMapping('product', 'productInventoryGls');
            $cogsGls = $this->getGlMapping('product', 'productCostGls');
            $salesGls = $this->getGlMapping('product', 'productSalesGls');
            return view('finance::products', compact('inventoryGls', 'cogsGls', 'salesGls', 'productCode'));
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
    public function store(ProductRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $product = new FinanceProduct();
            $product->product_name = $request->product_name;
            $product->product_code = $request->product_code;
            $product->product_type = $request->product_type;
            $product->cost_amount = $request->cost_amount;
            $product->sales_amount = $request->sales_amount;
            $product->minimum_qty = $request->minimum_qty;
            $product->unit_type = $request->unit_type;
            $product->inventory_gl_id = $request->inventory_gl_id;
            $product->cogs_gl_id = $request->cogs_gl_id;
            $product->sales_gl_id = $request->sales_gl_id;
            $product->tax_applicable = $request->tax_applicable ?? 0;
            $product->created_by = Auth::user()->id;
            $product->save();
            DB::commit();
            return response()->json(['message' => 'Successfully Created Products', 'status' => true]);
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
    public function update(ProductRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $product = FinanceProduct::find($id);
            $product->update([
                'product_name' => $request->product_name,
                'product_type' => $request->product_type,
                'cost_amount' => $request->cost_amount,
                'sales_amount' => $request->sales_amount,
                'minimum_qty' => $request->minimum_qty,
                'unit_type' => $request->unit_type,
                'inventory_gl_id' => $request->inventory_gl_id,
                'cogs_gl_id' => $request->cogs_gl_id,
                'sales_gl_id' => $request->sales_gl_id,
                'tax_applicable' => $request->tax_applicable,
                'updated_by' => Auth::user()->id,
            ]);
            DB::commit();
            return response()->json(['message' => 'Successfully Updated Products', 'status' => true]);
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
            $product = FinanceProduct::find($id);
            $product->deleted_by = Auth::user()->id;
            $product->save();
            $product->delete();
            if ($product) {
                return response()->json(['message' => 'Successfully Deleted Products', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getProductsGlAccounts(Request $request)
    {
        try {
            if ($request->product_type == 4) {
                $glAccounts = $this->getGlMapping('product', 'fixedAssetInventoryGls');
            } else {
                $glAccounts = $this->getGlMapping('product', 'productInventoryGls');
            }
            return response()->json(['data' => $glAccounts, 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getPrices(Request $request)
    {
        try {
            $prices = FinanceProduct::find($request->item_id);
            return response()->json(['data' => $prices, 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getAvailableQty(Request $request)
    {
        try {
            $product = FinanceProduct::find($request->item_id);
            $available_qty = $product->getCostPriceRemainingQty($request->cost_price);
            return response()->json(['available_qty' => $available_qty, 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
