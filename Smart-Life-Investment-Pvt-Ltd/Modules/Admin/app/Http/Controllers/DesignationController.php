<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\DesignationRequest;
use Modules\Admin\app\Models\Designation;
use Yajra\DataTables\DataTables;

class DesignationController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-designation-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-designation-view|admin-common-designation-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-common-designation-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data =  Designation::all();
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
                ->addColumn('created_at', function ($row) {
                    if ($row->updated_at != null) {
                        return $row->updated_at;
                    }
                    return $row->created_at;
                })
                ->addColumn('action', function ($data) {
                    $buttons = '';
                    if (auth()->user()->can('admin-common-designation-update')) {
                    $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-id="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button> ';
                    }
                    return $buttons;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin::common.designation');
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
    public function store(DesignationRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->merge([
                'code' => strtoupper($request->code),
                'designation' => ucwords($request->designation),
            ]);
//           $designationName = ['designation'];
//           $input = $this->capitalizeFields($request->all(),$designationName);
           $designation = $this->commonCreate($request->all(),Designation::class);
            DB::commit();
            return response()->json(['message' => 'Designation Created Successfully !', 'status' => true]);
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
        return Designation::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DesignationRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $request->merge([
                'code' => strtoupper($request->code),
                'designation' => ucwords($request->designation),
            ]);
//            $designationName = ['designation'];
//            $input = $this->capitalizeFields($request->all(),$designationName);
            $designation = $this->commonUpdate($id,$request->all(),Designation::class);
            DB::commit();
            return response()->json(['message' => 'Designation Updated Successfully !', 'status' => true]);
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
