<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Designation;
use Modules\Admin\app\Models\Occupation;
use Modules\Leasings\app\Http\Requests\LeasingSupplierDetailRequest;
use Modules\Leasings\app\Models\LeasingSupplierDetail;
use Modules\Leasings\app\Models\LeasingVehicleDetail;
use Yajra\DataTables\DataTables;

class LeasingSupplierDetailController extends Controller
{
    use CommonCRUDTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LeasingSupplierDetail::with('created_by_user', 'occupation');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('cheque_name', function ($data) {
                        if ($data->cheque_name == 'name_only') {
                            return 'Name Only (' . $data->name . ')';
                        } elseif ($data->cheque_name == 'name_with_id') {
                            return 'Name with ID / Registration No (' . $data->name . '-' . $data->registration_no . ')';
                        }
                        return 'Name Only (' . $data->name . ')';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-application-supplier_details-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show mt-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('leasing-application-introducer_details-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit mt-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-fill"></i></button> ';
                        }
                        if (auth()->user()->can('leasing-application-introducer_details-destroy')) {
                            $buttons .= ' <button class="btn btn-danger btn-sm mt-1" onclick="handleDelete(\'' . route('leasing.leasing_supplier_details.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i> </button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $occupations = Occupation::all();
            return view('leasings::SupplierDetails.index', compact('occupations'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leasings::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LeasingSupplierDetailRequest $request): \Illuminate\Http\JsonResponse
    {

        DB::beginTransaction();
        try {
            $input = $request->all();
            $input['created_by'] = auth()->user()->id;
            LeasingSupplierDetail::create($input);
            DB::commit();
            return response()->json(['message' => 'Supplier Detail Created Successfully', 'status' => true], 200);
        } catch (\Throwable $t) {
            DB::rollBack();
            return response()->json(['message' => $t->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('leasings::VehicleDetails::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return LeasingSupplierDetail::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LeasingSupplierDetailRequest $request, $id): \Illuminate\Http\JsonResponse
    {

        DB::beginTransaction();
        try {
            $supplier = LeasingSupplierDetail::findOrFail($id);

            $input = $request->all();
            $input['updated_by'] = auth()->user()->id;
            $supplier->update($input);
            DB::commit();
            return response()->json(['message' => 'Supplier Detail Updated Successfully', 'status' => true], 200);
        } catch (\Throwable $t) {
            DB::rollBack();
            $t->getMessage();
            return response()->json(['message' => $t->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $supplier_detail = LeasingSupplierDetail::findOrFail($id);
            $vehicle_detail_exists = LeasingVehicleDetail::where('supplier_id', $id);
            if ($vehicle_detail_exists) {
                return response()->json(['message' => 'This supplier has vehicle details, please remove it\'s before delete supplier', 'status' => false], 500);
            }
            $supplier_detail->delete();
            return response()->json(['message' => 'Supplier Detail Deleted Successfully', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_rno(Request $request)
    {
        try {
            $supplier = LeasingSupplierDetail::find($request->id);
            if (!$supplier) {
                return response()->json(['message' => 'This supplier rno not exists', 'status' => false], 500);
            }

            return response()->json(['rno' => $supplier->registration_no]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
