<?php

namespace Modules\Leasings\app\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Modules\Customer\app\Models\Customer;
use Modules\Admin\app\Models\InsuranceCompany;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Http\Requests\LeasingInsurancePremiumRequest;
use Modules\Leasings\app\Models\LeasingInsurancePremium;

class LeasingInsurancePremiumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingFacilityDetail::with('customer', 'products', 'charges', 'bank_details', 'fdo', 'facility_cancel')
                        ->where('maturity_date', '>', Carbon::today())
                        ->whereHas('customer.vehicle_detail', function ($q) {
                            $q->whereDate('expiry_date', Carbon::today());
                        });
                } else {
                    $data = LeasingFacilityDetail::with('customer', 'products', 'charges', 'bank_details', 'fdo', 'facility_cancel')
                        ->where('maturity_date', '>', Carbon::today())
                        ->whereHas('customer.vehicle_detail', function ($q) {
                            $q->whereDate('expiry_date', Carbon::today());
                        })
                        ->whereHas('customer', function ($data) {
                            $data->whereIn('branch_id', [auth()->user()->branch_id]);
                        });
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->fdo;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->fdo_status == "active") {
                                return $fdo->fdo->name ?? "";
                            }
                        }
                    })
                    ->addColumn('interest_amount', function ($data) {
                        return $interest_amount = $data->agreed_amount - $data->facility_amount ?? 0;
                    })
                    ->addColumn('facility_charges_status', function ($data) {
                        return $data->facility_charges_status == "paid" ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_charges_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_status . '</span>';
                    })
                    ->addColumn('approved_status', function ($data) {
                        return $data->approved_status == "hoo-approve" ? '<span class="badge bg-success">HOO-approve</span>' : '<span class="badge bg-info" style=" text-transform: capitalize;">' . $data->approved_status . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('leasing-application-facility_details-view')) {
                            $buttons .= ' <div class="d-flex">';
                            $buttons .= ' <button class="btn btn-sm m-1 btn-info btnView" id="btnView" data-id="' . $data->id . '" title="view"><i class="ri ri-file-list-fill"></i></button>';
                            $buttons .= '</div>';
                        }
                        //                        if (auth()->user()->can('edit-user')) {
                        // $buttons .= ' <button class="btn btn-warning btn-sm">Edit</button>';
                        //                        }
                        //                        if (auth()->user()->can('delete-user')) {
                        // $buttons .= ' <button class="btn btn-danger  btn-sm">Delete</button>';
                        //
                        return $buttons;
                    })
                    ->rawColumns(['action', 'facility_charges_status', 'facility_status', 'approved_status'])
                    ->make(true);
            }
            $insurances = InsuranceCompany::select('company_name', 'id')->get();
            return view('leasings::Insurance_Premium.index',  compact('insurances'));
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
    public function store(LeasingInsurancePremiumRequest $request)
    {
        try {
            DB::beginTransaction();
            $insurance = LeasingInsurancePremium::create($request->all());
            DB::commit();
            return response()->json(['message' => 'Paid Insurance', 'status' => true], 200);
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
        return view('leasings::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('leasings::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function get_vehicle_details(Request $request)
    {
        try {
            $customer_id = Customer::where('code', $request->code)->first();
            $facility_details = LeasingFacilityDetail::with('customer.vehicle_detail')->where('customer_id', '=',$customer_id->id)
            ->where('facility_status', '=', 'activated')
            ->latest('id')
            ->first();
            $today = Carbon::today();
            $insuranceCheck = LeasingInsurancePremium::where('facility_id',$facility_details->id)
            // ->where('starting_date', '<', $today)
            ->where('expiry_date', '>', $today)
            ->exists();
            if ($insuranceCheck) {
                return response()->json(['message' => 'This Vehicle Insurance Not Expired', 'status' => false], 422);
            } else {
                return $facility_details;
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
