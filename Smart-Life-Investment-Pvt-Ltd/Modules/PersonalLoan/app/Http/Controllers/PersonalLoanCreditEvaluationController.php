<?php

namespace Modules\PersonalLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Sector;
use Modules\Customer\app\Models\Customer;
use Modules\PersonalLoan\app\Http\Requests\PersonalLoanCreditEvaluationRequest;
use Modules\PersonalLoan\app\Models\PersonalLoanCreditEvaluation;
use Modules\PersonalLoan\app\Models\PersonalLoanCustomerCreditCardDetail;
use Modules\PersonalLoan\app\Models\PersonalLoanCustomerLoanDetail;
use Modules\PersonalLoan\app\Models\PersonalLoanCustomerOtherExpenses;
use Modules\PersonalLoan\app\Models\PersonalLoanCustomerOtherIncome;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Modules\PersonalLoan\app\Models\PersonalLoanFamilyDetails;
use Modules\PersonalLoan\app\Models\PersonalLoanLoanCode;
use Yajra\DataTables\DataTables;

class PersonalLoanCreditEvaluationController extends Controller
{
    use CommonCRUDTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = PersonalLoanCreditEvaluation::with('customer', 'facility');//->latest('id');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-edit-fill"></i></button> ';
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('personalloan::CreditEvaluation.index');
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
    public function store(PersonalLoanCreditEvaluationRequest $request)
    {
        DB::beginTransaction();
        try {
            $customer = Customer::where('code', $request->customer_code)->first();
            $facility = PersonalLoanLoanCode::where('facility_code', $request->facility_code)->first();
            $input = $request->all();
            $input['customer_id'] = $customer->id;
            $input['facility_code_id'] = $facility->id;
            $creditEvaluation = PersonalLoanCreditEvaluation::create($input);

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
                            $otherIncome = $this->commonCreate($request->all(), PersonalLoanCustomerOtherIncome::class);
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
                            $creditCard = $this->commonCreate($request->all(), PersonalLoanCustomerCreditCardDetail::class);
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
                            $existing_loans = $this->commonCreate($request->all(), PersonalLoanCustomerLoanDetail::class);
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
                            $otherExpenses = $this->commonCreate($request->all(), PersonalLoanCustomerOtherExpenses::class);
                        }
                    }
                }
                DB::commit();
                return response()->json([
                    'message' => 'Credit Evaluation Created Successfully',
                    'next' => true,
                    'next_path' => route('personal_loan.personal_loan_guarantor_details.index'), //credit_evaluation/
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
            $data = PersonalLoanCreditEvaluation::with(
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
            $data = PersonalLoanCreditEvaluation::with(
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
    public function update(PersonalLoanCreditEvaluationRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $input['updated_by'] = auth()->user()->id;
            $creditEvaluation = PersonalLoanCreditEvaluation::find($id);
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
                            $otherIncome = $this->commonCreate($request->all(), PersonalLoanCustomerOtherIncome::class);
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
                            $creditCard = $this->commonCreate($request->all(), PersonalLoanCustomerCreditCardDetail::class);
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
                            $existing_loans = $this->commonCreate($request->all(), PersonalLoanCustomerLoanDetail::class);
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
                            $otherExpenses = $this->commonCreate($request->all(), PersonalLoanCustomerOtherExpenses::class);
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

            $facilityCodes = PersonalLoanFamilyDetails::with('customer')
                ->whereHas('customer', function ($query) use ($request) {
                    $query->where('code', $request->code);
                })
                ->where('status', 'active')
                ->with('facility')
                ->get()
                ->value('facility.facility_code');

            $is_facility = $this->check_customer_family_details($facilityCodes);

            $business_loan_facility_code = PersonalLoanLoanCode::where('facility_code', $facilityCodes)->first();
            if ($business_loan_facility_code) {
                $exist_credit_evaluation = PersonalLoanCreditEvaluation::where('facility_code_id', $business_loan_facility_code->id)->first();
                if ($exist_credit_evaluation) {
                    return response()->json(['message' => 'Customer already has a credit evaluation..' . '(' . $facilityCodes . ')', 'status' => $is_facility], 422);
                }
            }

            if ($is_facility) {
                $facility_code = PersonalLoanFacilityDetails::where('facility_code', $facilityCodes)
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
            $is_facility = PersonalLoanFacilityDetails::where('facility_code', $facility_code)->whereNotIn('facility_status', ['settled', 'write-off'])->exists();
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
