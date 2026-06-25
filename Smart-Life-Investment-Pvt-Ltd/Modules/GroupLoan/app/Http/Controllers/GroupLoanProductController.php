<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceEntryPostingCategory;
use Modules\GroupLoan\app\Http\Requests\GroupLoanProductRequest;
use Modules\GroupLoan\app\Models\GroupLoanProduct;
use Modules\GroupLoan\app\Models\GroupLoanProductGlMapping;
use Modules\GroupLoan\app\Models\GroupLoanProductHasCharge;
use Modules\GroupLoan\app\Models\GroupLoanProductHasPeriod;
use Modules\GroupLoan\app\Models\GroupLoanProductHasSaving;
use Yajra\DataTables\DataTables;

class GroupLoanProductController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-product-product-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:micro_loan-product-product-view|micro_loan-product-product-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:micro_loan-product-product-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = GroupLoanProduct::with('periods.period_data', 'charges.charge', 'savings', 'glAccounts');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('period', function ($data) {
                        $periodNames = [];
                        foreach ($data->periods as $pe) {
                            $periodNames[] = $pe->period_data?->period;
                        }
                        return implode('<br>', $periodNames);
                    })
                    ->addColumn('product_range', function ($data) {
                        $ranges = [];
                        foreach ($data->periods as $pe) {
                            $ranges[] = number_format($pe->lower_range, 2,) . ' < ' . number_format($pe->upper_range);
                        }
                        $output = implode('<br>', $ranges);
                        return $output;
                    })
                    ->addColumn('interest_rate', function ($data) {
                        $interest_rate = [];
                        foreach ($data->periods as $pe) {
                            $interest_rate[] = $pe->interest_rate . '%';
                        }
                        return implode('<br>', $interest_rate);
                    })
                    ->addColumn('product_charges', function ($data) {
                        $charges = [];
                        foreach ($data->charges as $cha) {
                            $charges[$cha->charge->loan_charge] = $cha->value;
                        }
                        $output = '';
                        foreach ($charges as $charge => $amount) {
                            $output .= $charge . ' -> ' . number_format($amount, 2) . "<br>";
                        }
                        return $output;
                    })
                    ->addColumn('product_charges_type', function ($data) {
                        $charges = [];
                        foreach ($data->charges as $cha) {
                            $charges[] = $cha->value_type;
                        }
                        return implode('<br>', $charges);
                    })
                    ->addColumn('savings', function ($data) {
                        if (isset($data->savings) && isset($data->savings[0])) {
                            return $data->savings[0]->amount;
                        } else {
                            return 0;
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('micro_loan-product-product-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-fill"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['period', 'product_range', 'interest_rate', 'product_charges', 'product_charges_type', 'savings', 'action'])
                    ->make(true);
            }
            $charges = LoanChargesType::with('product')
                ->whereHas('product', function ($query) {
                    $query->where('main_product_id', 4);
                })
                ->get();
            $periods = LoanPeriods::with('visible_products')
                ->whereHas('visible_products', function ($query) {
                    $query->where('main_product_id', 4);
                })
                ->get();

            $glCategories = FinanceCategory::all();
            $glAccounts = FinanceChartOfAccount::all();
            $items = FinanceEntryPostingCategory::where('is_npl', 0)->where('is_saving', 0)->get();
            $npl_items = FinanceEntryPostingCategory::where('is_npl', 1)->where('is_saving', 0)->get();
            return view('grouploan::Product.index', ['charges' => $charges, 'periods' => $periods, 'glCategories' => $glCategories, 'glAccounts' => $glAccounts, 'items' => $items, 'npl_items' => $npl_items]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupLoanProductRequest $request)
    {
        try {
            for ($i = 0; $i < count($request->period_id); $i++)
                if ($request->period_id[$i] == null) {
                    return response()->json(['message' => 'The Period field is required.', 'status' => false], 500);
                }
            for ($i = 0; $i < count($request->lower_range); $i++)
                if ($request->lower_range[$i] == null) {
                    return response()->json(['message' => 'The Lower Range field is required.', 'status' => false], 500);
                }
            for ($i = 0; $i < count($request->upper_range); $i++)
                if ($request->upper_range[$i] == null) {
                    return response()->json(['message' => 'The Upper Range field is required.', 'status' => false], 500);
                }

            for ($i = 0; $i < count($request->interest_rate); $i++)
                if ($request->interest_rate[$i] == null) {
                    return response()->json(['message' => 'The Interest Rate field is required.', 'status' => false], 500);
                }
            for ($i = 0; $i < count($request->charjes_id); $i++)
                if ($request->charjes_id[$i] == null) {
                    return response()->json(['message' => 'The Charges Type field is required.', 'status' => false], 500);
                }
            for ($i = 0; $i < count($request->value); $i++)
                if ($request->value[$i] == null) {
                    return response()->json(['message' => 'The value field is required.', 'status' => false], 500);
                }
            $requestData = $request->all();
            $requestData['created_by'] = auth()->user()->id;
            DB::beginTransaction();
            $product = GroupLoanProduct::create($requestData);
            if ($product) {
                if (!empty(array_filter($requestData['period_id'], function ($value) {
                    return $value !== null;
                }))) {
                    $period_id = $request->period_id;
                    $lower_range = $request->lower_range;
                    $upper_range = $request->upper_range;
                    $interest_rate = $request->interest_rate;
                    $over_due_rate = $request->over_due_rate;
                    $facility_no_id = 1;
                    for ($i = 0; $i < count($period_id); $i++) {
                        $periods = GroupLoanProductHasPeriod::create([
                            'product_id' => $product->id,
                            'period_id' => $period_id[$i],
                            'facility_no' => $facility_no_id++,
                            'lower_range' => $lower_range[$i],
                            'upper_range' => $upper_range[$i],
                            'interest_rate' => $interest_rate[$i],
                            'od_rate' => $over_due_rate[$i],
                        ]);
                    }
                }
                if (!empty(array_filter($requestData['charjes_id'], function ($value) {
                    return $value !== null;
                }))) {
                    $charges = $request->charjes_id;
                    $value = $request->value;
                    $value_type = $request->value_type;
                    for ($i = 0; $i < count($charges); $i++) {
                        $saveCharges = GroupLoanProductHasCharge::create([
                            'product_id' => $product->id,
                            'charge_id' => $charges[$i],
                            'value' => $value[$i],
                            'value_type' => $request->{'value_type_' . $i}
                        ]);
                    }
                }
                if (!empty($requestData['saving_amount'])) {

                    $saving = GroupLoanProductHasSaving::create([
                        'product_id' => $product->id,
                        'amount' => $requestData['saving_amount'],
                    ]);
                }

                if ($request->entry_posting_id) {
                    foreach ($request->entry_posting_id as $key => $value) {
                        $productGLMapping = GroupLoanProductGlMapping::create([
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
                        $productGLMapping = GroupLoanProductGlMapping::create([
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
                return response()->json(['message' => 'Product Created Successfully', 'status' => true], 200);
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
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('grouploan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $product = GroupLoanProduct::findOrFail($id);
            return response()->json(['data' => $product], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GroupLoanProductRequest $request, $id)
    {
        try {
            //            for($i=0;$i<count($request->period_id);$i++)
            //            if($request->period_id[$i]==null){
            //                return response()->json(['message' => 'The Period field is required.', 'status' => false], 500);
            //            }
            //            for($i=0;$i<count($request->lower_range);$i++)
            //            if($request->lower_range[$i]==null){
            //                return response()->json(['message' => 'The Lower Range field is required.', 'status' => false], 500);
            //            }
            //            for($i=0;$i<count($request->upper_range);$i++)
            //            if($request->upper_range[$i]==null){
            //                return response()->json(['message' => 'The Upper Range field is required.', 'status' => false], 500);
            //            }
            //
            //            for($i=0;$i<count($request->interest_rate);$i++)
            //            if($request->interest_rate[$i]==null){
            //                return response()->json(['message' => 'The Interest Rate field is required.', 'status' => false], 500);
            //            }
            //            for($i=0;$i<count($request->charjes_id);$i++)
            //            if($request->charjes_id[$i]==null){
            //                return response()->json(['message' => 'The Charges Type field is required.', 'status' => false], 500);
            //            }
            //            for($i=0;$i<count($request->value);$i++)
            //            if($request->value[$i]==null){
            //                return response()->json(['message' => 'The value field is required.', 'status' => false], 500);
            //            }
            $requestData = $request->all();
            $requestData['updated_by'] = auth()->user()->id;
            DB::beginTransaction();
            $product = GroupLoanProduct::findOrFail($id);
            $product->update($requestData);
            $product->periods()->delete();
            $product->charges()->delete();
            $product->savings()->delete();
            $product->glAccounts()->delete();
            if ($product) {
                if (!empty(array_filter($requestData['period_id'], function ($value) {
                    return $value !== null;
                }))) {
                    $period_id = $request->period_id;
                    $lower_range = $request->lower_range;
                    $upper_range = $request->upper_range;
                    $interest_rate = $request->interest_rate;
                    $over_due_rate = $request->over_due_rate;
                    $facility_no_id = 1;
                    for ($i = 0; $i < count($period_id); $i++) {
                        $periods = GroupLoanProductHasPeriod::create([
                            'product_id' => $product->id,
                            'period_id' => $period_id[$i],
                            'facility_no' => $facility_no_id++,
                            'lower_range' => $lower_range[$i],
                            'upper_range' => $upper_range[$i],
                            'interest_rate' => $interest_rate[$i],
                            'od_rate' => $over_due_rate[$i],
                        ]);
                    }
                }
                if (isset($requestData['charjes_id']) && !empty(array_filter($requestData['charjes_id'], function ($value) {
                    return $value !== null;
                }))) {
                    $charges = $requestData['charjes_id'];
                    $value = $requestData['value'];
                    for ($i = 0; $i < count($charges); $i++) {
                        $saveCharges = GroupLoanProductHasCharge::create([
                            'product_id' => $product->id,
                            'charge_id' => $charges[$i],
                            'value' => $value[$i],
                            'value_type' => $request->{'value_type_' . $i}
                        ]);
                    }
                }
                if (!empty($requestData['saving_amount'])) {

                    $saving = GroupLoanProductHasSaving::create([
                        'product_id' => $product->id,
                        'amount' => $requestData['saving_amount'],
                    ]);
                }

                if ($request->entry_posting_id) {
                    foreach ($request->entry_posting_id as $key => $value) {
                        $productGLMapping = GroupLoanProductGlMapping::updateOrCreate([
                            'product_id' => $product->id,
                            'entry_posting_id' => $value,
                        ],[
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
                        $productGLMapping = GroupLoanProductGlMapping::updateOrCreate([
                            'product_id' => $product->id,
                            'entry_posting_id' => $value,
                        ], [
                            'gl_category_id' => $request->npl_gl_category[$key],
                            'gl_id' => $request->npl_gl_account[$key],
                            'is_npl' => 1,
                            'status' => 1,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }
                DB::commit();
                return response()->json(['message' => 'Product Updated Successfully', 'status' => true], 200);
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
}
