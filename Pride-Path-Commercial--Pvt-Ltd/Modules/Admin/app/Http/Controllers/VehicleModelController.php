<?php

namespace Modules\Admin\app\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Modules\Admin\app\Models\VehicleMake;
use Modules\Admin\app\Models\VehicleType;
use Modules\Admin\app\Models\VehicleModel;
use Modules\Admin\app\Http\Requests\VehicleModelRequest;

class VehicleModelController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-leasing-vehicle_model-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-leasing-vehicle_model-view|admin-leasing-vehicle_model-update|admin-leasing-vehicle_model-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-leasing-vehicle_model-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-leasing-vehicle_model-delete', ['only' => ['destroy']]);
    }


    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = VehicleModel::with('make', 'vehicleType');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-leasing-vehicle_model-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-leasing-vehicle_model-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-fill"></i></button> ';
                        }
                        if (auth()->user()->can('admin-leasing-vehicle_model-delete')) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('admin.vehicle_model.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->addColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->rawColumns(['action', 'created_at'])
                    ->make(true);
            }
            $types = VehicleType::all();
            $makes = VehicleMake::select('id', 'vehicle_make')->get();
            return view('admin::leasing.vehicle_model', compact('makes', 'types'));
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
    public function store(VehicleModelRequest $request)
    {
        try {
            $vehicle = VehicleModel::create($request->all());
            if ($vehicle) {
                return response()->json(['message' => 'Vehicle Model Added Successfully', 'status' => true], 200);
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
    public function update(VehicleModelRequest $request, $id)
    {
        try {
            $vehicle = VehicleModel::find($id);
            $vehicle->update($request->all());
            if ($vehicle) {
                return response()->json(['message' => 'Vehicle Model Updated Successfully', 'status' => true], 200);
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
            $vehicleModel = VehicleModel::findOrFail($id);
            $vehicleModel->delete();
            return response()->json(['message' => 'success', 'status' => true], 200);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'message' => 'Cannot delete this record because it is referenced by other records.',
                    'status' => false
                ], 500);
            }
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_make_from_type($id)
    {
        try {
            $vehicleModel = VehicleMake::where('vehicle_type_id',$id)->get();
            return response()->json(['data' => $vehicleModel, 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
