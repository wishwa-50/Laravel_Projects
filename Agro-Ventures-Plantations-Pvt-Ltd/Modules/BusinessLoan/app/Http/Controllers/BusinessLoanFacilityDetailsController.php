<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Bank;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Modules\Admin\app\Models\BankBranch;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Customer\app\Models\Customer;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\GroupLoan\app\Models\GroupLoanProduct;
use Modules\BusinessLoan\app\Models\BusinessLoanRoute;
use Modules\BusinessLoan\app\Models\BusinessLoanProduct;
use Modules\BusinessLoan\app\Models\BusinessLoanLoanCode;
use Modules\GroupLoan\app\Traits\AmortizationScheduleTrait;
use Modules\BusinessLoan\app\Models\BusinessLoanFamilyDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanCreditEvaluation;
use Modules\BusinessLoan\app\Models\BusinessLoanProductHasPeriod;
use Modules\BusinessLoan\app\Models\BusinessLoanProductHasCharges;
use Modules\GroupLoan\app\Traits\GroupLoanLoanInstallmentSchedule;
use Modules\BusinessLoan\app\Models\BussinessLoanFacilityHasCharge;
use Modules\BusinessLoan\app\Traits\BusinessLoanInstallmentSchedule;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityHasGuarantor;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityHasBankDetails;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanFacilityDetailsRequest;
use Modules\Customer\app\Models\CustomerInquiry;

class BusinessLoanFacilityDetailsController extends Controller
{
    use GroupLoanLoanInstallmentSchedule, AmortizationScheduleTrait, BusinessLoanInstallmentSchedule;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:business_loan-application-business_loan_facility-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:business_loan-application-business_loan_facility-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:business_loan-application-business_loan_facility-update', ['only' => ['edit', 'update']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = BusinessLoanFacilityDetails::with('customer')->latest('id');
                } else {
                    $data = BusinessLoanFacilityDetails::with('customer')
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
                    ->addColumn('facility_charges_status', function ($data) {
                        return $data->facility_charges_status == "paid" ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_charges_status . '</span>';
                    })
                    ->addColumn('facility_status', function ($data) {
                        return $data->facility_status == "activated" ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">' . $data->facility_status . '</span>';
                    })
                    ->addColumn('approved_status', function ($data) {
                        return $data->approved_status == "hoo-approve" ? '<span class="badge bg-success">HOO-approve</span>' : '<span class="badge bg-info" style=" text-transform: capitalize;">' . $data->approved_status . '</span>';
                    })
                    ->addColumn('created_and_updated_at', function ($data) {
                        return $data->updated_at ?? $data->created_at;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('business_loan-application-business_loan_facility-view')) {
                            $buttons .= ' <div class="d-flex">';
                            $buttons .= ' <button class="btn btn-sm m-1 btn-info btnView" id="btnView" data-id="' . $data->id . '" title="view"><i class="ri ri-file-list-fill"></i></button>';
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-schedule my-1" data-data=\'' . json_encode($data->id) . '\'><i class="ri-window-fill" title="Schedule"></i></button>';
                            $buttons .= '</div>';
                        }
                        if (auth()->user()->can('business_loan-approval-loan_cancellation-cancel')) {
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
            $banks = Bank::all();
            return view('businessloan::Facility.index', compact('banks'));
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
    public function store(BusinessLoanFacilityDetailsRequest $request)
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
                $facility = BusinessLoanFacilityDetails::create($input);
                if ($facility) {
                    $charges = BusinessLoanProductHasCharges::with('charge')->where('product_id', $facility->product_id)->get();
                    foreach ($charges as $charge) {
                        $facility_charges = BussinessLoanFacilityHasCharge::create([
                            'facility_id' => $facility->id,
                            'charge_id' => $charge->charge_id,
                            'value' => $charge->value,
                            'value_type' => $charge->value_type,
                        ]);
                    }
                    $bank_data['facility_id'] = $facility->id;
                    $bankDetails = BusinessLoanFacilityHasBankDetails::create($bank_data);
                    DB::commit();
                    return response()->json(['message' => 'Facility Details Created Successfully ', 'status' => true], 200);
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
        return view('businessloan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $data['facility_details'] = BusinessLoanFacilityDetails::with(
                'customer',
                'bank_details',
                'bank_details.bank',
                'bank_details.branch',
                'products'
            )->findOrFail($id);
            $data['family_details'] = BusinessLoanFamilyDetails::with('customer', 'relationship', 'occupation', 'education')->where('customer_id', $data['facility_details']->customer_id)->latest('id')->first();
            $data['customer'] = Customer::with('branch', 'branch.province', 'branch.district', 'branch.city', 'title', 'gsd')->where('id', $data['facility_details']->customer_id)->first();
            $data['credit_evaluation'] = BusinessLoanCreditEvaluation::with(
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


            // $data['guarantors'] = BusinessLoanFacilityHasGuarantor::with('customer')
            //     ->where('facility_code', $data['facility_details']->facility_code)->get();

            $data['guarantors'] = BusinessLoanFacilityHasGuarantor::with('customer')
                ->where('facility_code', $code)->get();

            return $data;
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            // dd($request->period);
            $input = $request->all();
            $bank_data = [];
            $bank_data['bank_id'] = $request->bank_id;
            $bank_data['branch_id'] = $request->branch_id;
            $bank_data['bank_account_no'] = $request->bank_account_no;
            $periods = LoanPeriods::find($request->period);
            $customer = Customer::where('code', $request->customer_code)->first();
            $bank_data['customer_id'] = $customer->id;
            if ($customer) {
                $facility = BusinessLoanFacilityDetails::findOrFail($id);
                $data = $this->group_loan_installment_schedule($periods->type, $periods->period, $request->facility_amount, $request->interest_rate);
                $input['updated_by'] = auth()->user()->id;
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
                    $charges = BusinessLoanProductHasCharges::with('charge')->where('product_id', $facility->product_id)->get();

                    foreach ($charges as $charge) {
                        BussinessLoanFacilityHasCharge::updateOrCreate(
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
                    BusinessLoanFacilityHasBankDetails::updateOrCreate(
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
            // dd($request);
            $user = Auth::user();

            $rules = [
                'code' => 'required|string|exists:customers,code',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Invalid customer code.',
                    'errors' => $validator->errors(),
                    'status' => false
                ], 422);
            }

            $customer = Customer::where('code', $request->code)->first();

            // $facility_exist = BusinessLoanFacilityDetails::where('customer_id', $customer->id)->whereIn('facility_status', ['pending', 'activated', 'matured'])->exists();
            $query = BusinessLoanFacilityDetails::where('customer_id', $customer->id)->whereIn('facility_status', ['pending', 'activated', 'matured']);

            // if ($request->filled('edit')) {
            //     $query->where('id', '!=', $request->edit);
            // }
            $facility_exist = $query->exists();
            // if ($facility_exist) {
            //     return response()->json(['message' => 'Customer already has another '.$query->latest('id')->first()->facility_status.' facility.', 'status' => false], 422);
            // }
            if ($request->fac_edit == null) {
                if ($facility_exist) {
                    return response()->json(['message' => 'Customer already has another '.$query->latest('id')->first()->facility_status.' facility.', 'status' => false], 422);
                }
            }

            $age = Carbon::parse($customer->dob)->age;

            if ($age < 18 || $age > 57) {
                return response()->json(['message' => "Customer cannot apply for a loan because their age is $age, which is not between 18 and 57.", 'status' => false], 422);
            }

            if ($customer) {
                $inquery_data = CustomerInquiry::whereRaw('LOWER(nic) = ?', [strtolower($customer->nic)])
                    ->where('status', 'approved')
                    ->where('facility_ststus', false)
                    ->where('inquiry_type', 'business')
                    ->latest('id')
                    ->first();

                $facility = BusinessLoanFacilityDetails::where('customer_id', $customer->id)->whereNotIn('facility_status', ['pending-cancel', 'activated'])->exists();
                if (!$request->has('edit')) {
                    if ($facility) {
                        return response()->json(['message' => 'Customer already has an Facility loan..', 'status' => false], 422);
                    } else {
                        $facility_code = BusinessLoanLoanCode::where('customer_id', $customer->id)->latest('id')->first();
                        $guarantor = BusinessLoanFacilityHasGuarantor::where('facility_code', $facility_code->facility_code)->count();
                        if ($guarantor >= 2) {
                            $products = BusinessLoanProduct::get();
                            $userBranchIds = $user->branches->pluck('id');

                            if ($userBranchIds->isNotEmpty()) {
                                $routes = BusinessLoanRoute::whereIn('branch', $userBranchIds)->get();
                            } else {
                                // User has no branches associated with them, return an empty list
                                $routes = collect();
                            }
                            return response()->json(['code' => $facility_code->facility_code, 'data' => $products, 'routes' => $routes, 'inquery_data' => $inquery_data]);
                        } else {
                            return response()->json(['message' => 'A minimum of 2 guarantors are required..' . '(' . $facility_code->facility_code . ')', 'status' =>  false], 422);
                        }
                    }
                } else {
                    $facility_code = BusinessLoanLoanCode::where('customer_id', $customer->id)->latest('id')->first();
                    $guarantor = BusinessLoanFacilityHasGuarantor::where('facility_code', $facility_code->facility_code)->count();
                    if ($guarantor >= 2) {
                        $products = BusinessLoanProduct::get();
                        $userBranchIds = $user->branches->pluck('id');

                        if ($userBranchIds->isNotEmpty()) {
                            $routes = BusinessLoanRoute::whereIn('branch', $userBranchIds)->get();
                        } else {
                            // User has no branches associated with them, return an empty list
                            $routes = collect();
                        }

                        return response()->json(['code' => $facility_code->facility_code, 'data' => $products, 'routes' => $routes, 'inquery_data' => $inquery_data]);
                    } else {
                        return response()->json(['message' => 'A minimum of 2 guarantors are required..' . '(' . $facility_code->facility_code . ')', 'status' =>  false], 422);
                    }
                }
            } else {
                return response()->json(['message' => 'Customer not found..', 'status' =>  false], 422);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function get_product_periods(Request $request)
    {
        try {
            $product_periods = BusinessLoanProductHasPeriod::with('period_data')->where('product_id', $request->id)->get();
            return response()->json(['data' => $product_periods]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function get_product_periods_rate(Request $request)
    {
        try {
            $product_periods = BusinessLoanProductHasPeriod::with('period_data')
                ->where('product_id', $request->product_id)
                ->where('period_id', $request->id)->first();
            return response()->json(['data' => $product_periods]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function bl_installment_schedule(Request $request)
    {
        try {
            $periods = LoanPeriods::find($request->product_period);
            $data = $this->business_loan_installment_schedule($periods->type, $periods->period, $request->facility_amount, $request->interest_rate);
            return response()->json(['data' => $data]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function find_exist_bank_acc(Request $request)
    {
        try {
            $customerBelongAcc = BusinessLoanFacilityHasBankDetails::where('bank_account_no', $request->bank_account_no)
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
