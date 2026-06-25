<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Http\Requests\FixedAssetSubCategoryRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceFixedAssetMainCategory;
use Modules\Finance\app\Models\FinanceFixedAssetSubCategory;
use Yajra\DataTables\DataTables;

class FinanceFixedAssetSubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-fixed_asset_sub-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-fixed_asset_sub-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-fixed_asset_sub-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-fixed_asset_sub-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data =FinanceFixedAssetSubCategory::with('fa_main_category');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-fixed_asset_sub-view')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-fixed_asset_sub-edit')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        }
                        if (auth()->user()->can('finance-finance-fixed_asset_sub-delete')) {
                        $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.fixed_asset_sub.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $fa_main_categories = FinanceFixedAssetMainCategory::all();
            return view('finance::fixed_asset_sub', compact('fa_main_categories'));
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
    public function store(FixedAssetSubCategoryRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $fixed_asset_sub_category = new FinanceFixedAssetSubCategory();
            $fixed_asset_sub_category->name = $request->sub_category_name;
            $fixed_asset_sub_category->main_category = $request->main_category;
            $fixed_asset_sub_category->created_by = Auth::user()->id;
            $fixed_asset_sub_category->created_date = now()->format('Y-m-d H:i:s');
            $fixed_asset_sub_category->save();
            DB::commit();
            return response()->json(['message' => 'Successfully Created Fixed Asset Sub Category', 'status' => true]);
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
    public function update(FixedAssetSubCategoryRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $fixed_asset_sub_category = FinanceFixedAssetSubCategory::find($id);
            $fixed_asset_sub_category->update([
                'name' => $request->sub_category_name,
                'main_category' => $request->main_category,
            ]);
            DB::commit();
            return response()->json(['message' => 'Successfully Updated Fixed Asset Sub Category', 'status' => true]);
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
            $fixed_asset_sub_category = FinanceFixedAssetSubCategory::find($id);
            $fixed_asset_sub_category->deleted_by = Auth::user()->id;
            $fixed_asset_sub_category->save();
            $fixed_asset_sub_category->delete();
            if ($fixed_asset_sub_category) {
                return response()->json(['message' => 'Successfully Deleted Fixed Asset Sub Category', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
