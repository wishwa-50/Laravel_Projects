<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Http\Requests\ModuleGlMappingRequest;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceMainCategory;
use Modules\Finance\app\Models\FinanceModuleGlMapping;
use Modules\Finance\app\Models\FinanceSubCategory;
use Yajra\DataTables\DataTables;

class FinanceModuleGlMappingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-gl_mapping-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:finance-finance-gl_mapping-view|finance-finance-gl_mapping-update|finance-finance-gl_mapping-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-gl_mapping-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:finance-finance-gl_mapping-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceModuleGlMapping::all();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-gl_mapping-view')) {
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show btnView m-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-gl_mapping-update')) {
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-edit btnEdit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-2-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-gl_mapping-delete') && $data->is_default != 1) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete m-1" onclick="handleDelete(\'' . route('finance.finance_gl_mapping.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $glMainCategories = FinanceMainCategory::whereNotIn('id', [6, 7])->get();
            $glSubCategories = FinanceSubCategory::whereNotIn('main_category_id', [6, 7])->get();
            $glCategories = FinanceCategory::whereHas('sub_category', fn($q) => $q->whereNotIn('main_category_id', [6, 7]))->get();
            return view('finance::gl_mapping', compact('glCategories', 'glMainCategories', 'glSubCategories'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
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
    public function store(ModuleGlMappingRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->all();
            $data['created_by'] = auth()->user()->id;
            $gl_mapping = FinanceModuleGlMapping::create($data);
            DB::commit();
            return response()->json(['message' => 'Finance GL Mapping Created Successfully ', 'status' => true]);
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
     */
    public function edit($id)
    {
        return view('admin::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ModuleGlMappingRequest $request, FinanceModuleGlMapping $finance_gl_mapping): JsonResponse
    {
        DB::beginTransaction();
        try {
            $finance_gl_mapping->update($request->all());
            DB::commit();
            return response()->json(['message' => 'Finance GL Mapping Updated Successfully ', 'status' => true]);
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
        //
    }

    public function getSubCategories(Request $request)
    {
        try {
            $subCategories = FinanceSubCategory::whereIn('main_category_id', $request->main_category_ids)->get();
            return response()->json(['data' => $subCategories, 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getCategories(Request $request)
    {
        try {
            $categories = FinanceCategory::whereIn('sub_category_id', $request->sub_category_ids)->get();
            return response()->json(['data' => $categories, 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
