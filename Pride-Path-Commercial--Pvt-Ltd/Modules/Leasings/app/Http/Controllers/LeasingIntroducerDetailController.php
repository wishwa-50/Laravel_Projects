<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Designation;
use Modules\Admin\app\Models\Titles;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\app\Http\Requests\LeasingIntroducerDetailRequest;
use Modules\Leasings\app\Http\Requests\LeasingSupplierDetailRequest;
use Modules\Leasings\app\Models\LeasingIntroducerDetail;
use Modules\Leasings\app\Models\LeasingLoanCode;
use Modules\Leasings\app\Models\LeasingSupplierDetail;
use Yajra\DataTables\DataTables;

class LeasingIntroducerDetailController extends Controller
{
    use CommonCRUDTrait;

    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:leasing-application-introducer_details-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:leasing-application-introducer_details-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:leasing-application-introducer_details-update', ['only' => ['edit', 'update']]);
    }

    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingIntroducerDetail::with('customer', 'facility', 'created_by_user');
                } else {
                    $data = LeasingIntroducerDetail::with('customer', 'facility', 'created_by_user')
                        ->whereHas('customer', function ($data) {
                            $data->whereIn('branch_id',[auth()->user()->branch_id]);
                        });
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-application-introducer_details-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show mt-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('leasing-application-introducer_details-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit mt-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-fill"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $titles = Titles::all();
            return view('leasings::Introducer.index', compact('titles'));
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
    public function store(LeasingIntroducerDetailRequest $request)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $customer = Customer::where('code', $request->customer_code)->first();
            if (!isset($customer)) {
                return response()->json(['message' => 'Customer can\'t find', 'status' => false], 500);
            }
            $loan_code = LeasingLoanCode::where('customer_id', $customer->id)->first();
            if (!isset($loan_code)) {
                return response()->json(['message' => 'Facility can\'t find', 'status' => false], 500);
            }
            $input['customer_id'] = $customer->id;
            $input['facility_code_id'] = $loan_code->id;
            $introducer = $this->commonCreate($input, LeasingIntroducerDetail::class);
            DB::commit();
            return response()->json(['message' => 'Introducer Detail Created Successfully',
                'next' => true,
                'next_path' => route('leasing.leasing_vehicle_details.index'),
                'next_process_name' => 'Vehicle Details',
                'next_param_name' => 'customer_code',
                'next_param_value' => $customer->code ?? '',
                'status' => true], 200);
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
        return LeasingIntroducerDetail::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LeasingIntroducerDetailRequest $request, $id): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $introducer = LeasingIntroducerDetail::findOrFail($id);

            $input = $request->all();
            $customer = Customer::where('code', $request->customer_code)->first();
            if (!isset($customer)) {
                return response()->json(['message' => 'Customer can\'t find', 'status' => false], 500);
            }
            $loan_code = LeasingLoanCode::where('customer_id', $customer->id)->first();
            if (!isset($loan_code)) {
                return response()->json(['message' => 'Facility can\'t find', 'status' => false], 500);
            }
            $input['customer_id'] = $customer->id;
            $input['leasing_loan_code_id'] = $loan_code->id;
            $input['updated_by'] = auth()->user()->id;
            $introducer->update($input);
            DB::commit();
            return response()->json(['message' => 'Introducer Detail Updated Successfully', 'status' => true], 200);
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
            $supplier_detail = LeasingIntroducerDetail::findOrFail($id);
            $supplier_detail->delete();
            return response()->json(['message' => 'Introducer Detail Deleted Successfully', 'status' => true]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_facility_code(Request $request)
    {
        try {
            $customer = Customer::where('code', $request->code)->first();
            if (!$customer) {
                return response()->json(['message' => 'This customer not exists', 'status' => false], 500);
            }
            $introducer_exists = LeasingIntroducerDetail::where('customer_id', $customer->id)->first();
            if ($introducer_exists) {
                return response()->json(['message' => 'Already available introducer for this customer', 'status' => false], 500);
            }
            $loan_code = LeasingLoanCode::where('customer_id', $customer->id)->first();
            if ($loan_code) {
                return response()->json(['code' => $loan_code->facility_code]);
            }
            return response()->json(['message' => 'Can\'t find facility for this customer', 'status' => false], 500);

        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

}
