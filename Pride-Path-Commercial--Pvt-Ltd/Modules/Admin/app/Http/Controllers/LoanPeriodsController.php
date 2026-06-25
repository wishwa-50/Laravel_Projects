<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\LoanPeriodsRequest;
use Modules\Admin\app\Models\LoanPeriodHasProducts;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Admin\app\Models\MainProducts;
use Yajra\DataTables\DataTables;

class LoanPeriodsController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-loan-period-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-loan-period-view|admin-loan-period-update|admin-loan-period-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-loan-period-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-loan-period-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LoanPeriods::with('visible_products', 'visible_products.main_product');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('visible_products', function ($data) {
                        $product = "";
                        foreach ($data->visible_products as $main_pro) {
                            $product .= '   <span class="badge badge-soft-primary ">' . $main_pro->main_product->main_product . '</span>';
                        }
                        return $product;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-loan-period-update')) {
                        $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-id="' . $data['id'] . '"><i class="ri ri-edit-2-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-loan-period-delete')) {
                        $buttons .= ' <button title="Delete" class="btn btn-danger btn-sm" onclick="handleDelete(\'' . route('admin.loan_period.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';

                        }
                        return $buttons;
                    })
                    ->rawColumns(['visible_products', 'action'])
                    ->make(true);
            }
            $products = MainProducts::where('status', 'active')->get();
            return view('admin::Loan.loan_period', compact('products'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LoanPeriodsRequest $request)
    {
        DB::beginTransaction();
        try {
            $attributes = [
                'type' => $request->type,
                'period' => $request->period,
            ];

            $period_exists = LoanPeriods::where('type',$request->type)->where('period',$request->period)->first();
            if($period_exists){
                return response()->json(['message' => 'This combination of period and type already exists', 'status' => false], 500);
            }
            $values = $request->all();

            $period = LoanPeriods::updateOrCreate($attributes, $values);

            if (empty($request->visible_product)) {
                return response()->json(['message' => 'Need to Select Visible Product!', 'status' => false], 500);
            }

            // Remove existing product associations
            LoanPeriodHasProducts::where('period_id', $period->id)->delete();

            foreach ($request->visible_product as $visible_product) {
                $vProd = new LoanPeriodHasProducts();
                $vProd->period_id = $period->id;
                $vProd->main_product_id = $visible_product;
                $vProd->save();
            }

            DB::commit();
            return response()->json(['message' => 'Loan Period Created Successfully', 'status' => true], 200);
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
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return LoanPeriods::with('visible_products')->findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LoanPeriodsRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $attributes = [
                'type' => $request->type,
                'period' => $request->period,
            ];
            $period_exists = LoanPeriods::where('id','!=',$id)->where('type',$request->type)->where('period',$request->period)->first();
            if($period_exists){
                return response()->json(['message' => 'This combination of period and type already exists', 'status' => false], 500);
            }
            $values = $request->all();

            // Find the existing period record
            $period = LoanPeriods::findOrFail($id);
            $period->update($values);

            if (empty($request->visible_product)) {
                return response()->json(['message' => 'Need to Select Visible Product!', 'status' => false], 500);
            }

            // Remove existing product associations
            LoanPeriodHasProducts::where('period_id', $period->id)->delete();

            foreach ($request->visible_product as $visible_product) {
                $vProd = new LoanPeriodHasProducts();
                $vProd->period_id = $period->id;
                $vProd->main_product_id = $visible_product;
                $vProd->save();
            }

            DB::commit();
            return response()->json(['message' => 'Loan Period Updated Successfully', 'status' => true], 200);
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
        DB::beginTransaction();
        try {
            $period = LoanPeriods::findOrFail($id);
            $period->delete();
            $period->visible_products()->delete();
            DB::commit();
            return response()->json(['message' => 'success', 'status' => true], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th->getMessage());
        }
    }
}
