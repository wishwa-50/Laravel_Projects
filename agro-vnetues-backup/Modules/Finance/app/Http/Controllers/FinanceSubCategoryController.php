<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Http\Requests\SubCategoryRequest;
use Modules\Finance\app\Models\FinanceMainCategory;
use Modules\Finance\app\Models\FinanceSubCategory;
use Yajra\DataTables\DataTables;


class FinanceSubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-sub_category-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-sub_category-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-sub_category-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-sub_category-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data =FinanceSubCategory::with('main_category')->whereHas('main_category', function ($query) {
                    $query->whereNot('main_category_type_id', 3);
                });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-sub_category-view')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-sub_category-edit')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        }
                        if (auth()->user()->can('finance-finance-sub_category-delete')) {
                        $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.sub_category.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }

            $main_categorys = FinanceMainCategory::whereNot('main_category_type_id', 3)->orderBy('id')->get();
            return view('finance::subcategory',compact('main_categorys'));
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
    public function store(SubCategoryRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $subcategory = new FinanceSubCategory();
            $subcategory->main_category_id = $request->main_category;
            $subcategory->name = $request->sub_category_name;
            $subcategory->code = $subcategory->subCatCode($request->main_category);
            $subcategory->save();
            DB::commit();
            return response()->json(['message' => 'Successfully Created', 'status' => true]);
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
    public function update(SubCategoryRequest $request, $id): \Illuminate\Http\JsonResponse
    {

        DB::beginTransaction();
        try {
            $subcategory = FinanceSubCategory::find($id);
            $subcategory->update([
                'main_category_id' => $request->main_category,
                'name' => $request->sub_category_name
            ]);
            DB::commit();
            return response()->json(['message' => 'Successfully Updated', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th->getMessage());
            return response()->json(['message' => 'Something went wrong. Contact your admin.'], 200);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $subcategory = FinanceSubCategory::find($id);
            $subcategory->delete();
            if ($subcategory) {
                return response()->json(['message' => 'successfully deleted', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getSubCategoryByMainCategory($id)
    {
        return FinanceMainCategory::findOrFail($id)->sub_category;
    }
}
