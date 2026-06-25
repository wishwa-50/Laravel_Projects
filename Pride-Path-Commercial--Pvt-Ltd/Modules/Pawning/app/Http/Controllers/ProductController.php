<?php

namespace Modules\pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Admin\app\Models\PawningCategory;
use Modules\Admin\app\Models\PawningKT;
use Modules\Admin\app\Models\PawningSubCategory;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceEntryPostingCategory;
use Modules\Pawning\app\Http\Requests\ProductRequest;
use Modules\Pawning\app\Models\PawningProductGLMapping;
use Modules\Pawning\app\Models\Product;
use Modules\Pawning\app\Models\ProductHasCharge;
use Modules\Pawning\app\Models\ProductHasEarlySettlementFee;
use Modules\Pawning\app\Models\ProductHasPeriod;
use Modules\Pawning\app\Models\ProductHasRate;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:pawning-pawningproduct_master-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:pawning-pawning-product_master-view', ['only' => ['index', 'show']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Product::with('periods.period_name', 'rates', 'early_settlements', 'charges','glAccounts');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('period', function ($data) {
                        $periodNames = [];
                        foreach ($data->periods as $pe) {
                            $periodNames[] = $pe->period_name->period;
                        }
                        return implode('<br>', $periodNames);
                    })
                    ->addColumn('advance_amount', function ($data) {
                        $advance_amount = [];
                        foreach ($data->periods as $pe) {
                            $advance_amount[] = $pe->advance_amount;
                        }
                        return implode('<br>', $advance_amount);
                    })
                    ->addColumn('interest_rate', function ($data) {
                        $interest_rate = [];
                        foreach ($data->periods as $pe) {
                            $interest_rate[] = $pe->interest_rate;
                        }
                        return implode('<br>', $interest_rate);
                    })
                    ->addColumn('days_from', function ($data) {
                        if (count($data->rates) > 0) {
                            return $data->rates[0]->days_from;
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('days_to', function ($data) {
                        if (count($data->rates) > 0) {
                            return $data->rates[0]->days_to;
                        } else {
                            return null;
                        }
                    })
                    ->addColumn('action', function ($data) {
                        if (auth()->user()->can('pawning-product-product_master-edit')) {
                            $buttons = '';
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-fill"></i></button> ';
                            return  $buttons;
                        }
                    })

                    ->rawColumns(['period', 'advance_amount', 'interest_rate', 'days_from', 'days_to', 'action'])
                    ->make(true);
            }
            $periods = LoanPeriods::with('visible_products')
                ->whereHas('visible_products', function ($query) {
                    $query->where('main_product_id', 5);
                })->orderBy('period', 'asc')->get();
            $charges = LoanChargesType::with('product')
                ->whereHas('product', function ($query) {
                    $query->where('main_product_id', 5);
                })->get();
            $glCategories = FinanceCategory::all();
            $glAccounts = FinanceChartOfAccount::all();
            $items = FinanceEntryPostingCategory::where('is_npl', 0)->where('is_saving', 0)->get();
            $npl_items = FinanceEntryPostingCategory::where('is_npl', 1)->where('is_saving', 0)->get();
            return view('pawning::product.index', ['charges' => $charges, 'periods' => $periods, 'glCategories' => $glCategories, 'glAccounts' => $glAccounts, 'items' => $items, 'npl_items' => $npl_items]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $period = LoanPeriods::with('visible_products')
            ->whereHas('visible_products', function ($query) {
                $query->where('main_product_id', 5);
            })->orderBy('period', 'asc')->get();
        $charges = LoanChargesType::with('product')
            ->whereHas('product', function ($query) {
                $query->where('main_product_id', 5);
            })->get();

        return view('pawning::product.create', [
            'period' => $period,
            'charges' => $charges
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        DB::beginTransaction();
        try {

            $requestData = $request->all();
            $requestDataArray = $request->all();
            // dd($requestDataArray);
            $product = Product::create($requestDataArray);
            if ($product) {

                if (!empty(array_filter($requestData['period_id'], function ($value) {
                    return $value !== null;
                }))) {
                    $period_id = $request->period_id;
                    $advance_amount = $request->advance_amount;
                    $interest_rate = $request->interest_rate;
                    $over_due_rate = $request->over_due_rate;
                    for ($i = 0; $i < count($period_id); $i++) {
                        $periods = ProductHasPeriod::create([
                            'product_id' => $product->id,
                            'period_id' => $period_id[$i],
                            'advance_amount' => $advance_amount[$i],
                            'interest_rate' => $interest_rate[$i],
                            'over_due_rate' => $over_due_rate[$i],
                        ]);
                    }
                }
                if (!empty(array_filter($requestData['lower_range'], function ($value) {
                    return $value !== null;
                }))) {
                    $lower_range = $request->lower_range;
                    $upper_range = $request->upper_range;
                    $early_settlement_fee = $request->early_settlement_fee;
                    for ($i = 0; $i < count($early_settlement_fee); $i++) {
                        $periods = ProductHasEarlySettlementFee::create([
                            'product_id' => $product->id,
                            'lower_range' => $lower_range[$i],
                            'upper_range' => $upper_range[$i],
                            'early_settlement_fee' => $early_settlement_fee[$i],
                        ]);
                    }
                }
                if (!empty(array_filter($requestData['charjes_id'], function ($value) {
                    return $value !== null;
                }))) {

                    $charges = $request->charjes_id;
                    $amount = $request->value;
                    for ($i = 0; $i < count($charges); $i++) {
                        $charges_type = LoanChargesType::find($charges[$i]);
                        $saveCharges = ProductHasCharge::create([
                            'product_id' => $product->id,
                            'charge_id' => $charges[$i],
                            'amount' => $amount[$i],
                            'charges_type' => str_replace(' ', '_', strtolower($charges_type->loan_charges_types)),
                            'value_type' => $request->{'value_type_' . $i},
                        ]);
                    }
                }
                if (!empty(array_filter($requestData['rate'], function ($value) {
                    return $value !== null;
                }))) {
                    for ($i = 0; $i < count($request->daysFrom); $i++) {
                        $saveRate = ProductHasRate::create([
                            'product_id' => $product->id,
                            'days_from' => $request->daysFrom[$i],
                            'days_to' => $request->daysTo[$i],
                            'rate' => $request->rate[$i],
                            'is_bulk' => $request->is_bulk == "on" ? 1 : 0,
                        ]);
                    }
                }
                // dd($request->all());
                 if ($request->entry_posting_id) {
                    foreach ($request->entry_posting_id as $key => $value) {
                        $productGLMapping = PawningProductGLMapping::create([
                            'product_id' => $product->id,
                            'entry_posting_id' => $value,
                            'gl_category_id' => $request->gl_category[$key],
                            'gl_id' => $request->gl_account[$key],
                            'is_npl' => 0,
                            'status' => 1,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }

                if ($request->npl_entry_posting_id) {
                    foreach ($request->npl_entry_posting_id as $key => $value) {
                        $productGLMapping = PawningProductGLMapping::create([
                            'product_id' => $product->id,
                            'entry_posting_id' => $value,
                            'gl_category_id' => $request->npl_gl_category[$key],
                            'gl_id' => $request->npl_gl_account[$key],
                            'is_npl' => 1,
                            'status' => 1,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }

                DB::commit();
                return response()->json(['message' => 'Product created successfully', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('pawning::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('pawning::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, $id)
    {
        DB::beginTransaction();
        try {

            $requestData = $request->all();
            $requestDataArray = $request->all();
            $product = Product::find($id);
            $product->update($requestDataArray);
            $product->periods()->delete();
            $product->early_settlements()->delete();
            $product->charges()->delete();
            $product->rates()->delete();
            $product->glAccounts()->delete();
            if ($product) {

                if (!empty(array_filter($requestData['period_id'], function ($value) {
                    return $value !== null;
                }))) {
                    $period_id = $request->period_id;
                    $advance_amount = $request->advance_amount;
                    $interest_rate = $request->interest_rate;
                    $over_due_rate = $request->over_due_rate;
                    for ($i = 0; $i < count($period_id); $i++) {
                        $periods = ProductHasPeriod::create([
                            'product_id' => $product->id,
                            'period_id' => $period_id[$i],
                            'advance_amount' => $advance_amount[$i],
                            'interest_rate' => $interest_rate[$i],
                            'over_due_rate' => $over_due_rate[$i],
                        ]);
                    }
                }
                if (!empty(array_filter($requestData['lower_range'], function ($value) {
                    return $value !== null;
                }))) {
                    $lower_range = $request->lower_range;
                    $upper_range = $request->upper_range;
                    $early_settlement_fee = $request->early_settlement_fee;
                    for ($i = 0; $i < count($early_settlement_fee); $i++) {
                        $periods = ProductHasEarlySettlementFee::create([
                            'product_id' => $product->id,
                            'lower_range' => $lower_range[$i],
                            'upper_range' => $upper_range[$i],
                            'early_settlement_fee' => $early_settlement_fee[$i],
                        ]);
                    }
                }
                if (!empty(array_filter($requestData['charjes_id'], function ($value) {
                    return $value !== null;
                }))) {

                    $charges = $request->charjes_id;
                    $amount = $request->value;
                    for ($i = 0; $i < count($charges); $i++) {
                        $charges_type = LoanChargesType::find($charges[$i]);
                        $saveCharges = ProductHasCharge::create([
                            'product_id' => $product->id,
                            'charge_id' => $charges[$i],
                            'amount' => $amount[$i],
                            'charges_type' => str_replace(' ', '_', strtolower($charges_type->loan_charges_types)),
                            'value_type' => $request->{'value_type_' . $i},
                        ]);
                    }
                }
                if (!empty(array_filter($requestData['rate'], function ($value) {
                    return $value !== null;
                }))) {
                    for ($i = 0; $i < count($request->daysFrom); $i++) {
                        $saveRate = ProductHasRate::create([
                            'product_id' => $product->id,
                            'days_from' => $request->daysFrom[$i],
                            'days_to' => $request->daysTo[$i],
                            'rate' => $request->rate[$i],
                            'is_bulk' => $request->is_bulk == "on" ? 1 : 0,
                        ]);
                    }
                }

                 if ($request->entry_posting_id) {
                    foreach ($request->entry_posting_id as $key => $value) {
                        $productGLMapping = PawningProductGLMapping::create([
                            'product_id' => $product->id,
                            'entry_posting_id' => $value,
                            'gl_category_id' => $request->gl_category[$key],
                            'gl_id' => $request->gl_account[$key],
                            'is_npl' => 0,
                            'status' => 1,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }

                if ($request->npl_entry_posting_id) {
                    foreach ($request->npl_entry_posting_id as $key => $value) {
                        $productGLMapping = PawningProductGLMapping::create([
                            'product_id' => $product->id,
                            'entry_posting_id' => $value,
                            'gl_category_id' => $request->npl_gl_category[$key],
                            'gl_id' => $request->npl_gl_account[$key],
                            'is_npl' => 1,
                            'status' => 1,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }

                DB::commit();
                return response()->json(['message' => 'Product updated successfully', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function get_product_data($id)
    {
        try {
            $data = Product::with('periods.period_name', 'rates', 'early_settlements', 'charges.charge')->orderBy('id', 'ASC')->where('id', $id)->first();
            return response()->json(['product' =>  $data]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function get_period($id)
    {
        try {
            $periods_dtl = [];
            if ($id) {
                $periods = ProductHasPeriod::with('period_name')->where('product_id', $id)->get();
                $periods_dtl = $periods;
            }
            return response()->json(['periods_dtl' => $periods_dtl]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function get_interest_rates(Request $request)
    {
        try {
            $periods = ProductHasPeriod::where('product_id',$request->product_id)->where('period_id', $request->period_id)->first();
            $periods_dtl = $periods ? $periods : null;
            return response()->json(['periods_dtl' => $periods_dtl]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_categories($id)
    {
        try {
            $categories_dtl = [];
            if ($id) {
                $categories = PawningCategory::where('pawning_type', $id)->get();
                $categories_dtl = $categories ? $categories : null;
            }
            return response()->json(['data' => $categories_dtl]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function get_sub_categories($id)
    {
        try {
            $sub_categories_dtl = [];
            if ($id) {
                $sub_categories = PawningSubCategory::where('pawning_category_id', $id)->get();
                $sub_categories_dtl = $sub_categories ? $sub_categories : null;
            }
            return response()->json(['data' => $sub_categories_dtl]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_actual_ct_of_gold($id)
    {
        try {
            $pawning_kts = [];
            if ($id) {
                $kts = PawningKT::find($id);
                $pawning_kts = $kts ? $kts : null;
            }
            return response()->json(['data' => $pawning_kts]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
