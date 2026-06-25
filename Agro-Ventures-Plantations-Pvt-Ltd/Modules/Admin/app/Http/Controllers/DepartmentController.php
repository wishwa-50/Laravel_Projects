<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\DepartmentRequest;
use Modules\Admin\app\Models\Department;
use Yajra\DataTables\DataTables;

class DepartmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-department-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-common-department-create', ['only' => ['store']]);
        $this->middleware('permission:admin-common-department-edit', ['only' => ['update']]);
        $this->middleware('permission:admin-common-department-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data =  Department::all();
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
                        if (auth()->user()->can('admin-common-department-update')) {
                        $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-id="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('admin::common.department');
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function store(DepartmentRequest $request)
    {

        DB::beginTransaction();
        try {
            $department = Department::create($request->all());

            DB::commit();
            return response()->json(['message' => 'Department Created Successfully !', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function show($id)
    {
        return Department::findOrFail($id);
    }

    public function edit($id)
    {
        return Department::findOrFail($id);
    }

    public function update(DepartmentRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $department = Department::findOrFail($id);
            $department->update($request->all());

            DB::commit();
            return response()->json(['message' => 'Department Updated Successfully !', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        try {
            Department::destroy($id);

            return response()->json(['message' => 'Department Deleted Successfully !', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
