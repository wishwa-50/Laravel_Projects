<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Http\Requests\ProvinceRequest;
use Modules\Admin\app\Models\Province;
use Yajra\DataTables\DataTables;

class ProvinceController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-province-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-province-view', ['only' => ['index', 'show']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Province::all();
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
//                    ->addColumn('action', function ($data) {
//                        $buttons = '';
//                        if (auth()->user()->can('admin-common-province-update')) {
//                        $buttons .= ' <button class="btn btn-warning btn-sm btnEdit" data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-2-fill"></i></button>';
//                        }
//                        if (auth()->user()->can('admin-common-province-delete')) {
//                        $buttons .= ' <button class="btn btn-danger btn-sm" onclick="handleDelete(\'' . route('admin.common.province.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i> </button>';
//                        }
//                        return $buttons;
//                    })
//                    ->rawColumns(['action'])
                    ->rawColumns(['action','created_at'])
                    ->make(true);
            }
            return view('admin::common.province');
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
    public function store(ProvinceRequest $request)
    {
        try {
            $provinceName = ucfirst(strtolower($request->input('province')));
            $province = Province::onlyTrashed()->where('province', $provinceName)->first();
            if ($province && $province->trashed()) {
                $province->restore();
                $province->province = $provinceName;
                $province->deleted_by = null;
                $province->save();
            }else{
                $request->merge(['province' => $provinceName]);
                $province = $this->commonCreate($request->all(), Province::class);
            }
            if ($province) {
                return response()->json(['message' => 'Successfully Created Province', 'status' => true]);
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
        $provinceEdit = Province::findOrFail($id);
        return $provinceEdit;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProvinceRequest $request, $id)
    {
        try {
            $provinceName = ucfirst(strtolower($request->input('province')));
            $request->merge(['province' => $provinceName]);
            $province = $this->commonUpdate( $id,$request->all(), Province::class);
            if ($province)
                return response()->json(['message' => 'Updated Province Successfully !', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
//    public function destroy($id)
//    {
//        $province = Province::findOrFail($id);
//        $province->deleted_by = auth()->user()->id;
//        $province->update();
//        $province->delete();
//
//        return response()->json(['message' => 'Province deleted successfully', 'status' => true]);
//    }
}
