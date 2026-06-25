<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Customer\app\Models\Customer;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Leasings\app\Http\Requests\LeasingFacilityDetailRequest;
use Modules\Leasings\app\Models\FacilityHasOtherCharges;
use Modules\Leasings\app\Models\LeasingCreditEvaluation;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingFacilityHasCharges;
use Modules\Leasings\app\Models\LeasingFacilityHasGuarantor;
use Modules\Leasings\app\Models\LeasingFamilyDetail;
use Modules\Leasings\app\Models\LeasingHasBankDetails;
use Modules\Leasings\app\Models\LeasingHasFDOs;
use Modules\Leasings\app\Models\LeasingInsurancePremium;
use Modules\Leasings\app\Models\LeasingIntroducerDetail;
use Modules\Leasings\app\Models\LeasingLoanCode;
use Modules\Leasings\app\Models\LeasingPDCSecurity;
use Modules\Leasings\app\Models\LeasingProduct;
use Modules\Leasings\app\Models\LeasingProductHasCharges;
use Modules\Leasings\app\Models\LeasingProductHasPeriod;
use Modules\Leasings\app\Models\LeasingSupplierDetail;
use Modules\Leasings\app\Models\LeasingVehicleDetail;
use Modules\Leasings\app\Traits\LeasingAmortisationTrait;
use Yajra\DataTables\Facades\DataTables;

class LeasingFacilityDetailController extends Controller
{
    use LeasingAmortisationTrait;
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:leasing-application-facility_details-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:leasing-application-facility_details-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:leasing-application-facility_details-update|leasing-report-loan_detail-view', ['only' => ['edit', 'update']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingFacilityDetail::with('customer', 'products', 'charges', 'bank_details', 'fdo', 'facility_cancel');
                } else {
                    $data = LeasingFacilityDetail::with('customer', 'products', 'charges', 'bank_details', 'fdo', 'facility_cancel')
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
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-schedule my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri-window-fill" title="Schedule"></i></button>';
                            $buttons .= '</div>';
                        }
                        //                        if (auth()->user()->can('edit-user')) {
                        // $buttons .= ' <button class="btn btn-warning btn-sm">Edit</button>';
                        //                        }
                        //                        if (auth()->user()->can('delete-user')) {
                        // $buttons .= ' <button class="btn btn-danger  btn-sm">Delete</button>';
                        //                        }
                        if (auth()->user()->can('leasing-approval-loan_cancellation-cancel')) {
                            if (empty($data->payments->count() > 0)) {
                                if (empty($data->facility_cancel->count() > 0)) {
                                    $buttons .= '<button class="btn btn-sm m-1 btn-danger btnCancel" id="btnCancel" ';
                                    $buttons .= 'data-id="' . $data->id . '" title="Cancel"><i class="ri-close-circle-line"></i></button>';
                                }
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'facility_charges_status', 'facility_status', 'approved_status'])
                    ->make(true);
            }
            $products = LeasingProduct::all();
            $periods = LoanPeriods::all();
            $banks = Bank::all();
            return view('leasings::Facility.index', compact('periods', 'products', 'banks'));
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
    public function store(LeasingFacilityDetailRequest $request)
    {
        // dd($request->all());
        //  $input = $request->all();
        //  dd($input['period_id']);
        DB::beginTransaction();
        try {
            $input = $request->all();
            $bank_data = [];
            $bank_data['bank_id'] = $request->bank_id;
            $bank_data['branch_id'] = $request->branch_id;
            $bank_data['bank_account_no'] = $request->bank_account_no;
            $periods = LoanPeriods::find($request->period_id);
            $customer = Customer::where('code', $request->customer_code)->first();
            $bank_data['customer_id'] = $customer->id;
            if ($customer) {
                $data = $this->installment($request->final_facility_amount, $request->interest_rate, $periods->period, $request->down_payment);
                $input['created_by'] = auth()->user()->id;
                $input['customer_id'] = $customer->id;
                $input['period'] = $periods->period;
                $input['capital_balance'] = $request->final_facility_amount;
                $input['interest_balance'] = $data['total_interest_amount'];
                $input['interest_amount'] = $data['total_interest_amount'];
                $input['installment'] = $data['installment_value'];
                $input['current_balance'] = $data['total_interest_amount'] + $request->final_facility_amount;
                $input['agreed_amount'] = $data['total_interest_amount'] + $request->final_facility_amount;
                $input['ref_no'] = FinanceGlTransaction::maxReferenceNo() + 1;
                $facility = LeasingFacilityDetail::create($input);

                $this->processFacilityCharges($request, $facility, 'insurance_premium', 'insurance_premium_capitalize', 'cash_in_hand_insurance_premium');
                $this->processFacilityCharges($request, $facility, 'rmv_charges', 'rmv_charges_capitalize', 'cash_in_hand_rmv_charges');


                if ($facility) {

                    $charges = LeasingProductHasCharges::with('charge')->where('product_id', $facility->product_id)->get();

                    foreach ($charges as $charge) {
                        LeasingFacilityHasCharges::create([
                            'facility_id' => $facility->id,
                            'charge_id' => $charge->charge_id,
                            'value' => $charge->value,
                            'value_type' => $charge->value_type,
                        ]);
                    }

                    LeasingHasBankDetails::create(['facility_id' => $facility->id] + $bank_data);
                    LeasingHasFDOs::create([
                        'facility_id' => $facility->id,
                        'created_by' => auth()->user()->id,
                        'fdo_id' => $request->loan_officer_id,
                        'fdo_status' => 'active',
                        'active_date' => Carbon::now()->format('Y-m-d'),
                    ]);
                    $facility_code_id=LeasingLoanCode::where('facility_code',$facility->facility_code)->first();
                    $vehicle_detail=LeasingVehicleDetail::where('facility_code_id',$facility_code_id->id)->first();
                    $insurancePremium = [
                        'facility_id'=> $facility->id,
                        'vehicle_detail_id'=> $vehicle_detail->id,
                        'insurance_company_id'=>$vehicle_detail->insurance_company_id,
                        'insurance_amount'=>$vehicle_detail->insurance_amount,
                        'insurance_premium'=>$vehicle_detail->insurance_premium,
                        'starting_date'=>$vehicle_detail->starting_date,
                        'expiry_date'=>$vehicle_detail->expiry_date,
                    ];
                    LeasingInsurancePremium::create($insurancePremium);
                    DB::commit();
                    return response()->json([
                        'message' => 'Facility Created Successfully !',
                        'next'=>true,
                        'next_path'=>route('leasing.leasing_cheque_define.index'),
                        'next_process_name' => 'Cheque Define',
                        'next_param_name' => 'customer_code',
                        'next_param_value'=> $customer->code ?? '',
                        'status' => true
                    ], 200);
                } else {
                    DB::rollBack();
                    return response()->json(['message' => 'server error', 'status' => false], 500);
                }
            }
            DB::rollBack();
            return response()->json(['message' => 'server error', 'status' => false], 500);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function processFacilityCharges($request, $facility, $chargeType, $capitalizeField, $cashField)
    {
        if ($request->$capitalizeField == 1 && $request->$cashField != null) {
            $otherCharge = FacilityHasOtherCharges::updateOrCreate(
                ['facility_id' => $facility->id, 'charges_type' => $chargeType],
                ['amount' => $request->$cashField]
            );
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
        $data['facility_details'] = LeasingFacilityDetail::with(
            'customer',
            'bank_details',
            'bank_details.bank',
            'bank_details.branch',
            'products',
            'fdo.fdo'
        )
            ->findOrFail($id);
        $data['family_details'] = LeasingFamilyDetail::with('customer', 'relationship', 'occupation', 'education')->where('customer_id', $data['facility_details']->customer_id)->latest('id')->first();
        $data['customer'] = Customer::with('branch', 'branch.province', 'branch.district', 'branch.city', 'title', 'gsd')->where('id', $data['facility_details']->customer_id)->first();
        $data['credit_evaluation'] = LeasingCreditEvaluation::with(
            'customer',
            'facility',
            'other_incomes',
            'credit_cards',
            'loan_details',
            'other_expenses',
            'sector'
        )->where('customer_id', $data['facility_details']->customer_id)->first();
        $data['guarantors'] = LeasingFacilityHasGuarantor::with('customer')
            ->where('facility_code', $data['facility_details']->facility_code)->get();
        $data['vehicle_details'] = LeasingVehicleDetail::with(
            'valuation_company',
            'insurance_company',
            'created_by_user',
            'supplier',
            'customer',
            'facility',
            'vehicle_model',
            'vehicle_make',
            'vehicle_type'
        )->where('customer_id', $data['facility_details']->customer_id)->first();
        $data['introducer'] = LeasingIntroducerDetail::with('customer', 'facility', 'title')->where('customer_id', $data['facility_details']->customer_id)->first();
        $data['pdc_security'] = LeasingPDCSecurity::with('customer', 'facility', 'bank')->where('customer_id', $data['facility_details']->customer_id)->first();
        return $data;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $bank_data = [];
            $bank_data['bank_id'] = $request->bank_id;
            $bank_data['branch_id'] = $request->branch_id;
            $bank_data['bank_account_no'] = $request->bank_account_no;
            $periods = LoanPeriods::find($request->period_id);
            $customer = Customer::where('code', $request->customer_code)->first();
            $bank_data['customer_id'] = $customer->id;
            if ($customer) {
                $facility = LeasingFacilityDetail::findOrFail($id);

                $data = $this->installment($request->final_facility_amount, $request->interest_rate, $periods->period, $request->down_payment);
                $input['created_by'] = auth()->user()->id;
                $input['customer_id'] = $customer->id;
                $input['period'] = $periods->period;
                $input['capital_balance'] = $request->final_facility_amount;
                $input['interest_balance'] = $data['total_interest_amount'];
                $input['interest_amount'] = $data['total_interest_amount'];
                $input['installment'] = $data['installment_value'];
                $input['current_balance'] = $data['total_interest_amount'] + $request->final_facility_amount;
                $input['agreed_amount'] = $data['total_interest_amount'] + $request->final_facility_amount;
                $facility->update($input);

            // dd($facility);

                $this->processFacilityCharges($request, $facility, 'insurance_premium', 'insurance_premium_capitalize', 'cash_in_hand_insurance_premium');
                $this->processFacilityCharges($request, $facility, 'rmv_charges', 'rmv_charges_capitalize', 'cash_in_hand_rmv_charges');

                if ($facility) {
                    $charges = LeasingProductHasCharges::with('charge')->where('product_id', $facility->product_id)->get();

                    foreach ($charges as $charge) {
                        LeasingFacilityHasCharges::updateOrCreate(
                            [
                                'facility_id' => $facility->id,
                                'charge_id' => $charge->charge_id,
                            ],
                            [
                                'value' => $charge->value,
                                'value_type' => $charge->value_type,
                            ]
                        );
                    }

                    $bank_data['facility_id'] = $facility->id;
                    LeasingHasBankDetails::updateOrCreate(
                        ['facility_id' => $facility->id],
                        $bank_data
                    );

                    LeasingHasFDOs::updateOrCreate(
                        ['facility_id' => $facility->id, 'fdo_id' => $request->loan_officer_id],
                        [
                            'created_by' => auth()->user()->id,
                            'fdo_status' => 'active',
                            'active_date' => Carbon::now()->format('Y-m-d'),
                        ]
                    );

                    DB::commit();
                    return response()->json([
                        'message' => 'Facility Updated Successfully !',
                        'status' => true
                    ], 200);
                } else {
                    DB::rollBack();
                    return response()->json(['message' => 'server error', 'status' => false], 500);
                }
            }
            DB::rollBack();
            return response()->json(['message' => 'server error', 'status' => false], 500);
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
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

    public function get_charges()
    {
        $charges = LoanChargesType::with('product.main_product')
            ->whereHas('product.main_product', function ($q) {
                $q->where('main_product', '=', 'HP');
            })->get();
        return $charges;
    }

    public function get_loan_officers()
    {
        $fdo = User::with('userDetails', 'userDetails.designation')->get();
        // User::with('userDetails', 'userDetails.designation')
        //     ->whereHas('userDetails.designation', function ($query) {
        //         $query->whereIn('code', ['FDO', 'fdo']);
        //     })->get();
        return $fdo;
    }

    public function get_product_periods(Request $request)
    {
        try {
            $product_periods = LeasingProductHasPeriod::with('period_data')
                ->where('product_id', $request->id)->get();
            return response()->json(['data' => $product_periods]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_customer_detail_for_facility(Request $request)
    {
        try {
            $customer = Customer::where('code', $request->code)->first();
            if (!empty($customer)) {
                $insurancePremium = LeasingVehicleDetail::where('customer_id', $customer->id)->pluck('insurance_premium');
                $facilityCodes = LeasingFamilyDetail::whereHas('customer', function ($query) use ($request) {
                    $query->where('code', $request->code);
                })
                    ->where('status', 'active')
                    ->with('facility')
                    ->get()
                    ->value('facility.facility_code');

                if (empty($facilityCodes)) {
                    return response()->json(['message' => 'Please add family details before adding a facility.'], 422);
                } else {
                    $loan_code = LeasingLoanCode::where('facility_code', $facilityCodes)->first();
                    $exist_record = LeasingFacilityDetail::where('facility_code', $facilityCodes)->exists();
                    $check_evaluation = LeasingCreditEvaluation::where('customer_id', $customer->id)
                        ->where('facility_code_id', $loan_code->id)
                        ->first();

                    if (!$request->has('edit')) {
                        if ($exist_record) {
                            return response()->json([
                                'message' => 'Customer already has an Facility loan..' . '(' . $facilityCodes . ')',
                                'status' => $exist_record
                            ], 422);
                        }
                    }

                    if ($check_evaluation) {
                        $guarantor = LeasingFacilityHasGuarantor::where('facility_code', $loan_code->facility_code)->count();

                        if ($guarantor >= 2) {
                            $count = LeasingFacilityDetail::where('customer_id', $customer->id)->count();
                            if ($count > 0) {
                                $limit = $count;
                            }
                            $products = LeasingProduct::oldest()->get();

                            return response()->json([
                                'code' => $facilityCodes,
                                'data' => $products,
                                'insurancePremium' => $insurancePremium
                            ]);
                        } else {
                            return response()->json([
                                'message' => 'A minimum of 2 guarantors are required..' . '(' . $loan_code->facility_code . ')',
                                'status' => false
                            ], 422);
                        }
                    } else {
                        return response()->json([
                            'message' => 'Customer does not have credit evaluation; Do credit evaluation before adding facility details.' . '(' . $facilityCodes . ')',
                            'status' => $exist_record
                        ], 422);
                    }
                }
            } else {
                return response()->json([
                    'message' => 'Customer Does Not Exists For Given Customer Code',
                    'status' => false
                ], 422);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    public function get_product_periods_rate(Request $request)
    {
        try {
            $product_periods = LeasingProductHasPeriod::with('period_data')
                ->where('product_id', $request->product_id)
                ->where('period_id', $request->id)->first();


            return response()->json(['data' => $product_periods]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function loan_installment(Request $request)
    {
        try {
            $periods = LoanPeriods::find($request->product_period);
            $data = $this->installment($request->facility_amount, $request->interest_rate, $periods->period, $request->down_payment);
            return response()->json(['installment' => $data]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function find_exist_bank_acc(Request $request)
    {
        try {
            $customerBelongAcc = LeasingHasBankDetails::where('bank_account_no', $request->bank_account_no)
                ->pluck('customer_id')
                ->first();

            $getCustomer = Customer::where('code', $request->customer_code)->first();

            if (!empty($customerBelongAcc)) {
                if ($customerBelongAcc != $getCustomer->id) {
                    return response()->json([
                        'message' => 'This bank account number cannot be used because it belongs to a ' . $getCustomer->name_with_initial . ' = (' . $getCustomer->code . ').',
                        'status' => false
                    ], 422);
                }
            }

            return response()->json([
                'message' => 'Bank account number is valid for the provided customer.',
                'status' => true
            ]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
