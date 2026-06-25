<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PawnigSubCategory;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\PawningSubCategoryRequest;
use Modules\Admin\app\Models\PawningCategory;
use Modules\Admin\app\Models\PawningSubCategory;
use Yajra\DataTables\Facades\DataTables;

class PawningSubCategoryController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-pawning-pawning_sub_category-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-pawning-pawning_sub_category-view|admin-pawning-pawning_sub_category-update|admin-pawning-pawning_sub_category-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-pawning-pawning_sub_category-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-pawning-pawning_sub_category-delete', ['only' => ['destroy']]);
    }


    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = PawningSubCategory::with('pawning_category.pawning_type');
                    return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                         if (auth()->user()->can('admin-pawning-pawning_sub_category-view')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                         }
                         if (auth()->user()->can('admin-pawning-pawning_sub_category-update')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-fill"></i></button> ';
                         }
                         if (auth()->user()->can('admin-pawning-pawning_sub_category-delete')) {
                                $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('admin.pawning_sub_category.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                         }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $category=PawningCategory::all();
            return view('admin::pawning.pawning_sub_category',[
                'category' => $category
            ]);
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
    public function store(PawningSubCategoryRequest $request)
    {
        DB::beginTransaction();
        try {
            $sub_categoey = $this->commonCreate($request->all(), PawningSubCategory::class);
            DB::commit();
            if ($sub_categoey) {
                return response()->json(['message' => 'Pawning Sub Category Created Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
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
    public function update(PawningSubCategoryRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $pawningCategory = $this->commonUpdate($id,$request->all(), PawningSubCategory::class);
            DB::commit();
            if ($pawningCategory) {
                return response()->json(['message' => 'Pawning Sub Category Updated Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $pawningSubCategory = PawningSubCategory::findOrFail($id);
            $pawningSubCategory->delete();
            return response()->json(['message' => 'success', 'status' => true],200);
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
