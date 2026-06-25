<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\TitlesRequest;
use Modules\Admin\app\Models\Titles;
use Yajra\DataTables\Facades\DataTables;

class TitlesController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-titles-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-titles-view|admin-common-titles-update|admin-common-titles-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-common-titles-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-common-titles-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Titles::all();
            return DataTables::of($data)
               ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                ->addColumn('id', function ($row) {
                    static $id = 0;
                    return ++$id;
                })
                ->addColumn('action', function ($data) {
                    $buttons = '';
                    if (auth()->user()->can('admin-common-titles-update')) {
                    $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-id="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button>';
                    }
                    return $buttons;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin::common.titles');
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
    public function store(TitlesRequest $request)
    {
        try {
            DB::beginTransaction();
            $titleName = ['title'];
            $input = $this->capitalizeFields($request->all(),$titleName);
            $title = $this->commonCreate($input,Titles::class);
            DB::commit();
            return response()->json(['message' => 'Title Created Successfully', 'status' => true],200);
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
        return Titles::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TitlesRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $titleName = ['title'];
            $input = $this->capitalizeFields($request->all(),$titleName);
            $title = $this->commonUpdate($id,$input,Titles::class);
            DB::commit();
            return response()->json(['message' => 'Title Updated Successfully !', 'status' => true]);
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
