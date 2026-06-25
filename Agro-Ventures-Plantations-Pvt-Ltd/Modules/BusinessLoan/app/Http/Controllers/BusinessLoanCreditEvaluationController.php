<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Sector;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanCreditEvaluationRequest;
use Modules\BusinessLoan\app\Models\BusinessLoanCreditEvaluation;
use Modules\BusinessLoan\app\Models\BusinessLoanCustomerCreditCardDetail;
use Modules\BusinessLoan\app\Models\BusinessLoanCustomerLoanDetail;
use Modules\BusinessLoan\app\Models\BusinessLoanCustomerOtherExpenses;
use Modules\BusinessLoan\app\Models\BusinessLoanCustomerOtherIncome;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanFamilyDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanLoanCode;
use Modules\Customer\app\Models\Customer;
use Yajra\DataTables\DataTables;

class BusinessLoanCreditEvaluationController extends Controller
{
    use CommonCRUDTrait;
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:business_loan-application-credit_evaluation-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:business_loan-application-credit_evaluation-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:business_loan-application-credit_evaluation-update', ['only' => ['edit', 'update']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {

            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = BusinessLoanCreditEvaluation::with('customer', 'facility');
                } else {
                    $data = BusinessLoanCreditEvaluation::with('customer', 'facility')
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
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('business_loan-application-credit_evaluation-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('business_loan-application-credit_evaluation-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-edit-fill"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('businessloan::CreditEvaluation.index');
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
    public function store(BusinessLoanCreditEvaluationRequest $request)
    {
        DB::beginTransaction();
        try {
            $customer = Customer::where('code', $request->customer_code)->first();
            $facility = BusinessLoanLoanCode::where('facility_code', $request->facility_code)->first();
            $input = $request->all();
            $input['customer_id'] = $customer->id;
            $input['facility_code_id'] = $facility->id;
            $creditEvaluation = BusinessLoanCreditEvaluation::create($input);

            if ($creditEvaluation) {
                if (!empty($input['other_income_description'])) {
                    $other_income_filtered = array_filter($input['other_income_description'], function ($value) {
                        return $value !== null;
                    });
                    if (!empty($other_income_filtered)) {
                        $other_income_description = $request->other_income_description;
                        $other_income_amount = $request->other_income_amount;
                        foreach ($other_income_filtered as $index => $value) {
                            $request->merge([
                                'evaluation_id' => $creditEvaluation->id,
                                'description' => $other_income_description[$index],
                                'amount' => $other_income_amount[$index],
                                'created_by' => auth()->user()->id,
                            ]);
                            $otherIncome = $this->commonCreate($request->all(), BusinessLoanCustomerOtherIncome::class);
                        }
                    }
                }
                if (!empty($input['bank_name'])) {
                    $other_credit_card = array_filter($input['bank_name'], function ($value) {
                        return $value !== null;
                    });
                    if (!empty($other_credit_card)) {
                        $credit_limit = $request->credit_limit;
                        $bank_name = $request->bank_name;
                        $monthly_commitment = $request->monthly_comitment;
                        foreach ($other_credit_card as $index => $value) {
                            $request->merge([
                                'evaluation_id' => $creditEvaluation->id,
                                'credit_limit' => $credit_limit[$index],
                                'bank_name' => $bank_name[$index],
                                'monthly_commitment' => $monthly_commitment[$index],
                                'created_by' => auth()->user()->id,
                            ]);
                            $creditCard = $this->commonCreate($request->all(), BusinessLoanCustomerCreditCardDetail::class);
                        }
                    }
                }
                if (!empty($input['company'])) {
                    $existing_loan = array_filter($input['company'], function ($value) {
                        return $value !== null;
                    });
                    if (!empty($existing_loan)) {
                        $company = $request->company;
                        $loan_amount = $request->loan_amount;
                        $installment = $request->installment;
                        foreach ($existing_loan as $index => $value) {
                            $request->merge([
                                'evaluation_id' => $creditEvaluation->id,
                                'company' => $company[$index],
                                'loan_amount' => $loan_amount[$index],
                                'installment' => $installment[$index],
                                'created_by' => auth()->user()->id,
                            ]);
                            $existing_loans = $this->commonCreate($request->all(), BusinessLoanCustomerLoanDetail::class);
                        }
                    }
                }
                if (!empty($input['other_ex_reason'])) {
                    $otherExpenses = array_filter($input['other_ex_reason'], function ($value) {
                        return $value !== null;
                    });
                    if (!empty($otherExpenses)) {
                        $other_ex_reason = $request->other_ex_reason;
                        $other_ex_amount = $request->other_ex_amount;
                        foreach ($otherExpenses as $index => $value) {
                            $request->merge([
                                'evaluation_id' => $creditEvaluation->id,
                                'description' => $other_ex_reason[$index],
                                'expenses' => $other_ex_amount[$index],
                                'created_by' => auth()->user()->id,
                            ]);
                            $otherExpenses = $this->commonCreate($request->all(), BusinessLoanCustomerOtherExpenses::class);
                        }
                    }
                }
                DB::commit();
                return response()->json([
                    'message' => 'Credit Evaluation Created Successfully',
                    'next' => true,
                    'next_path' => route('business_loan.business_loan_guarantor_details.index'), //credit_evaluation/
                    'next_process_name' => 'Guarantor Details',
                    'next_param_name' => 'facility_code',
                    'next_param_value' => $facility->facility_code ?? '',
                    'status' => true
                ], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'something went wrong please try again !', 'status' => false], 500);
            }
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
        try {
            $data = BusinessLoanCreditEvaluation::with(
                'customer',
                'facility',
                'other_incomes',
                'credit_cards',
                'loan_details',
                'other_expenses'
            )->findOrFail($id);
            return response()->json($data);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $data = BusinessLoanCreditEvaluation::with(
                'customer',
                'facility',
                'other_incomes',
                'credit_cards',
                'loan_details',
                'other_expenses'
            )->findOrFail($id);
            return response()->json($data);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BusinessLoanCreditEvaluationRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $input['updated_by'] = auth()->user()->id;
            $creditEvaluation = BusinessLoanCreditEvaluation::find($id);
            $creditEvaluation->update($input);
            $creditEvaluation->other_incomes()->delete();
            $creditEvaluation->credit_cards()->delete();
            $creditEvaluation->loan_details()->delete();
            $creditEvaluation->other_expenses()->delete();
            if ($creditEvaluation) {
                if (!empty($input['other_income_description'])) {
                    $other_income_filtered = array_filter($input['other_income_description'], function ($value) {
                        return $value !== null;
                    });
                    if (!empty($other_income_filtered)) {
                        $other_income_description = $request->other_income_description;
                        $other_income_amount = $request->other_income_amount;
                        foreach ($other_income_filtered as $index => $value) {
                            $request->merge([
                                'evaluation_id' => $creditEvaluation->id,
                                'description' => $other_income_description[$index],
                                'amount' => $other_income_amount[$index],
                                'created_by' => auth()->user()->id,
                            ]);
                            $otherIncome = $this->commonCreate($request->all(), BusinessLoanCustomerOtherIncome::class);
                        }
                    }
                }
                if (!empty($input['bank_name'])) {
                    $other_credit_card = array_filter($input['bank_name'], function ($value) {
                        return $value !== null;
                    });
                    if (!empty($other_credit_card)) {
                        $credit_limit = $request->credit_limit;
                        $bank_name = $request->bank_name;
                        $monthly_commitment = $request->monthly_comitment;
                        foreach ($other_credit_card as $index => $value) {
                            $request->merge([
                                'evaluation_id' => $creditEvaluation->id,
                                'credit_limit' => $credit_limit[$index],
                                'bank_name' => $bank_name[$index],
                                'monthly_commitment' => $monthly_commitment[$index],
                                'created_by' => auth()->user()->id,
                            ]);
                            $creditCard = $this->commonCreate($request->all(), BusinessLoanCustomerCreditCardDetail::class);
                        }
                    }
                }
                if (!empty($input['company'])) {
                    $existing_loan = array_filter($input['company'], function ($value) {
                        return $value !== null;
                    });
                    if (!empty($existing_loan)) {
                        $company = $request->company;
                        $loan_amount = $request->loan_amount;
                        $installment = $request->installment;
                        foreach ($existing_loan as $index => $value) {
                            $request->merge([
                                'evaluation_id' => $creditEvaluation->id,
                                'company' => $company[$index],
                                'loan_amount' => $loan_amount[$index],
                                'installment' => $installment[$index],
                                'created_by' => auth()->user()->id,
                            ]);
                            $existing_loans = $this->commonCreate($request->all(), BusinessLoanCustomerLoanDetail::class);
                        }
                    }
                }
                if (!empty($input['other_ex_reason'])) {
                    $otherExpenses = array_filter($input['other_ex_reason'], function ($value) {
                        return $value !== null;
                    });
                    if (!empty($otherExpenses)) {
                        $other_ex_reason = $request->other_ex_reason;
                        $other_ex_amount = $request->other_ex_amount;
                        foreach ($otherExpenses as $index => $value) {
                            $request->merge([
                                'evaluation_id' => $creditEvaluation->id,
                                'description' => $other_ex_reason[$index],
                                'expenses' => $other_ex_amount[$index],
                                'created_by' => auth()->user()->id,
                            ]);
                            $otherExpenses = $this->commonCreate($request->all(), BusinessLoanCustomerOtherExpenses::class);
                        }
                    }
                }
                DB::commit();
                return response()->json(['message' => 'Credit Evaluation Updated Successfully', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'something went wrong please try again !', 'status' => false], 500);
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

    public function get_customer_details(Request $request)
    {
        try {
            $facilityCodes = BusinessLoanFamilyDetails::with('customer')
                ->whereHas('customer', function ($query) use ($request) {
                    $query->where('code', $request->code);
                })
                ->where('status', 'active')
                ->with('facility')
                ->get()
                ->value('facility.facility_code');
            $is_facility = $this->check_customer_family_details($facilityCodes);
            $business_loan_facility_code = BusinessLoanLoanCode::where('facility_code', $facilityCodes)->first();
            $exist_credit_evaluation = BusinessLoanCreditEvaluation::where('facility_code_id', $business_loan_facility_code->id)->first();
            if ($exist_credit_evaluation) {
                return response()->json(['message' => 'Customer already has a credit evaluation..' . '(' . $facilityCodes . ')', 'status' => $is_facility], 422);
            }
            if ($is_facility) {
                $facility_code = BusinessLoanFacilityDetails::where('facility_code', $facilityCodes)
                    ->whereNotIn('facility_status', ['settled', 'write-off'])
                    ->pluck('facility_code')
                    ->first();
                return response()->json(['message' => 'Customer already has an active Facility loan..' . '(' . $facility_code . ')', 'status' => $is_facility], 422);
            } else {
                return response()->json(['code' => $facilityCodes]);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function check_customer_family_details($facility_code)
    {
        try {
            $is_facility = BusinessLoanFacilityDetails::where('facility_code', $facility_code)->whereNotIn('facility_status', ['settled', 'write-off'])->exists();
            return $is_facility;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_business_sectors()
    {
        try {
            $business_category = Sector::all();
            return response()->json(['business_category' => $business_category, 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
