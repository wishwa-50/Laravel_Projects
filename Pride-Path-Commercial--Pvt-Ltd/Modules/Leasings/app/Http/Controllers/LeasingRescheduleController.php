<?php

namespace Modules\Leasings\app\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Traits\FirstDueDateTrait;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Leasings\app\Models\LeasingHasFDOs;
use Modules\Leasings\app\Models\LeasingReschedule;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingProductHasPeriod;
use Modules\Leasings\app\Traits\LeasingLoanInstallmentSchedule;
use Modules\Leasings\app\Http\Requests\LeasingRescheduleRequest;

class LeasingRescheduleController extends Controller
{
    use LeasingLoanInstallmentSchedule, FirstDueDateTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:leasing-operation-reschedule-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:leasing-operation-reschedule-view|leasing-operation-reschedule-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:leasing-operation-reschedule-update', ['only' => ['edit', 'update']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingReschedule::with('customer', 'facility.products', 'loan_period');
                } else {
                    $data = LeasingReschedule::with('customer', 'facility.products', 'loan_period')->whereHas('customer', function ($q) {
                        $q->where('branch_id', auth()->user()->branch_id);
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
                        if (auth()->user()->can('leasing-operation-reschedule-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal"';
                            $buttons .= 'class="btn btn-info btn-sm btn-show m-1" data-data="' . $data->id . '"><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('leasing-operation-reschedule-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal"';
                            $buttons .= 'class="btn btn-warning btn-sm btn-edit m-1" data-data="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('leasings::LoanReSchedule.index');
        } catch (\Throwable $th) {
            dd($th);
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
    public function store(LeasingRescheduleRequest $request)
    {
        try {
            $input = $request->all();
            $facility = LeasingFacilityDetail::where('facility_code', $request->facility_code)->first();
            $input['facility_id'] = $facility->id;
            $input['customer_id'] = $facility->customer_id;
            $input['requested_user_id'] = auth()->user()->id;
            $input['request_ip'] = $request->ip();
            $input['created_by'] = auth()->user()->id;
            $data = LeasingReschedule::create($input);
            if ($data) {
                return response()->json(['message' => 'Re-Schedule Request Created Successfully ', 'status' => true], 200);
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
        return $data = LeasingReschedule::with('customer', 'facility.products.periods.period_data', 'loan_period')->find($id);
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
    public function update(LeasingRescheduleRequest $request, $id)
    {
        try {
            $input = $request->all();
            $input['updated_by'] = auth()->user()->id;
            $data = LeasingReschedule::find($id);
            $data->update($input);
            if ($data) {
                return response()->json(['message' => 'Re-Schedule Request Updated Successfully', 'status' => true], 200);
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
        //
    }

    public function hp_get_re_schedule_data(Request $request)
    {
        try {
            $periods = LoanPeriods::find($request->product_period_id);
            $data = $this->leasing_loan_installment_schedule($periods->type, $periods->period, $request->facility_amount, $request->interest_rate);
            // dd($data);
            return response()->json(['data' => $data]);
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function reschedule_approval_view(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingReschedule::with('customer', 'facility.products', 'loan_period')->where('status', 'pending');
                } else {
                    $data = LeasingReschedule::with('customer', 'facility.products', 'loan_period')
                        ->where('status', 'pending')
                        ->whereHas('customer', function ($q) {
                            $q->where('branch_id', auth()->user()->branch_id);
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
                        if (auth()->user()->can('leasing-approval-reschedule-approve')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal"';
                            $buttons .= 'class="btn btn-success btn-sm btn-approve m-1" data-data="' . $data->id . '"><i class="ri  ri-check-line"></i></button> ';
                        }
                        if (auth()->user()->can('leasing-approval-reschedule-reject')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal"';
                            $buttons .= 'class="btn btn-danger btn-sm btn-reject m-1" data-data="' . $data->id . '"><i class="ri  ri-close-circle-line"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('leasings::RescheduleApproval.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reschedule_reject(Request $request)
    {
        try {
            $reschedule = LeasingReschedule::find($request->id);
            $reschedule->status = 'rejected';
            $reschedule->update();
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function reschedule_approved(Request $request)
    {
        DB::beginTransaction();
        try {
            $reschedule = LeasingReschedule::find($request->id);
            $reschedule->status = 'approved';
            $reschedule->update();

            $facility = LeasingFacilityDetail::where('id', $reschedule->facility_id)->first();

            $periods = LoanPeriods::find($reschedule->re_schedule_period_id);

            $product_periods = LeasingProductHasPeriod::with('period_data')
                ->where('period_id', $reschedule->re_schedule_period_id)->first();

            $data = $this->leasing_loan_installment_schedule($periods->type, $periods->period, $reschedule->schedule_facility_amount, $reschedule->re_schedule_rate);

            $input['created_by'] = auth()->user()->id;
            $input['grunting_date'] = Carbon::now();
            $input['inspection_date'] = $facility->inspection_date;
            $input['od_rate'] = $product_periods->od_rate;
            $input['customer_id'] = $reschedule->customer_id;
            $input['facility_code'] = $this->new_facility_code($facility->facility_code);
            $input['period'] = $periods->period;
            $input['no_of_installment'] = $periods->period;
            $input['product_id'] = $facility->product_id;
            $input['capital_balance'] = $reschedule->schedule_facility_amount;
            $input['interest_balance'] = $data['total_interest_amount'];
            $input['installment'] = $data['installment_value'];
            $input['interest_rate'] = $reschedule->re_schedule_rate;
            $input['facility_amount'] = $reschedule->schedule_facility_amount;
            $input['current_balance'] = $data['total_interest_amount'] + $reschedule->schedule_facility_amount;
            $input['agreed_amount'] = $data['total_interest_amount'] + $reschedule->schedule_facility_amount;
            $input['facility_charges_status'] = $facility->facility_charges_status;
            $input['facility_status'] = 'activated';
            $input['approved_status'] = $facility->approved_status;
            $input['data_sheet_status'] = $facility->data_sheet_status;
            $input['repayment_type'] = $facility->repayment_type;
            $input['market_value'] = $facility->market_value;
            $input['vehicle_value'] = $facility->vehicle_value;
            $input['arrears_count'] = $facility->arrears_count;
            $input['stamp_duty_applicable'] = $facility->stamp_duty_applicable;
            $input['stamp_duty'] = $facility->stamp_duty;
            $input['final_facility_amount'] = $reschedule->schedule_facility_amount;
            $input['insurance_premium'] = $facility->insurance_premium;
            $input['rmv_charges'] = $facility->rmv_charges;
            $input['introducer_commission_amount'] = $facility->introducer_commission_amount;
            $input['insurance_premium_capitalize'] = $facility->insurance_premium_capitalize;
            $input['rmv_charges_capitalize'] = $facility->rmv_charges_capitalize;
            $input['commission_amount_capitalize'] = $facility->commission_amount_capitalize;
            $input['cheque_define_status'] = $facility->cheque_define_status;
            $input['down_payment'] = $facility->down_payment;
            $scheduledFacility = LeasingFacilityDetail::create($input);

            $scheduledFacility->due_date = $this->get_first_due_date($scheduledFacility->repayment_type, $scheduledFacility->grunting_date);
            $scheduledFacility->update();

            $facility->facility_status = 'rescheduled';
            $facility->update();

            $fdo = LeasingHasFDOs::create([
                'facility_id' => $scheduledFacility->id,
                'created_by' => auth()->user()->id,
                'fdo_id' => $facility->fdo()->where('fdo_status', 'active')->first()->fdo_id,
                'fdo_status' => 'active',
                'active_date' => Carbon::now()->format('Y-m-d'),
            ]);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function new_facility_code($code)
    {
        try {
            $code_with_suffix = $code . '/R';
            return $code_with_suffix;
        } catch (\Throwable $th) {
            dd($th);
        }
    }
}
