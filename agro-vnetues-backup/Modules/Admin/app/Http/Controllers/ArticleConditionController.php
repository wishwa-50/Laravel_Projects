<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\ArticleConditionRequest;
use Modules\Admin\app\Models\ArticleCondition;
use Yajra\DataTables\Facades\DataTables;

class ArticleConditionController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-pawning-article_condition-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-pawning-article_condition-view|admin-pawning-article_condition-update|admin-pawning-article_condition-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-pawning-article_condition-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-pawning-article_condition-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = ArticleCondition::all();
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                         if (auth()->user()->can('admin-pawning-article_condition-view')) {
                             $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                         }
                         if (auth()->user()->can('admin-pawning-article_condition-update')) {
                             $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-fill"></i></button> ';
                         }
                         if (auth()->user()->can('admin-pawning-article_condition-delete')) {
                             $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('admin.article_condition.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                         }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('admin::pawning.article_conditions');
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
    public function store(ArticleConditionRequest $request)
    {
        DB::beginTransaction();
        try {
            $articleCondition = $this->commonCreate($request->all(),ArticleCondition::class);
            DB::commit();
            if ($articleCondition) {
                return response()->json(['message' => 'ArticleCondition  Created Successfully !', 'status' => true], 200);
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
    public function update(ArticleConditionRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $articleCondition = $this->commonUpdate($id,$request->all(), ArticleCondition::class);
            DB::commit();
            if ($articleCondition) {
                return response()->json(['message' => 'ArticleCondition Updated Successfully !', 'status' => true], 200);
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
            $articleCondition = ArticleCondition::findOrFail($id);
            $articleCondition->delete();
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
