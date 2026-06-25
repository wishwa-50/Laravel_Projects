<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\Request;
use Modules\Admin\app\Http\Requests\DistrictRequest;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;
use Yajra\DataTables\Facades\DataTables;

class DistrictController extends Controller
{
    use CommonCRUDTrait;
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-district-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-district-view', ['only' => ['index', 'show']]);
//        $this->middleware('permission:admin-common-district-update', ['only' => ['edit', 'update']]);
//        $this->middleware('permission:admin-common-district-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
//                $data = District::with('province')->withTrashed()->get();//latest('id');
                $data = District::with('province');
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
//                    ->addColumn('action', function ($data) {
//                        $buttons = '';
//                        if (auth()->user()->can('admin-common-district-update')) {
//                        $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-2-fill"></i></button>';
//                        }
//                        if (auth()->user()->can('admin-common-district-delete')) {
//                        $buttons .= ' <button class="btn btn-danger btn-sm" onclick="handleDelete(\'' . route('admin.common.district.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
//                        }
//                        return $buttons;
//                    })
//                    ->rawColumns(['action'])
                    ->make(true);
            }
            $provinces = Province::all();
            $districts = District::all();
            return view('admin::common.district', compact('provinces', 'districts'));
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
    public function store(DistrictRequest $request)
    {
        try {
            $districtName = ucfirst(strtolower($request->input('district_name')));
            $request->merge(['district_name' => $districtName]);
            $district = $this->commonCreate($request->all(), District::class);
            if ($district) {
                return response()->json(['message' => 'District Created Successfully !', 'status' => true], 200);
            }
        } catch (\Throwable $th) {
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
        $districtEdit = District::findOrFail($id);
        return $districtEdit;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DistrictRequest $request, $id)
    {
        try {
            $districtName = ucfirst(strtolower($request->input('district_name')));
            $request->merge(['district_name' => $districtName]);
            $district = $this->commonUpdate($id, $request->all(), District::class);

            if ($district)
                return response()->json(['message' => 'District Updated Successfully', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
//    public function destroy($id)
//    {
//        $district = District::findOrFail($id);
//        $district->deleted_by = auth()->user()->id;
//        $district->update();
//        $district->delete();
//
//        return response()->json(['message' => 'success', 'status' => true]);
//    }

    public function getDistrictsByProvince($id)
    {
        if (auth()->user()->hasRole('super_admin')) {
            return Province::findOrFail($id)->district;
        }else{
            $auth_branch_district_id = Branch::findOrFail(auth()->user()->branch_id??'')->district_id;
            return Province::findOrFail($id)->district;
        }
    }
}
