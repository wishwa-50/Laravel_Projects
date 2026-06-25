<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Rules\ValidCustomerCode;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\app\Http\Requests\LeasingCreditEvaluationRequest;
use Modules\Leasings\app\Models\LeasingCreditEvaluation;
use Modules\Leasings\app\Models\LeasingCustomerCreditCardDetail;
use Modules\Leasings\app\Models\LeasingCustomerLoanDetail;
use Modules\Leasings\app\Models\LeasingCustomerOtherExpense;
use Modules\Leasings\app\Models\LeasingCustomerOtherIncome;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingFamilyDetail;
use Modules\Leasings\app\Models\LeasingLoanCode;
use Yajra\DataTables\DataTables;

class LeasingCreditEvaluationController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:leasing-application-credit_evaluation-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:leasing-application-credit_evaluation-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:leasing-application-credit_evaluation-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if (auth()->user()->hasRole('super_admin')) {
                    $data = LeasingCreditEvaluation::with('customer', 'facility')->latest('id');
                }else{
                    $data = LeasingCreditEvaluation::with('customer', 'facility')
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
                        if (auth()->user()->can('leasing-application-credit_evaluation-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal"';
                            $buttons .= 'class="btn btn-info btn-sm btn-show m-1" data-data="' . $data->id . '"><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('leasing-application-credit_evaluation-update')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal"';
                            $buttons .= 'class="btn btn-warning btn-sm btn-edit m-1" data-data="' . $data->id . '"><i class="ri ri-edit-2-fill"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('leasings::CreditEvaluation.index');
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
    public function store(LeasingCreditEvaluationRequest $request)
    {
        //dd($request->all());

        //dd($request->all());

        DB::beginTransaction();
        try {
            $customer = Customer::where('code', $request->customer_code)->first();
            $facility = LeasingLoanCode::where('facility_code', $request->facility_code)->first();
            $input = $request->all();

            $input['customer_id'] = $customer->id;
            $input['facility_code_id'] = $facility->id;
            //dd($input);
            $creditEvaluation = LeasingCreditEvaluation::create($input);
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
                            $otherIncome = $this->commonCreate($request->all(), LeasingCustomerOtherIncome::class);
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
                        $monthly_commitment = $request->monthly_commitment;
                        foreach ($other_credit_card as $index => $value) {
                            $request->merge([
                                'evaluation_id' => $creditEvaluation->id,
                                'credit_limit' => $credit_limit[$index],
                                'bank_name' => $bank_name[$index],
                                'monthly_commitment' => $monthly_commitment[$index],
                                'created_by' => auth()->user()->id,
                            ]);
                            $creditCard = $this->commonCreate($request->all(), LeasingCustomerCreditCardDetail::class);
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
                            $existing_loans = $this->commonCreate($request->all(), LeasingCustomerLoanDetail::class);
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
                            $otherExpenses = $this->commonCreate($request->all(), LeasingCustomerOtherExpense::class);
                        }
                    }
                }
                DB::commit();
                return response()->json(['message' => 'Credit Evaluation Created Successfully',
                    'next' => true,
                    'next_path' => route('leasing.leasing_guarantor_details.index'),
                    'next_process_name' => 'Guarantor Details',
                    'next_param_name' => 'facility_code',
                    'next_param_value' => $facility->facility_code ?? '',
                    'status' => true], 200);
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
            $data = LeasingCreditEvaluation::with(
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

            $data = LeasingCreditEvaluation::with(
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
    public function update(LeasingCreditEvaluationRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $input['updated_by'] = auth()->user()->id;

            $creditEvaluation = LeasingCreditEvaluation::find($id);
            $creditEvaluation->update($input);
            $creditEvaluation->other_incomes()->delete();
            $creditEvaluation->credit_cards()->delete();
            $creditEvaluation->loan_details()->delete();
            $creditEvaluation->other_expenses()->delete();
            if ($creditEvaluation) {
                if (!empty($input['other_income_amount'])) {
                    $other_income_filtered = array_filter($input['other_income_amount'], function ($value) {
                        return $value !== null;
                    });


                    $other_income_description = $request->other_income_description ?? [];
                    $other_income_amount = $request->other_income_amount ?? [];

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
                            $otherIncome = $this->commonCreate($request->all(), LeasingCustomerOtherIncome::class);
                        }
                    }
                }
//                if (!empty($input['credit_limit'])) {
//                    $other_credit_card = array_filter($input['credit_limit'], function ($value) {
//                        return $value !== null;
//                    });
//                    if (!empty($other_credit_card)) {
//                        $credit_limit = $request->credit_limit;
//                        $bank_name = $request->bank_name;
//                        $monthly_commitment = $request->monthly_comitment;
//                        foreach ($other_credit_card as $index => $value) {
//                            $request->merge([
//                                'evaluation_id' => $creditEvaluation->id,
//                                'credit_limit' => $credit_limit[$index],
//                                'bank_name' => $bank_name[$index],
//                                'monthly_commitment' => $monthly_commitment[$index],
//                                'created_by' => auth()->user()->id,
//                            ]);
//                            $creditCard = $this->commonCreate($request->all(), LeasingCustomerOtherIncome::class);
//                        }
//                    }
//                }
                if (!empty($input['company'])) {
                    $existing_loan = array_filter($input['company'], function ($value) {
                        return $value !== null;
                    });

                    $company = $request->company ?? [];
                    $loan_amount = $request->loan_amount ?? [];
                    $installment = $request->installment ?? [];

                    if (!empty($existing_loan)) {
                        $company = $request->company;
                        $loan_amount = $request->loan_amount;
                        $installment = $request->installment;
                        foreach ($existing_loan as $index => $value) {
                            $request->merge([
                                'evaluation_id' => $creditEvaluation->id,
                                'company' => $company[$index],
                                'amount' => $loan_amount[$index],
                                'installment' => $installment[$index],
                                'created_by' => auth()->user()->id,]);
                            $existing_loans = $this->commonCreate($request->all(), LeasingCustomerLoanDetail::class);
                        }
                    }
                }
                if (!empty($input['other_ex_reason'])) {
                    $otherExpenses = array_filter($input['other_ex_reason'], function ($value) {
                        return $value !== null;
                    });

                    $other_ex_reason = $request->other_ex_reason ?? [];
                    $other_ex_amount = $request->other_ex_amount ?? [];

                    if (!empty($otherExpenses)) {
                        $other_ex_reason = $request->other_ex_reason;
                        $other_ex_amount = $request->other_ex_amount;
                        foreach ($otherExpenses as $index => $value) {
                            $request->merge([
                                'evaluation_id' => $creditEvaluation->id,
                                'description' => $other_ex_reason[$index],
                                'expenses' => $other_ex_amount[$index],
                                'created_by' => auth()->user()->id,]);
                            $otherExpenses = $this->commonCreate($request->all(), LeasingCustomerOtherExpense::class);
                        }
                    }
                }
                if (!empty($input['bank_name'])) {
                    $banks = array_filter($input['bank_name'], function ($value) {
                        return $value !== null;
                    });

                    $bank = $request->bank_name ?? [];
                    $credit_limit = $request->credit_limit ?? [];
                    $monthly_commitment = $request->monthly_commitment ?? [];

                    if (!empty($banks)) {
                        $bank = $request->bank_name;
                        $credit_limit = $request->credit_limit;
                        $monthly_commitment = $request->monthly_commitment;
                        foreach ($banks as $index => $value) {
                            $request->merge([
                                'evaluation_id' => $creditEvaluation->id,
                                'bank_name' => $bank[$index],
                                'credit_limit' => $credit_limit[$index],
                                'monthly_commitment' => $monthly_commitment[$index],
                                'created_by' => auth()->user()->id,]);
                            $banks = $this->commonCreate($request->all(), LeasingCustomerCreditCardDetail::class);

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
            //return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
            return response()->json([
                'message' => $th->getMessage(),
                'file' => $th->getFile(),
                'line' => $th->getLine(),
                'status' => false
            ], 500);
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
            $validator = Validator::make($request->all(), [
                'code' => [new ValidCustomerCode],
            ]);
            if ($validator->fails()) {
                return response()->json(['message' => $validator->errors()->all()], 500); // Validation failed
            }
            $facilityCodes = LeasingFamilyDetail::with('customer')
                ->whereHas('customer', function ($query) use ($request) {
                    $query->where('code', $request->code);
                })
                ->where('status', 'active')
                ->with('facility')
                ->get()
                ->value('facility.facility_code');
            if (empty($facilityCodes)) {
                return response()->json(['message' => ' Enter family details first'], 500);
            }
            $is_facility = $this->check_customer_family_details($facilityCodes);
            $leasing_facility_code = LeasingLoanCode::where('facility_code', $facilityCodes)->first();
            $exist_credit_evaluation = LeasingCreditEvaluation::where('facility_code_id', $leasing_facility_code->id)->first();
            if ($exist_credit_evaluation) {
                return response()->json(['message' => 'Customer already has a credit evaluation..' . '(' . $facilityCodes . ')', 'status' => $is_facility], 500);
            }
            if ($is_facility) {
                $facility_code = LeasingFacilityDetail::where('facility_code', $facilityCodes)
                    ->whereNotIn('facility_status', ['settled', 'write-off'])
                    ->pluck('facility_code')
                    ->first();
                return response()->json(['message' => 'Customer already has an active Facility loan..' . '(' . $facility_code . ')', 'status' => $is_facility], 500);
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
            $is_facility = LeasingFacilityDetail::where('facility_code', $facility_code)
                ->whereNotIn('facility_status', ['settled', 'write-off'])
                ->exists();
            return $is_facility;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
