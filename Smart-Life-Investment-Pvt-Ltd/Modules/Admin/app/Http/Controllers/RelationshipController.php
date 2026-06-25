<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\RelationshipRequest;
use Modules\Admin\app\Models\Relationship;
use Yajra\DataTables\Facades\DataTables;

class RelationshipController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-relationship-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-relationship-view|admin-common-relationship-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-common-relationship-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data =  Relationship::get();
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
                    if (auth()->user()->can('admin-common-relationship-update')) {
                    $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-id="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button> ';
                    }
                    return $buttons;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin::common.relationship');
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
    public function store(RelationshipRequest $request)
    {
        DB::beginTransaction();
        try {
            $relationshipName = ['relationship'];
            $input = $this->capitalizeFields($request->all(),$relationshipName);
            $relationship = $this->commonCreate($input,Relationship::class);
            DB::commit();
            return response()->json(['message' => 'Relationship Created Successfully !', 'status' => true]);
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
        return Relationship::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RelationshipRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $relationshipName = ['relationship'];
            $input = $this->capitalizeFields($request->all(),$relationshipName);
            $relationship = $this->commonUpdate($id,$input,Relationship::class);
            DB::commit();
            return response()->json(['message' => 'Relationship Updated Successfully !', 'status' => true]);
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
