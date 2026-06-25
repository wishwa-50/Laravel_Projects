<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Http\Requests\FinanceCategoryRequest;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceMainCategory;
use Modules\Finance\app\Models\FinanceSubCategory;
use Yajra\DataTables\DataTables;

class FinanceCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-category-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-category-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-category-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-category-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data =FinanceCategory::with('sub_category', 'sub_category.main_category')->whereHas('sub_category.main_category', function ($query) {
                    $query->whereNot('main_category_type_id', 3);
                });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-category-view')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-category-edit')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        }
                        if (auth()->user()->can('finance-finance-category-delete')) {
                        $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.category.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }

            $main_categories = FinanceMainCategory::whereNot('main_category_type_id', 3)->orderBy('id')->get();
            $sub_categories = FinanceSubCategory::all();
            return view('finance::category',compact('sub_categories', 'main_categories'));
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
    public function store(FinanceCategoryRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $category = new FinanceCategory();
            $category->sub_category_id = $request->sub_category;
            $category->name = $request->category_name;
            $category->code = $category->catCode($request->sub_category);
            $category->save();
            DB::commit();
            return response()->json(['message' => 'Successfully Category Created', 'status' => true]);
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
    public function update(FinanceCategoryRequest $request, $id): \Illuminate\Http\JsonResponse
    {

        DB::beginTransaction();
        try {
            $category = FinanceCategory::find($id);
            $category->update([
                'sub_category_id' => $request->sub_category,
                'name' => $request->category_name
            ]);
            DB::commit();
            return response()->json(['message' => 'Successfully Category Updated', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 200);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $category = FinanceCategory::find($id);
            $category->delete();
            if ($category) {
                return response()->json(['message' => 'Successfully Category deleted', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getCategoryBySubCategory($id)
    {
        return FinanceSubCategory::findOrFail($id)->category;
    }
}
