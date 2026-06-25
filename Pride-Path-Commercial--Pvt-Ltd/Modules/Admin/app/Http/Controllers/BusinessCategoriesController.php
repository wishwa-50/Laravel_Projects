<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\BusinessCategoriesRequest;
use Modules\Admin\app\Models\BusinessCategories;
use Yajra\DataTables\Facades\DataTables;

class BusinessCategoriesController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-main_sector-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-main_sector-view|admin-common-main_sector-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-common-main_sector-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        try {
            if ($request->ajax()) {
                $data = BusinessCategories::all();
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-common-main_sector-update')) {
                        $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-id="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button> ';
                         }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'visible_product'])
                    ->make(true);
            }
            return view('admin::common.business_categories');
        } catch (\Throwable $th) {
            dd($th);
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
    public function store(BusinessCategoriesRequest $request)
    {
        DB::beginTransaction();
        try {
            $categoryName = ['category'];
            $input = $this->capitalizeFields($request->all(), $categoryName);
            $businessCategory = $this->commonCreate($input, BusinessCategories::class);
            DB::commit();
            return response()->json(['message' => 'Main Sector Created Successfully !', 'status' => true]);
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
        return BusinessCategories::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BusinessCategoriesRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $categoryName = ['category'];
            $input = $this->capitalizeFields($request->all(), $categoryName);
            $businessCategory = $this->commonUpdate($id,$input, BusinessCategories::class);
            DB::commit();
            return response()->json(['message' => 'Main Sector Update Successfully !', 'status' => true]);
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
