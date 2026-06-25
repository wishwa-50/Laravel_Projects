<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Http\Requests\VehicleYardRequest;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;
use Modules\Admin\app\Models\VehicleYard;
use Yajra\DataTables\Facades\DataTables;

class VehicleYardController extends Controller
{
//    public function __construct()
//    {
//        $this->middleware('auth');
//        $this->middleware('permission:admin-leasing-vehicle_valuation_company-create', ['only' => ['create', 'store']]);
//        $this->middleware('permission:admin-leasing-vehicle_valuation_company-view|admin-leasing-vehicle_valuation_company-update|admin-leasing-vehicle_valuation_company-delete', ['only' => ['index', 'show']]);
//        $this->middleware('permission:admin-leasing-vehicle_valuation_company-update', ['only' => ['edit', 'update']]);
//        $this->middleware('permission:admin-leasing-vehicle_valuation_company-delete', ['only' => ['destroy']]);
//    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = VehicleYard::with('officer','district','province','dsd');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
//                        if (auth()->user()->can('admin-leasing-vehicle_valuation_company-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
//                        }
//                        if (auth()->user()->can('admin-leasing-vehicle_valuation_company-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-fill"></i></button> ';
//                        }
//                        if (auth()->user()->can('admin-leasing-vehicle_valuation_company-delete')) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('admin.vehicle_yards.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
//                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $users = User::all(); //modify with designation
            $provinces = Province::all();
//            $districts = District::all();
//            $cities = Cities::with('province', 'district')->get();
            return view('admin::leasing.vehicle_yards',compact('users', 'provinces',));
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
    public function store(VehicleYardRequest $request)
    {
        try {
            $data = $request->all();
            $yard = VehicleYard::create($data);
            if ($yard) {
                return response()->json(['message' => 'Vehicle Yard Created Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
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
        return view('admin::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(VehicleYardRequest $request, $id)
    {
        try {
            $yard = VehicleYard::find($id);
            $yard->update($request->all());
            if ($yard) {
                return response()->json(['message' => 'Vehicle Yard Updated Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        try {
            $yard = VehicleYard::findOrFail($id);
            $yard->delete();
            return response()->json(['message' => 'Vehicle Yard Deleted Successfully', 'status' => true], 200);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'message' => 'Cannot delete this record because it is referenced by other records.',
                    'status' => false
                ], 500);
            }
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        } catch (\Throwable $th) {
        }
    }
}
