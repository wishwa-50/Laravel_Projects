<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\app\Http\Requests\LeasingDefaultWriteOffApprovalRequest;
use Modules\Leasings\app\Http\Requests\LeasingDefaultWriteOffRequest;
use Modules\Leasings\app\Http\Requests\LeasingDefultWriteOffApprovalRequest;
use Modules\Leasings\app\Models\LeasingDefaultWriteOff;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingPaidCapitalInterest;
use Modules\Leasings\app\Models\LeasingPayment;
use Modules\Leasings\app\Models\LeasingPaymentTransactionSummery;
use Yajra\DataTables\DataTables;

class LeasingDefaultWriteOffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = LeasingDefaultWriteOff::with('facility.customer', 'request_user');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility->facility_status == "activated" ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-warning">' . $data->status . '</span>';
                    })
                    ->addColumn('status', function ($data) {
                        return $data->status == "approved" ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-warning">' . $data->status . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#approveModel" class="btn btn-success btn-sm btn-approve my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-task-line"></i></button> ';

                    })
                    ->rawColumns(['facility_status', 'status'])
                    ->make(true);
            }
            return view('leasings::Default_Write_off.index');
        } catch (\Throwable $th) {
            //throw $th;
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
    public function store(LeasingDefaultWriteOffRequest $request)
    {
        try {
            $input = $request->all();
            $facility = LeasingFacilityDetail::where('facility_code', $request->facility_code)->first();
            if ($facility) {
                $currentDate = Carbon::today()->format('Y-m-d');
                $input['facility_id'] = $facility->id;
                $input['date'] = $currentDate;
                $input['request_user'] = auth()->user()->id;
                $input['request_ip'] = $request->ip();
                $data = LeasingDefaultWriteOff::create($input);
                if ($data) {
                    return response()->json(['message' => 'Default WriteOff Created Successfully', 'status' => true], 200);
                } else {
                    return response()->json(['message' => 'server error', 'status' => false], 500);
                }
            }

        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
            // return response()->json(['message' => $th->getMessage(), 'status' => false], 500);

        }
    }

    public function leasing_default_write_off_approval(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingDefaultWriteOff::with('facility.customer', 'request_user');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', auth()->user()->branch_id)->pluck('id')->toArray();
                    $branch_facility_ids = LeasingFacilityDetail::whereIn('customer_id', $branch_customer_ids)->pluck('id')->toArray();
                    $data = LeasingDefaultWriteOff::with('facility.customer', 'request_user')->whereIn('facility_id', $branch_facility_ids);
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('status', function ($data) {
                        return $data->status == "approved" ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-warning">' . $data->status . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if ($data->status == 'pending') {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#approveModel" class="btn btn-success btn-sm btn-approve my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-task-line"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            return view('leasings::Default_Write_off.default_write_off_approval');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function leasing_default_write_off_approved(LeasingDefaultWriteOffApprovalRequest $request)
    {
        try {
            $data = LeasingDefaultWriteOff::with('facility')->find($request->data_id);
            if ($data) {
                $input = $request->all();
                $input['approved_user_id'] = auth()->user()->id;
                $input['approved_ip'] = $request->ip();
                $input['status'] = 'approved';
                $data->update($input);

                $payments = LeasingPayment::create([
                    'facility_id' => $data->facility_id,
                    'paid_amount' => $data->write_off_amount,
                    'transaction_category' => 'write-off',
                    'remark' => $data->approved_remark,
                    'status' => 'confirm',
                    'payment_type' => 'cash',
                    'receipt_no' => $this->getReceiptNumber(),
                    'created_by' => auth()->user()->id,
                ]);

                if ($payments) {
                    $get_latest = LeasingPaymentTransactionSummery::where('facility_id', $data->facility->id)->latest('id')->first();
                    $transaction = LeasingPaymentTransactionSummery::create([
                        'facility_code' => $data->facility->facility_code,
                        'facility_id' => $data->facility->id,
                        'amount' => $data->write_off_amount,
                        'credit' => $data->write_off_amount,
                        'receipt_no' => $payments->recipt_no,
                        'transaction_category' => 'write-off',
                        'balance' => $get_latest->balance - $data->write_off_amount,
                        'created_by' => auth()->user()->id,
                        'remark' => $data->approved_remark,
                        'date' => now(),
                        'payment_type' => 'cash',
                        'default_amount' => $data->write_off_amount,
                    ]);

                    if ($transaction) {
                        LeasingPaidCapitalInterest::create([
                            'facility_id' => $data->facility->id,
                            'paid_default' => $data->write_off_amount,
                            'receipt_no' => $payments->recipt_no,
                            'created_by' => auth()->user()->id,
                        ]);
                        $facility = LeasingFacilityDetail::find($data->facility->id);
                        $facility->arrears_amount = $facility->arrears_amount - $data->write_off_amount;
                        $facility->default_arrears = $facility->default_arrears - $data->write_off_amount;
                        $facility->grace_period_arrears = $facility->grace_period_arrears - $data->write_off_amount;

                        $facility->update();
                    }
                    DB::commit();
                    return response()->json(['message' => 'Default Write-off Approval success', 'status' => true], 200);
                } else {
                    return response()->json(['message' => 'server error ', 'status' => false], 500);
                }
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
            //throw $th;
        }
    }

    public function getReceiptNumber()
    {
        $data = LeasingPayment::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 6, '0', STR_PAD_LEFT);
            $receiptNumber = 'MF/BL/' . $newId;
        } else {
            $receiptNumber = 'MF/BL/000001';
        }
        return $receiptNumber;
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

    public function get_customer_by_facility_code(Request $request)
    {

        try {
            $facility_data = LeasingFacilityDetail::with('customer')->where('facility_code', $request->code)
                ->whereIn('facility_status', ['activated'])
                ->whereIn('approved_status', ['hoo-approve', 'pm-approve'])
                ->first();
            if ($facility_data) {
                return response()->json(['data' => $facility_data]);
            }

            $non_active_facility = LeasingFacilityDetail::with('customer')->where('facility_code', $request->code)
                ->whereNotIn('facility_status', ['activated'])->first();
            if ($non_active_facility) {
                return response()->json(['message' => 'This Facility Not A Active One', 'status' => false], 500);
            }

            $non_approve_facility = LeasingFacilityDetail::with('customer')->where('facility_code', $request->code)
                ->whereIn('facility_status', ['activated'])
                ->whereNotIn('approved_status', ['hoo-approve', 'pm-approve'])
                ->first();
            if ($non_approve_facility) {
                return response()->json(['message' => 'This Facility Not A HOO|PM Approved One', 'status' => false], 500);
            }
            return response()->json(['message' => 'Invalid Facility Code', 'status' => false], 500);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
