<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Http\Requests\VehicleTypeRequest;
use Modules\Admin\app\Models\TodayGoldPrice;
use Modules\Admin\app\Models\VehicleType;
use Yajra\DataTables\Facades\DataTables;

class VehicleTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-leasing-vehicle_type-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-leasing-vehicle_type-view|admin-leasing-vehicle_type-update|admin-leasing-vehicle_type-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-leasing-vehicle_type-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-leasing-vehicle_type-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = VehicleType::all();
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                         if (auth()->user()->can('admin-leasing-vehicle_type-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                         }
                         if (auth()->user()->can('admin-leasing-vehicle_type-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-fill"></i></button> ';
                         }
                         if (auth()->user()->can('admin-leasing-vehicle_type-delete')) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('admin.vehicle_type.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                         }
                        return $buttons;
                    })
                    ->addColumn('created_at', function ($data) {
                        return $data->created_at->format('Y-m-d');
                    })
                    ->rawColumns(['action','created_at'])
                    ->make(true);
            }
            return view('admin::leasing.vehicle_types');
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
    public function store(VehicleTypeRequest $request)
    {
        try {
            $vehicle= VehicleType::create($request->all());
            if($vehicle){
                return response()->json(['message' => 'Vehicle Type Created Successfully ', 'status' => true], 200);
            }else{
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
    public function update(VehicleTypeRequest $request, $id)
    {
        try {
            $vehicle = VehicleType::find($id);
            $vehicle->update($request->all());
            if ($vehicle) {
                return response()->json(['message' => 'Vehicle Type Updated Successfully', 'status' => true], 200);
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
            $vehicleType = VehicleType::findOrFail($id);
            $vehicleType->delete();
            return response()->json(['message' => 'success', 'status' => true],200);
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
}
