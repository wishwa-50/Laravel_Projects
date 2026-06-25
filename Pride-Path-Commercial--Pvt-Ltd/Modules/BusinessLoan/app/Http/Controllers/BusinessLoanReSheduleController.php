<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Traits\FirstDueDateTrait;
use Illuminate\Http\RedirectResponse;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Customer\app\Models\Customer;
use Modules\BusinessLoan\app\Models\BusinessLoanReShedule;
use Modules\GroupLoan\app\Models\GroupLoanProductHasPeriod;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Traits\BusinessLoanInstallmentSchedule;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanReSheduleRequest;

class BusinessLoanReSheduleController extends Controller
{
    use BusinessLoanInstallmentSchedule,FirstDueDateTrait;

    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:business_loan-operation-reschedule-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:business_loan-operation-reschedule-view|business_loan-operation-reschedule-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:business_loan-operation-reschedule-update', ['only' => ['edit', 'update']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = BusinessLoanReShedule::with('customer', 'facility.products', 'loan_period');
                } else {
                    $data = BusinessLoanReShedule::with('customer', 'facility.products', 'loan_period')->whereHas('customer',function ($q){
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
                        if (auth()->user()->can('business_loan-operation-reschedule-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal"';
                            $buttons .= 'class="btn btn-info btn-sm btn-show m-1" data-data="' . $data->id . '"><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('business_loan-operation-reschedule-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal"';
                            $buttons .= 'class="btn btn-warning btn-sm btn-edit m-1" data-data="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('businessloan::LoanReSchedule.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('businessloan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BusinessLoanReSheduleRequest $request)
    {
        try {
            $input = $request->all();
            $facility = BusinessLoanFacilityDetails::where('facility_code', $request->facility_code)->first();
            $input['facility_id'] = $facility->id;
            $input['customer_id'] = $facility->customer_id;
            $input['requested_user_id'] = auth()->user()->id;
            $input['request_ip'] = $request->ip();
            $input['created_by'] = auth()->user()->id;
            $data = BusinessLoanReShedule::create($input);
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
        return $data = BusinessLoanReShedule::with('customer', 'facility.products.periods.period_data', 'loan_period')->find($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('businessloan::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BusinessLoanReSheduleRequest $request, $id)
    {
        try {
            $input = $request->all();
            $input['updated_by'] = auth()->user()->id;
            $data = BusinessLoanReShedule::find($id);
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

    public function bl_get_re_shedule_data(Request $request)
    {
        try {
            $periods = LoanPeriods::find($request->product_period_id);
            $data = $this->business_loan_installment_schedule($periods->type, $periods->period, $request->facility_amount, $request->interest_rate);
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
                    $data = BusinessLoanReShedule::with('customer', 'facility.products', 'loan_period')->where('status', 'pending');
                } else {
                    $data = BusinessLoanReShedule::with('customer', 'facility.products', 'loan_period')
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
                        if (auth()->user()->can('business_loan-operation-reschedule-approve')) {
                            $buttons .= ' <button data-bs-toggle="modal"';
                            $buttons .= 'class="btn btn-success btn-sm btn-approve m-1" data-data="' . $data->id . '"><i class="ri  ri-check-line"></i></button> ';
                        }
                        if (auth()->user()->can('business_loan-operation-reschedule-reject')) {
                            $buttons .= ' <button data-bs-toggle="modal"';
                            $buttons .= 'class="btn btn-danger btn-sm btn-reject m-1" data-data="' . $data->id . '"><i class="ri  ri-close-circle-line"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('businessloan::RescheduleApproval.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function reschedule_reject(Request $request)
    {
        DB::beginTransaction();
        try {
            $reschedule = BusinessLoanReShedule::find($request->id);
            $reschedule->status = 'rejected';
            $reschedule->update();
            return response()->json(['message' => 'Settlement & Rebate Rejected success', 'status' => true], 200);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function reschedule_approved(Request $request)
    {
        DB::beginTransaction();
        try {
            $reschedule = BusinessLoanReShedule::find($request->id);
            $reschedule->status = 'approved';
            $reschedule->update();

            $facility = BusinessLoanFacilityDetails::where('id', $reschedule->facility_id)->first();

            $periods = LoanPeriods::find($reschedule->re_schedule_period_id);

            $data = $this->business_loan_installment_schedule($periods->type, $periods->period, $reschedule->schedule_facility_amount, $reschedule->re_schedule_rate);

            $input['created_by'] = auth()->user()->id;
            $input['grunting_date'] = Carbon::now();
            $input['inspection_date'] = $facility->inspection_date;
            $input['od_rate'] = $facility->od_rate;
            $input['customer_id'] = $reschedule->customer_id;
            $input['facility_code'] = $this->new_facility_code($facility->facility_code);
            $input['period'] = $periods->period;
            $input['no_installment'] = $periods->period;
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
            $scheduledFacility = BusinessLoanFacilityDetails::create($input);

            $scheduledFacility->due_date = $this->get_first_due_date($scheduledFacility->repayment_type, $scheduledFacility->grunting_date);
            $scheduledFacility->update();

            $facility->facility_status = 'rescheduled';
            $facility->update();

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
