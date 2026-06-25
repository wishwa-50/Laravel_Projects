<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\Request;
use Modules\Admin\app\Http\Requests\CitiesRequest;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;
use Yajra\DataTables\DataTables;

class CitiesController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-common-dsd-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-dsd-view', ['only' => ['index', 'show']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Cities::with('province', 'district');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    //                    ->addColumn('action', function ($data) {
                    //                        $buttons = '';
                    //                        if (auth()->user()->can('admin-common-city-update')) {
                    //                        $buttons .= ' <button title="Edit" class="btn btn-warning btn-sm btnEdit"  data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-2-fill"></i></button>';
                    //                        }
                    //                        if (auth()->user()->can('admin-common-city-delete')) {
                    //                        $buttons .= ' <button title="Delete" class="btn btn-danger btn-sm" onclick="handleDelete(\'' . route('admin.common.cities.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                    //                        }
                    //                        return $buttons;
                    //                    })
                    //                    ->rawColumns(['action'])
                    ->make(true);
            }
            $provinces = Province::all();
            $districts = District::all();
            $cities = Cities::with('province', 'district')->get();
            return view('admin::common.city', compact('cities', 'provinces', 'districts'));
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
    public function store(CitiesRequest $request)
    {
        try {
            $cityName = ucfirst(strtolower($request->input('city_name')));
            $request->merge(['city_name' => $cityName]);
            $city = $this->commonCreate($request->all(), Cities::class);
            if ($city)
                return response()->json(['message' => 'GND Created Successfully !', 'status' => true]);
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
        $cities = Cities::findOrFail($id);
        return $cities;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CitiesRequest $request, $id)
    {
        try {
            $cityName = ucfirst(strtolower($request->input('city_name')));
            $request->merge(['city_name' => $cityName]);
            $cities = $this->commonUpdate($id, $request->all(), Cities::class);
            if ($cities)
                return response()->json(['message' => 'GND Updated Successfully !', 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    //    public function destroy($id)
    //    {
    //        $city = Cities::findOrFail($id);
    //        $city->deleted_by = auth()->user()->id;
    //        $city->update();
    //        $city->delete();
    //
    //        return response()->json(['message' => 'success', 'status' => true]);
    //    }

    public function getCitiesByDistrict($id)
    {
        if (auth()->user()->hasRole('super_admin')) {
            return District::findOrFail($id)->cities;
        } else {
            $auth_branch_city_id = Branch::findOrFail(auth()->user()->branch_id ?? '')->city_id;
            return District::findOrFail($id)->cities;
        }
    }

    public function getBranches($id)
    {
        try {
            if (auth()->user()->hasRole('super_admin')) {
                $branches = Branch::all();
            } else {
                if (auth()->check()) {
                    $auth_branch_ids = auth()->user()->branches()->pluck('branches.id');
                    $branches = Branch::whereIn('id', $auth_branch_ids)->get();
                } else {
                    $auth_branch = Branch::findOrFail(auth()->user()->branch_id ?? '');
                    $branches = Branch::where('id', $auth_branch->id)->get();
                }
            }
            return response()->json(['data' => $branches]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
