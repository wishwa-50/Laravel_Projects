<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\LoanChargesTypeRequest;
use Modules\Admin\app\Models\LoanChargesHasProducts;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\Admin\app\Models\MainProducts;
use Yajra\DataTables\Facades\DataTables;

class LoanChargesTypeController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-loan-charges_types-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-loan-charges_types-view|admin-loan-charges_types-update|admin-loan-charges_types-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-loan-charges_types-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-loan-charges_types-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LoanChargesType::with('product', 'product.main_product')
                ->where('deleted', false);

                // dd($data);
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('visible_products', function ($data) {
                        $product = "";
                        foreach ($data->product as $main_pro) {
                            $product .= '   <span class="badge badge-soft-primary ">' . $main_pro->main_product->main_product . '</span>';
                        }
                        return $product;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-loan-charges_types-update')) {
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-edit" data-id="' . $data['id'] . '"><i class="ri ri-edit-2-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-loan-charges_types-delete')) {
                            $buttons .= ' <button title="Delete" class="btn btn-danger btn-sm" onclick="handleDelete(\'' . route('admin.loan_charges_types.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['visible_products', 'action'])
                    ->make(true);
            }
            $products = MainProducts::where('status', 'active')->get();
            $charges = LoanChargesType::with('product')->get();
            return view('admin::Loan.loan_charge_type', compact('products', 'charges'));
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
    public function store(LoanChargesTypeRequest $request)
    {
        DB::beginTransaction();
        try {
            $charge = ['loan_charge'];
            $input = $this->capitalizeFields($request->all(), $charge);
            $input['created_by'] = auth()->user()->id;

            $loanCharge = LoanChargesType::create($input);

            foreach ($request->visible_product as $visible_product) {
                $vProd = new LoanChargesHasProducts();
                $vProd->charges_type_id = $loanCharge->id;
                $vProd->main_product_id = $visible_product;
                $vProd->save();
            }
            DB::commit();
            return response()->json(['message' => 'Loan Charge Created Successfully !', 'status' => true]);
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
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param LoanChargesType $id
     * @return LoanChargesType
     */
    public function edit($id)
    {
        return LoanChargesType::with('product', 'product.main_product')->findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LoanChargesTypeRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $charge = ['loan_charge'];
            $input = $this->capitalizeFields($request->all(), $charge);
            $loanCharge = $this->commonUpdate($id, $input, LoanChargesType::class);
            $loanCharge->product()->delete();
            foreach ($request->visible_product as $visible_product) {
                $vProd = new LoanChargesHasProducts();
                $vProd->charges_type_id = $loanCharge->id;
                $vProd->main_product_id = $visible_product;
                $vProd->save();
            }
            DB::commit();
            return response()->json(['message' => 'Loan Charge Updated Successfully !', 'status' => true]);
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
            $loanCharge = LoanChargesType::findOrFail($id);
            // dd($loanCharge);

             $loanCharge->deleted = true;
            $loanCharge->save();

            return response()->json([
                'message' => 'Successfully marked as deleted.',
                'status'  => true
            ], 200);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'message' => 'Cannot delete this record because it is referenced by other records.',
                    'status' => false
                ], 500);
            }
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
