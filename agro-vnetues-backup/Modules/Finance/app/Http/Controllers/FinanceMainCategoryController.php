<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Models\FinanceMainCategoryType;
use Modules\Finance\app\Models\FinanceMainCategory;
use Modules\Finance\app\Http\Requests\MainCategoryRequest;
use Modules\Finance\app\Models\FinanceSubCategory;
use Yajra\DataTables\DataTables;

class FinanceMainCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-main_category-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-main_category-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-main_category-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-main_category-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data =FinanceMainCategory::with('main_category_type')->whereNot('main_category_type_id', 3);
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-main_category-view')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-main_category-edit')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        }
                        if (auth()->user()->can('finance-finance-main_category-delete')) {
                        $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.main_category.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }

            $types = FinanceMainCategoryType::whereNot('id', 3)->get();
            return view('finance::maincategory',compact('types'));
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
    public function store(MainCategoryRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $maincategory = new FinanceMainCategory();
            $maincategory->main_category_type_id = $request->main_category_type;
            $maincategory->name = $request->main_category_name;
            $maincategory->code = $maincategory->mainCatCode();
            $maincategory->save();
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
    public function update(MainCategoryRequest $request, $id): \Illuminate\Http\JsonResponse
    {

        DB::beginTransaction();
        try {
            $maincategory = FinanceMainCategory::find($id);
            $maincategory->update([
                'main_category_type_id' => $request->main_category_type,
                'name' => $request->main_category_name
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
            $maincategory = FinanceMainCategory::find($id);
            $maincategory->delete();
            if ($maincategory) {
                return response()->json(['message' => 'successfully deleted', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
