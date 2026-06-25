<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Http\Requests\FixedAssetMainCategoryRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceFixedAssetMainCategory;
use Modules\Finance\app\Traits\FinanceGLMappingTrait;
use Yajra\DataTables\DataTables;

class FinanceFixedAssetMainCategoryController extends Controller
{
    use FinanceGLMappingTrait;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-fixed_asset_main-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-fixed_asset_main-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-fixed_asset_main-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-fixed_asset_main-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceFixedAssetMainCategory::with('disposal_controller', 'disposal_income');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-fixed_asset_main-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-fixed_asset_main-edit')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        }
                        if (auth()->user()->can('finance-finance-fixed_asset_main-delete')) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.fixed_asset_main.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $disposalControllerGls = $this->getGlMapping('fixedAssetMain', 'disposalControllerGls');
            $disposalIncomeGls = $this->getGlMapping('fixedAssetMain', 'disposalIncomeGls');
            return view('finance::fixed_asset_main', compact('disposalControllerGls', 'disposalIncomeGls'));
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
    public function store(FixedAssetMainCategoryRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $fixed_asset_main_category = new FinanceFixedAssetMainCategory();
            $fixed_asset_main_category->name = $request->main_category_name;
            $fixed_asset_main_category->disposal_controller = $request->disposal_controller;
            $fixed_asset_main_category->disposal_income = $request->disposal_income;
            $fixed_asset_main_category->created_by = Auth::user()->id;
            $fixed_asset_main_category->created_date = now()->format('Y-m-d H:i:s');
            $fixed_asset_main_category->save();
            DB::commit();
            return response()->json(['message' => 'Successfully Created Fixed Asset Main Category', 'status' => true]);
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
    public function update(FixedAssetMainCategoryRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $fixed_asset_main_category = FinanceFixedAssetMainCategory::find($id);
            $fixed_asset_main_category->update([
                'name' => $request->main_category_name,
                'disposal_controller' => $request->disposal_controller,
                'disposal_income' => $request->disposal_income,
            ]);
            DB::commit();
            return response()->json(['message' => 'Successfully Updated Fixed Asset Main Category', 'status' => true]);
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
            $fixed_asset_main_category = FinanceFixedAssetMainCategory::find($id);
            $fixed_asset_main_category->deleted_by = Auth::user()->id;
            $fixed_asset_main_category->save();
            $fixed_asset_main_category->delete();
            if ($fixed_asset_main_category) {
                return response()->json(['message' => 'Successfully Deleted Fixed Asset Main Category', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
