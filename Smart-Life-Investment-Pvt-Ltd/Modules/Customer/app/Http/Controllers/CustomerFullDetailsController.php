<?php

namespace Modules\Customer\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Traits\GetLoanSchedule;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Yajra\DataTables\DataTables;

class CustomerFullDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('customer::customer.full_details');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('customer::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('customer::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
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
    public function get_group_loans_by_customer(Request  $request, $id)
    {
        try {
            if ($request->ajax()) {
                if ($id) {
                    $query = GroupLoanFacilityDetail::with('customer', 'created_by','latest_facility_cancel','facility_reject')
                        ->where('customer_id', $id);
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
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
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('customer-customer-customer-view')) {
                            $buttons .= ' <div class="d-flex">';
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($query->id) . '\'><i class="ri ri-newspaper-fill" title="Details"></i></button>';
                            $buttons .= ' <button class="btn btn-success btn-sm btn-ladger_card my-1" data-data=\'' . json_encode($query->facility_code) . '\'><i class="ri-line-chart-fill" title="Lader Card"></i></button>';
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-schedule my-1" data-data=\'' . json_encode($query->id) . '\'><i class="ri-window-fill" title="Schedule"></i></button>';
                            $buttons .= '</div>';
                        }
                        return $buttons;
                    })
                    ->addColumn('facility_reject', function ($query) {
                       if($query->facility_status == "rejected"){
                            return $query->facility_reject->comment;
                       }else{
                        return "";
                       }
                    })
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->customer->family_details;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->status == "active") {
                                return $fdo->center->fdo->name ?? "";
                            }
                        }
                    })
                    ->rawColumns(['action', 'facility_charges_status', 'facility_status', 'approved_status', 'fdo','facility_reject'])
                    ->make(true);
            }
            return view('customer::customer.micro_loans');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_busness_loans_by_customer(Request $request, $id)
    {
        try {
            if ($request->ajax()) {
                if ($id) {
                    $query = BusinessLoanFacilityDetails::with('customer', 'route.fdo', 'created_by')
                        ->where('customer_id', $id);
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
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
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('customer-customer-customer-view')) {
                            $buttons .= ' <div class="d-flex">';
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($query->id) . '\'><i class="ri ri-newspaper-fill" title="Details"></i></button>';
                            $buttons .= ' <button class="btn btn-success btn-sm btn-ladger_card my-1" data-data=\'' . json_encode($query->facility_code) . '\'><i class="ri-line-chart-fill" title="Lader Card"></i></button>';
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-schedule my-1" data-data=\'' . json_encode($query->id) . '\'><i class="ri-window-fill" title="Schedule"></i></button>';
                            $buttons .= '</div>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'facility_charges_status', 'facility_status', 'approved_status'])
                    ->make(true);
            }
            return view('customer::customer.business_loans');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function  get_personal_loans_by_customer(Request $request, $id)
    {
        try {
            if ($request->ajax()) {
                if ($id) {
                    $query = PersonalLoanFacilityDetails::with('customer', 'route.fdo', 'created_by')
                        ->where('customer_id', $id);
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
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
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('customer-customer-customer-view')) {
                            $buttons .= ' <div class="d-flex">';
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($query->id) . '\'><i class="ri ri-newspaper-fill" title="Details"></i></button>';
                            $buttons .= ' <button class="btn btn-success btn-sm btn-ladger_card my-1" data-data=\'' . json_encode($query->facility_code) . '\'><i class="ri-line-chart-fill" title="Lader Card"></i></button>';
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-schedule my-1" data-data=\'' . json_encode($query->id) . '\'><i class="ri-window-fill" title="Schedule"></i></button>';
                            $buttons .= '</div>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'facility_charges_status', 'facility_status', 'approved_status'])
                    ->make(true);
            }
            return view('customer::customer.personal_loans');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function get_lesing_loans_by_customer(Request $request ,$id)
    {
        try {
            if ($request->ajax()) {
                if ($id) {
                    $query = LeasingFacilityDetail::with('customer', 'created_by', 'fdo.fdo')
                        ->where('customer_id',$id);
                } else {
                    $query = [];
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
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
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('customer-customer-customer-view')) {
                            $buttons .= ' <div class="d-flex">';
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($query->id) . '\'><i class="ri ri-newspaper-fill" title="Details"></i></button>';
                            $buttons .= ' <button class="btn btn-success btn-sm btn-ladger_card my-1" data-data=\'' . json_encode($query->facility_code) . '\'><i class="ri-line-chart-fill" title="Lader Card"></i></button>';
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-schedule my-1" data-data=\'' . json_encode($query->id) . '\'><i class="ri-window-fill" title="Schedule"></i></button>';
                            $buttons .= '</div>';
                        }
                        return $buttons;
                    })
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->fdo;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->fdo_status == "active") {
                                return $fdo->fdo->name ?? "";
                            }
                        }
                    })
                    ->rawColumns(['action', 'facility_charges_status', 'facility_status', 'approved_status'])
                    ->make(true);
            }
            return view('customer::customer.leasings');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function get_customers_all()
    {
        try {
            return Customer::select('full_name', 'nic', 'id')->get();
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_customers_product_counts($id)
    {
        try {
            $micro_loans = GroupLoanFacilityDetail::where('customer_id', $id)->count();
            $business_loans = BusinessLoanFacilityDetails::where('customer_id', $id)->count();
            // $personal_loans = PersonalLoanFacilityDetails::where('customer_id', $id)->count();
            // $leasing = LeasingFacilityDetail::where('customer_id', $id)->count();
            $data = [
                'micro_loans' => $micro_loans,
                'business_loans' => $business_loans,
                // 'personal_loans' => $personal_loans,
                // 'leasing' => $leasing,
            ];
            return  $data;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
