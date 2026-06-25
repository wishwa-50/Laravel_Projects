<?php

namespace Modules\Admin\app\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\CommonCRUDTrait;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;
use Modules\Admin\app\Models\Villages;
use Modules\Admin\app\Http\Requests\VillagesRequest;

class VillagesController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-village-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-village-view|admin-common-village-update|admin-common-village-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-common-village-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-common-village-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = Villages::with('province', 'district', 'city', 'branch');
                } else {
                    $data = Villages::with('province', 'district', 'city', 'branch')->where('branch_id', auth()->user()->branch_id ?? '');
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    //                    ->addColumn('created_at', function ($data) {
                    //                        return $data->created_at;
                    //                    })->addColumn('updated_at', function ($data) {
                    //                        return $data->updated_at;
                    //                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-common-village-update')) {
                            $buttons .= '<button class="btn btn-warning btn-sm btnEdit" data-bs-toggle="modal"';
                            $buttons .= 'data-id=\'' . $data->id . '\'><i class="ri ri-edit-2-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-common-village-delete')) {
                            $buttons .= ' <button class="btn btn-danger btn-sm"
                         onclick="handleDelete(\'' . route('admin.common.villages.destroy', $data['id']) . '\',
                          { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            if (auth()->user()->hasRole('super_admin')) {
                $provinces = Province::all();
                $districts = District::all();
                $branches = Branch::all();
                $cities = Cities::all();
                $villages = Villages::with('province', 'district', 'city')->get();
            } else {
                $auth_branch = Branch::findOrFail(auth()->user()->branch_id ?? '');
                $branches = Branch::where('id', $auth_branch->id)->get();
                $provinces = Province::all();
                $districts = District::all();
                $branches = Branch::all();
                $cities = Cities::all();
                $villages = Villages::with('province', 'district', 'city')->get();
            }

            return view('admin::common.village', compact('cities', 'districts', 'provinces', 'villages', 'branches'));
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
    public function store(VillagesRequest $request)
    {
        try {
            DB::beginTransaction();
            $villageName = ucfirst(strtolower($request->input('village_name')));
            $request->merge(['village_name' => $villageName]);
            $village = $this->commonCreate($request->all(), Villages::class);
            DB::commit();
            if ($village) {
                return response()->json(['message' => 'Village Created Successfully', 'status' => true]);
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
        return Villages::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(VillagesRequest $request, $id)
    {
        try {
            $villageName = ucfirst(strtolower($request->input('village_name')));
            $request->merge(['village_name' => $villageName]);
            $village = $this->commonUpdate($id, $request->all(), Villages::class);
            if ($village)
                return response()->json(['message' => 'Village Updated Successfully', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $branch = Villages::findOrFail($id);
        $branch->deleted_by = auth()->user()->id;
        $branch->update();
        $branch->delete();

        return response()->json(['message' => 'Deleted', 'status' => true]);
    }

    public function getVillagesByCities($id)
    {
        return Cities::findOrFail($id)->villages;
    }
}
