<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\BusinessSubCategoriesRequest;
use Modules\Admin\app\Models\BusinessCategories;
use Modules\Admin\app\Models\BusinessSubCategories;
use Yajra\DataTables\Facades\DataTables;

class BusinessSubCategoriesController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-sub_sector-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-sub_sector-view|admin-common-sub_sector-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-common-sub_sector-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = BusinessSubCategories::with('category');
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-common-sub_sector-update')) {
                        $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-id="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button> ';
                         }
                        return $buttons;
                    })
                    ->rawColumns(['action'])->make(true);
            }
            $categories = BusinessCategories::all();
            return view('admin::common.business_sub_categories', compact('categories'));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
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
    public function store(BusinessSubCategoriesRequest $request)
    {
        DB::beginTransaction();
        try {
            $businessSubCategoryName = ['sub_category'];
            $input = $this->capitalizeFields($request->all(), $businessSubCategoryName);
            $businessSubCategory = $this->commonCreate($input, BusinessSubCategories::class);
            DB::commit();
            if ($businessSubCategory)
            return response()->json(['message' => 'Sub Sector Created Successfully!', 'status' => true]);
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
        return BusinessSubCategories::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BusinessSubCategoriesRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $businessSubCategoryName = ['sub_category'];
            $input = $this->capitalizeFields($request->all(), $businessSubCategoryName);
            $businessSubCategory = $this->commonUpdate($id, $input, BusinessSubCategories::class);
            DB::commit();
            if ($businessSubCategory)
            return response()->json(['message' => 'Sub Sector Updated Successfully!', 'status' => true]);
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
}
