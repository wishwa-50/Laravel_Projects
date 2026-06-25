<?php

namespace Modules\PersonalLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Models\GroupLoanProduct;
use Modules\GroupLoan\app\Traits\AmortizationScheduleTrait;
use Modules\GroupLoan\app\Traits\GroupLoanLoanInstallmentSchedule;
use Modules\PersonalLoan\app\Http\Requests\PersonalLoanFacilityDetailsRequest;
use Modules\PersonalLoan\app\Models\PersonalLoanCreditEvaluation;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityHasBankDetails;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityHasCharge;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityHasGuarantor;
use Modules\PersonalLoan\app\Models\PersonalLoanFamilyDetails;
use Modules\PersonalLoan\app\Models\PersonalLoanLoanCode;
use Modules\PersonalLoan\app\Models\PersonalLoanProduct;
use Modules\PersonalLoan\app\Models\PersonalLoanProductHasCharges;
use Modules\PersonalLoan\app\Models\PersonalLoanProductHasPeriod;
use Modules\PersonalLoan\app\Models\PersonalLoanRoute;
use Yajra\DataTables\Facades\DataTables;

class PersonalLoanFacilityDetailsController extends Controller
{
    use GroupLoanLoanInstallmentSchedule, AmortizationScheduleTrait;

    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:personal_loan-application-personal_loan_facility-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:personal_loan-application-personal_loan_facility-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:personal_loan-application-personal_loan_facility-update', ['only' => ['edit', 'update']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (Auth::user()->hasRole('super_admin')) {
                    $data = PersonalLoanFacilityDetails::with('customer', 'route.active_fdo');
                } else {
                    $branch_customer_ids = Customer::where('branch_id', \auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = PersonalLoanFacilityDetails::with('customer', 'route.active_fdo')
                     ->whereHas('customer', function ($data) {
                            $data->whereIn('branch_id', [auth()->user()->branch_id]);
                        })->latest('id');
                }
                $data = $data->when(
                    $request->facility_status != 'all',
                    function ($query) use ($request) {
                        $query->whereIn('facility_status', [$request->facility_status]);
                    }
                );
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('fdo', function ($data) {
                        $findFdo = $data->route->active_fdo;
                        foreach ($findFdo as $fdo) {
                            if ($fdo->fdo_status == "active") {
                                return $fdo->fdo->name ?? "";
                            }
                        }
                    })
                    ->addColumn('facility_charges_status', function ($data) {
                        return $data->facility_charges_status == "paid" ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_charges_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_status . '</span>';
                    })
                    ->addColumn('approved_status', function ($data) {
                        return $data->approved_status == "hoo-approve" ? '<span class="badge bg-success">HOO-approve</span>' : '<span class="badge bg-info" style=" text-transform: capitalize;">' . $data->approved_status . '</span>';
                    })
                    //                    ->addColumn('created_and_updated_at', function ($data) {
                    //                        return $data->updated_at ?? $data->created_at;
                    //                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('micro_loan-application-facility-view')) {
                            $buttons .= ' <div class="d-flex">';
                            $buttons .= ' <button class="btn btn-sm m-1 btn-info btnView" id="btnView" data-id="' . $data->id . '" title="view"><i class="ri ri-file-list-fill"></i></button>';
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-schedule my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri-window-fill" title="Schedule"></i></button>';
                            $buttons .= '</div>';
                        }
                        if (auth()->user()->can('personal_loan-approval-loan_cancellation-cancel')) {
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
            $products = GroupLoanProduct::all();
            $periods = LoanPeriods::all();
            $cros = User::all();
            $charges = LoanChargesType::all();
            $banks = Bank::all();
            return view('personalloan::Facility.index', compact('periods', 'charges', 'cros', 'products', 'banks'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('personalloan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PersonalLoanFacilityDetailsRequest $request)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $bank_data = [];
            $bank_data['bank_id'] = $request->bank_id;
            $bank_data['branch_id'] = $request->branch_id;
            $bank_data['bank_account_no'] = $request->bank_account_no;
            $periods = LoanPeriods::find($request->period);
            $customer = Customer::where('code', $request->customer_code)->first();
            $bank_data['customer_id'] = $customer->id;
            if ($customer) {
                $data = $this->group_loan_installment_schedule($periods->type, $periods->period, $request->facility_amount, $request->interest_rate);
                $input['created_by'] = auth()->user()->id;
                $input['customer_id'] = $customer->id;
                $input['period'] = $periods->period;
                $input['period_id'] = $request->period;
                $input['capital_balance'] = $request->facility_amount;
                $input['interest_balance'] = $data['total_interest_amount'];
                $input['installment'] = $data['installment_value'];
                $input['current_balance'] = $data['total_interest_amount'] + $request->facility_amount;
                $input['interest_amount'] = $data['total_interest_amount'];
                $input['agreed_amount'] = $data['total_interest_amount'] + $request->facility_amount;
                $facility = PersonalLoanFacilityDetails::create($input);

                if ($facility) {
                    $charges = PersonalLoanProductHasCharges::with('charge')->where('product_id', $facility->product_id)->get();
                    foreach ($charges as $charge) {
                        $facility_charges = PersonalLoanFacilityHasCharge::create([
                            'facility_id' => $facility->id,
                            'charge_id' => $charge->charge_id,
                            'value' => $charge->value,
                            'value_type' => $charge->value_type,
                        ]);
                    }
                    $bank_data['facility_id'] = $facility->id;
                    $bankDetails = PersonalLoanFacilityHasBankDetails::create($bank_data);
                    DB::commit();
                    return response()->json(['message' => 'Facility Created Successfully', 'status' => true], 200);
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

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('personalloan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

        $data['facility_details'] = PersonalLoanFacilityDetails::with(
            'customer',
            'bank_details',
            'bank_details.bank',
            'bank_details.branch',
            'products'
        )->findOrFail($id);
        $data['family_details'] = PersonalLoanFamilyDetails::with('customer', 'relationship', 'occupation', 'education')->where('customer_id', $data['facility_details']->customer_id)->latest('id')->first();
        $data['customer'] = Customer::with('branch', 'branch.province', 'branch.district', 'branch.city', 'title', 'gsd')->where('id', $data['facility_details']->customer_id)->first();
        $data['credit_evaluation'] = PersonalLoanCreditEvaluation::with(
            'customer',
            'facility',
            'other_incomes',
            'credit_cards',
            'loan_details',
            'other_expenses',
            'sector'
        )->where('customer_id', $data['facility_details']->customer_id)->first();

        $code = $data['facility_details']->facility_code;

        if (strpos($code, '/R') !== false) {
            $code = str_replace('/R', '', $code);
        }

        // $data['guarantors'] = PersonalLoanFacilityHasGuarantor::with('customer')
        //     ->where('facility_code', $data['facility_details']->facility_code)->get();

        $data['guarantors'] = PersonalLoanFacilityHasGuarantor::with('customer')
            ->where('facility_code', $code)->get();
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
            $periods = LoanPeriods::find($request->period);
            $customer = Customer::where('code', $request->customer_code)->first();
            $bank_data['customer_id'] = $customer->id;
            if ($customer) {
                $facility = PersonalLoanFacilityDetails::findOrFail($id);
                $data = $this->group_loan_installment_schedule($periods->type, $periods->period, $request->facility_amount, $request->interest_rate);
                $input['created_by'] = auth()->user()->id;
                $input['customer_id'] = $customer->id;
                $input['period'] = $periods->period;
                $input['period_id'] = $request->period;
                $input['capital_balance'] = $request->facility_amount;
                $input['interest_balance'] = $data['total_interest_amount'];
                $input['installment'] = $data['installment_value'];
                $input['current_balance'] = $data['total_interest_amount'] + $request->facility_amount;
                $input['interest_amount'] = $data['total_interest_amount'];
                $input['agreed_amount'] = $data['total_interest_amount'] + $request->facility_amount;
                $facility->update($input);

                if ($facility) {
                    $charges = PersonalLoanProductHasCharges::with('charge')->where('product_id', $facility->product_id)->get();

                    foreach ($charges as $charge) {
                        PersonalLoanFacilityHasCharge::updateOrCreate(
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
                    PersonalLoanFacilityHasBankDetails::updateOrCreate(
                        ['facility_id' => $facility->id],
                        $bank_data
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

    public function get_customer_detail_for_facility(Request $request)
    {
        try {
            $customer = Customer::where('code', $request->code)->first();

            if ($customer) {
                $facility = PersonalLoanFacilityDetails::where('customer_id', $customer->id)->whereNotIn('facility_status', ['pending-cancel', 'activated'])->exists();

                if ($request->has('edit')) {
                    $facility_code = PersonalLoanLoanCode::where('customer_id', $customer->id)->latest('id')->first();
                    $guarantor = PersonalLoanFacilityHasGuarantor::where('facility_code', $facility_code->facility_code)->count();
                    if ($guarantor >= 2) {
                        $products = PersonalLoanProduct::get();
                        $routes = PersonalLoanRoute::all();
                        return response()->json(['code' => $facility_code->facility_code, 'data' => $products, 'routes' => $routes]);
                    } else {
                        return response()->json(['message' => 'A minimum of 2 guarantors are required..' . '(' . $facility_code->facility_code . ')', 'status' => false], 422);
                    }
                }

                if ($facility) {
                    return response()->json(['message' => 'Customer already has an Facility loan..', 'status' => false], 422);
                } else {
                    $facility_code = PersonalLoanLoanCode::where('customer_id', $customer->id)->latest('id')->first();
                    $guarantor = PersonalLoanFacilityHasGuarantor::where('facility_code', $facility_code->facility_code)->count();
                    if ($guarantor >= 2) {
                        $products = PersonalLoanProduct::get();
                        $routes = PersonalLoanRoute::all();
                        return response()->json(['code' => $facility_code->facility_code, 'data' => $products, 'routes' => $routes]);
                    } else {
                        return response()->json(['message' => 'A minimum of 2 guarantors are required..' . '(' . $facility_code->facility_code . ')', 'status' => false], 422);
                    }
                }
            } else {
                return response()->json(['message' => 'Customer not found..', 'status' => false], 422);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_product_periods(Request $request)
    {
        try {
            $product_periods = PersonalLoanProductHasPeriod::with('period_data')->where('product_id', $request->id)->get();
            return response()->json(['data' => $product_periods]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_product_periods_rate(Request $request)
    {
        try {
            $product_periods = PersonalLoanProductHasPeriod::with('period_data')
                ->where('product_id', $request->product_id)
                ->where('period_id', $request->id)->first();
            return response()->json(['data' => $product_periods]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function find_exist_bank_acc(Request $request)
    {
        try {
            $customerBelongAcc = PersonalLoanFacilityHasBankDetails::where('bank_account_no', $request->bank_account_no)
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
