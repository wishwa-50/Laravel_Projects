<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Http\Requests\SupplierRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceSupplier;
use Modules\Finance\app\Traits\FinanceGLMappingTrait;
use Yajra\DataTables\DataTables;

class FinanceSupplierController extends Controller
{
    use FinanceGLMappingTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-supplier-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-supplier-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-supplier-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-supplier-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceSupplier::with('gl_account');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-supplier-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-supplier-edit')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        }
                        if (auth()->user()->can('finance-finance-supplier-delete')) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.supplier.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $gls = $this->getGlMapping('supplier', 'allSupplierGls');
            return view('finance::supplier', compact('gls'));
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
    public function store(SupplierRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $supplier = new FinanceSupplier();
            $supplier->name = $request->name;
            $supplier->pv_nic_no = $request->pv_nic_no;
            $supplier->address = $request->address;
            $supplier->type = $request->type;
            $supplier->gl_id = $request->gl_id;
            $supplier->contact_no = $request->contact_no;
            $supplier->e_mail = $request->e_mail;
            $supplier->created_by = Auth::user()->id;
            $supplier->save();
            DB::commit();
            return response()->json(['message' => 'Successfully Created Suppliers', 'status' => true]);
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
    public function update(SupplierRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $supplier = FinanceSupplier::find($id);
            $supplier->update([
                'name' => $request->name,
                'pv_nic_no' => $request->pv_nic_no,
                'address' => $request->address,
                'type' => $request->type,
                'gl_id' => $request->gl_id,
                'contact_no' => $request->contact_no,
                'e_mail' => $request->e_mail,
                'updated_by' => Auth::user()->id,
            ]);
            DB::commit();
            return response()->json(['message' => 'Successfully Updated Suppliers', 'status' => true]);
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
            $supplier = FinanceSupplier::find($id);
            $supplier->deleted_by = Auth::user()->id;
            $supplier->save();
            $supplier->delete();
            if ($supplier) {
                return response()->json(['message' => 'Successfully Deleted Suppliers', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getGls($id)
    {
        try {
            return FinanceSupplier::find($id)->gl_account;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getGrns($id)
    {
        try {
            return FinanceSupplier::find($id)->grns;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getGlAccounts(Request $request)
    {
        try {
            if ($request->type == 'trade') {
                $supplierType = 'tradeSupplierGls';
            } else {
                $supplierType = 'otherSupplierGls';
            }
            $gl_accounts = $this->getGlMapping('supplier', $supplierType);
            return response()->json(['gl_accounts' => $gl_accounts, 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
