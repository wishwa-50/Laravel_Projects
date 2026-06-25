<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Admin\app\Http\Requests\ChargesTypeAllocateAmountRequest;
use Modules\Admin\app\Models\ChargesTypeAllocateAmount;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\Admin\app\Models\MainProducts;
use Yajra\DataTables\Facades\DataTables;

class AllocateAmountForChargesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = ChargesTypeAllocateAmount::with('product', 'charges_type');
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-id="' . $data['id'] . '">Edit</button>';
                        $buttons .= ' <button class="btn btn-danger btn-sm btnDelete" data-id="' . $data['id'] . '">Delete</button>';
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $chargeTypes = LoanChargesType::with('product', 'product.main_product')->get();
            $products = MainProducts::all();
            return view('admin::allocate_ammount_for_charge', compact('products', 'chargeTypes'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
        $products = MainProducts::all();
        $chargeTypes = LoanChargesType::with('product', 'product.main_product')->get();
        return view('admin::allocate_ammount_for_charge', compact('products', 'chargeTypes'));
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
    public function store(ChargesTypeAllocateAmountRequest $request)
    {
        try {
            $cagesAmount = new ChargesTypeAllocateAmount();
            $cagesAmount->product = $request->product;
            $cagesAmount->charges_type = $request->charges_type;
            $cagesAmount->pay_method = $request->pay_method;
            $cagesAmount->amount = $request->amount;
            $cagesAmount->created_by = auth()->user()->id;
            $cagesAmount->save();
            return response()->json(['message' => 'success', 'status' => true], 200);
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }

    /**
     * Show the specified resource.
     */
    public
    function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public
    function edit($id)
    {
        return ChargesTypeAllocateAmount::with('product', 'charges_type')->findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public
    function update(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        try {
            $cagesAmount = ChargesTypeAllocateAmount::findOrFail($id);
            $cagesAmount->product = $request->product;
            $cagesAmount->charges_type = $request->charges_type;
            $cagesAmount->pay_method = $request->pay_method;
            $cagesAmount->amount = $request->amount;
            $cagesAmount->created_by = auth()->user()->id;
            $cagesAmount->update();
            return response()->json(['message' => 'success', 'status' => true], 200);
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public
    function destroy($id)
    {
        try {
            $cagesAmount = ChargesTypeAllocateAmount::findOrFail($id);
            $cagesAmount->deleted_by = auth()->user()->id;
            $cagesAmount->update();
            $cagesAmount->delete();
            return response()->json(['message' => 'success', 'status' => true], 200);
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }
}
