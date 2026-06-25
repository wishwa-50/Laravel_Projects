<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\MicroLoanStatusChecker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\BusinessCategories;
use Modules\Admin\app\Models\Sector;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Http\Requests\GroupLoanCreditEvaluationRequest;
use Modules\GroupLoan\app\Models\GroupLoanCreditEvaluation;
use Modules\GroupLoan\app\Models\GroupLoanCustomerFamilyDetail;
use Modules\GroupLoan\app\Models\GroupLoanCustomerOtherIncome;
use Modules\GroupLoan\app\Models\GroupLoanCutomerCreditCardDetails;
use Modules\GroupLoan\app\Models\GroupLoanCutomerLoanDetails;
use Modules\GroupLoan\app\Models\GroupLoanCutomerOtherExpenses;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanLoanCode;
use Yajra\DataTables\DataTables;

class GroupLoanCreditEvaluationController extends Controller
{
    use MicroLoanStatusChecker;
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-application-credit_evaluation-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:micro_loan-application-credit_evaluation-view|micro_loan-application-credit_evaluation-update', ['only' => ['index', 'show']]);
        $this->middleware('permission:micro_loan-application-credit_evaluation-update', ['only' => ['edit', 'update']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                if(Auth::user()->hasRole('super_admin')) {
                    $data = GroupLoanCreditEvaluation::with('customer', 'facility');
                }else{
                    $branch_customer_ids = Customer::where('branch_id', \auth()->user()->branch_id)->pluck('id')->toArray();
                    $data = GroupLoanCreditEvaluation::with('customer', 'facility')->whereIn('customer_id',$branch_customer_ids);
                }
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('micro_loan-application-credit_evaluation-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if($this->isNotVerifiedFacility($data->facility->facility_code, $data->customer_id)) {
                            if (auth()->user()->can('micro_loan-application-credit_evaluation-update')) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data->id) . '\'><i class="ri ri-edit-fill"></i></button> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $business_category = Sector::all();
            return view('grouploan::CreditEvaluation.index', compact('business_category'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupLoanCreditEvaluationRequest $request)
    {
        DB::beginTransaction();
        try {
            $customer = Customer::where('code', $request->customer_code)->first();
            $facility = GroupLoanLoanCode::where('facility_code', $request->facility_code)->first();
            $input = $request->all();
            $input['customer_id'] = $customer->id;
            $input['facility_code_id'] = $facility->id;
            $creditEvaluation = GroupLoanCreditEvaluation::create($input);
            if ($creditEvaluation) {
                if (!empty($input['other_income_amount'])) {
                    $other_income_filtered = array_filter($input['other_income_amount'], function ($value) {
                        return $value !== null;
                    });
                    if (!empty($other_income_filtered)) {
                        $other_income_description = $request->other_income_description;
                        $other_income_amount = $request->other_income_amount;
                        foreach ($other_income_filtered as $index => $value) {
                            $otherIncome = GroupLoanCustomerOtherIncome::create([
                                'evaluation_id' => $creditEvaluation->id,
                                'description' => $other_income_description[$index],
                                'amount' => $other_income_amount[$index],
                                'created_by' => auth()->user()->id,
                            ]);
                        }
                    }
                }
                if (!empty($input['credit_limit'])) {
                    $other_credit_card = array_filter($input['credit_limit'], function ($value) {
                        return $value !== null;
                    });
                    if (!empty($other_credit_card)) {
                        $credit_limit = $request->credit_limit;
                        $bank_name = $request->bank_name;
                        $monthly_comitment = $request->monthly_comitment;
                        foreach ($other_credit_card as $index => $value) {
                            $creditCard = GroupLoanCutomerCreditCardDetails::create([
                                'evaluation_id' => $creditEvaluation->id,
                                'credit_limit' => $credit_limit[$index],
                                'bank_name' => $bank_name[$index],
                                'monthly_comitment' => $monthly_comitment[$index],
                                'created_by' => auth()->user()->id,
                            ]);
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
                            $existing_loans = GroupLoanCutomerLoanDetails::create([
                                'evaluation_id' => $creditEvaluation->id,
                                'company' => $company[$index],
                                'amount' => $loan_amount[$index],
                                'installment' => $installment[$index],
                                'created_by' => auth()->user()->id,
                            ]);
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
                            $otherexpenses = GroupLoanCutomerOtherExpenses::create([
                                'evaluation_id' => $creditEvaluation->id,
                                'description' => $other_ex_reason[$index],
                                'expenses' => $other_ex_amount[$index],
                                'created_by' => auth()->user()->id,
                            ]);
                        }
                    }
                }
                DB::commit();
                return response()->json(['message' => 'Credit Evaluation Created Successfully',
                    'next'=>true,
                    'next_path'=>route('group_loan.facility_details.index'),
                    'next_process_name'=>'Facility',
                    'next_param_name'=>'customer_code',
                    'next_param_value'=> $customer->code??'',
                    'status' => true], 200);
//                return response()->json(['message' => 'Credit Evaluation Created Successfully', 'status' => true], 200);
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
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grouploan::create');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        try {
            $data = GroupLoanCreditEvaluation::with(
                'customer',
                'facility',
                'other_incomes',
                'credit_cards',
                'laon_details',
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
            $data = GroupLoanCreditEvaluation::with(
                'customer',
                'facility',
                'other_incomes',
                'credit_cards',
                'laon_details',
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
    public function update(GroupLoanCreditEvaluationRequest $request, $id)
    {

        DB::beginTransaction();
        try {
            $input = $request->all();
            $input['updated_by'] = auth()->user()->id;
            $creditEvaluation = GroupLoanCreditEvaluation::find($id);
            $creditEvaluation->update($input);
            $creditEvaluation->other_incomes()->delete();
            $creditEvaluation->credit_cards()->delete();
            $creditEvaluation->laon_details()->delete();
            $creditEvaluation->other_expenses()->delete();
            if ($creditEvaluation) {
                if (!empty($input['other_income_amount'])) {
                    $other_income_filtered = array_filter($input['other_income_amount'], function ($value) {
                        return $value !== null;
                    });
                    if (!empty($other_income_filtered)) {
                        $other_income_description = $request->other_income_description;
                        $other_income_amount = $request->other_income_amount;
                        foreach ($other_income_filtered as $index => $value) {
                            $otherIncome = GroupLoanCustomerOtherIncome::create([
                                'evaluation_id' => $creditEvaluation->id,
                                'description' => $other_income_description[$index],
                                'amount' => $other_income_amount[$index],
                                'created_by' => auth()->user()->id,
                            ]);
                        }
                    }
                }
                if (!empty($input['credit_limit'])) {
                    $other_credit_card = array_filter($input['credit_limit'], function ($value) {
                        return $value !== null;
                    });
                    if (!empty($other_credit_card)) {
                        $credit_limit = $request->credit_limit;
                        $bank_name = $request->bank_name;
                        $monthly_comitment = $request->monthly_comitment;
                        foreach ($other_credit_card as $index => $value) {
                            $creditCard = GroupLoanCutomerCreditCardDetails::create([
                                'evaluation_id' => $creditEvaluation->id,
                                'credit_limit' => $credit_limit[$index],
                                'bank_name' => $bank_name[$index],
                                'monthly_comitment' => $monthly_comitment[$index],
                                'created_by' => auth()->user()->id,
                            ]);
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
                            $existing_loans = GroupLoanCutomerLoanDetails::create([
                                'evaluation_id' => $creditEvaluation->id,
                                'company' => $company[$index],
                                'amount' => $loan_amount[$index],
                                'installment' => $installment[$index],
                                'created_by' => auth()->user()->id,
                            ]);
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
                            $otherexpenses = GroupLoanCutomerOtherExpenses::create([
                                'evaluation_id' => $creditEvaluation->id,
                                'description' => $other_ex_reason[$index],
                                'expenses' => $other_ex_amount[$index],
                                'created_by' => auth()->user()->id,
                            ]);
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
            $customer = Customer::where('code', $request->code)->first();
            if ($customer == null){
                return response()->json(['message' => 'Can\'t Find Customer With This Code', 'status' => false], 500);
            }
            if(!Auth::user()->hasRole('super_admin')) {
                if(auth()->user()->branch_id != $customer->branch_id){
                    return response()->json(['message' => 'You can\'t Do Credit Evaluation For This Customer', 'status' => false], 500);
                }
            }
                $facilityCodes = GroupLoanCustomerFamilyDetail::whereHas('customer', function ($query) use ($request) {
                $query->where('code', $request->code);
            })
                ->where('status', 'active')
                ->with('facility')
                ->get()
                ->value('facility.facility_code');
            $is_facility = $this->check_customer_family_details($facilityCodes);
            if ($is_facility) {
                $facility_code = GroupLoanFacilityDetail::where('facility_code', $facilityCodes)
                    ->whereNotIn('facility_status', ['settled', 'write-off'])
                    ->pluck('facility_code')
                    ->first();
                return response()->json(['message' => 'This customer already has Credit Evaluation' . '<br/>(Facility Code: '.$facility_code.')', 'status' => $is_facility], 422);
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
            $is_facility = GroupLoanFacilityDetail::where('facility_code', $facility_code)->whereNotIn('facility_status', ['settled', 'write-off'])->exists();
            return $is_facility;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
