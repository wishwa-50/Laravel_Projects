<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\AdminGSRequest;
use Modules\Admin\app\Models\AdminGS;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;
use Yajra\DataTables\DataTables;

class AdminGSController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-gnd-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-gnd-view|admin-common-gnd-update|admin-common-gnd-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-common-gnd-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-common-gnd-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = AdminGS::with('province', 'district', 'dsd');
                }else{
                    $auth_branch_city_id = Branch::findOrFail(auth()->user()->branch_id??'')->city_id;
                    $data = AdminGS::with('province', 'district', 'dsd')->where('city_id',$auth_branch_city_id);
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-common-gnd-update')) {
                        $buttons .= ' <button title="Edit" class="btn btn-warning btn-sm btnEdit"  data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-2-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-common-gnd-delete')) {
                            $buttons .= ' <button title="Delete" class="btn btn-danger btn-sm" onclick="handleDelete(\'' . route('admin.common.gs.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action','created_at'])
                    ->make(true);
            }
            if (auth()->user()->hasRole('super_admin')) {
                $provinces = Province::all();
                $districts = District::all();
                $cities = Cities::with('province', 'district')->get();
            }else{
                $auth_branch = Branch::findOrFail(auth()->user()->branch_id??'');
                $provinces = Province::where('id',$auth_branch->province_id)->get();
                $districts = District::where('id',$auth_branch->district_id)->get();
                $cities = Cities::with('province', 'district')->where('id',$auth_branch->city_id)->get();
            }
            return view('admin::common.gs', compact('cities', 'provinces', 'districts'));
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
    public function store(AdminGSRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->merge([
                'gsd_name' => ucwords($request->gsd_name),
            ]);
            $gsd = $this->commonCreate($request->all(),AdminGS::class);
            DB::commit();
            return response()->json(['message' => 'GSD Created Successfully !', 'status' => true]);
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
        return AdminGS::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminGSRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $request->merge([
                'gnd_name' => ucwords($request->gnd_name),
            ]);
            $gsd = $this->commonUpdate($id,$request->all(),AdminGS::class);
            DB::commit();
            return response()->json(['message' => 'GSD Updated Successfully !', 'status' => true]);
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
        $gs = AdminGS::findOrFail($id);
        $gs->deleted_by = auth()->user()->id;
        $gs->update();
        $gs->delete();

        return response()->json(['message' => 'GND Deleted Successfully !', 'status' => true]);
    }
}
