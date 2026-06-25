<?php

namespace Modules\BusinessLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\CashRegister;
use Modules\Admin\app\Models\FacilityCashOut;
use Modules\BusinessLoan\app\Http\Requests\BusinessLoanSingleFacilityActiveRequest;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityHasActivation;
use Modules\BusinessLoan\app\Models\BusinessLoanSingleFacilityActive;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;

class BusinessLoanSingleFacilityActiveController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('businessloan::index');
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
    public function store(BusinessLoanSingleFacilityActiveRequest $request)
    {
        try {
            $facility = BusinessLoanFacilityDetails::where('id', $request->facility_id)->first();
            if ($request->payment_type == 'cash') {
                if ($request->cash_in_hand < $facility->facility_amount) {
                    return response()->json(['message' => 'Cash in hand is less than facility amount. Please top up cashier or select another cashier.', 'status' => false], 500);
                }
            }
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            DB::beginTransaction();
            $due_date = '';
            $maturity_date = '';
            if ($facility->repayment_type == "weekly") {
                $oneWeekLater = Carbon::now()->addWeek();
                $due_date = $oneWeekLater->toDateString();
                $maturity = Carbon::now()->addWeeks($facility->period);
                $maturity_date = $maturity->toDateString();
            } elseif ($facility->repayment_type == "monthly") {
                $oneMonthLater = Carbon::now()->addMonth();
                $due_date = $oneMonthLater->toDateString();
                $maturity = Carbon::now()->addMonths($facility->period);
                $maturity_date = $maturity->toDateString();
            } elseif ($facility->repayment_type == "daily") {
                $oneDayLater = Carbon::now()->addDay();
                $due_date = $oneDayLater->toDateString();
                $maturity = Carbon::now()->addDays($facility->period);
                $maturity_date = $maturity->toDateString();
            } elseif ($facility->repayment_type == "by_weekly") {
                $oneWeekLater = Carbon::now()->addWeeks(2);
                $due_date = $oneWeekLater->toDateString();
                $maturity = Carbon::now()->addWeeks(2 * $facility->period);
                $maturity_date = $maturity->toDateString();
            }
            $facility->update([
                'facility_status' => 'activated',
                'maturity_date' => $maturity_date,
                'due_date' => $due_date,
                'grunting_date' => now(),
                'updated_by' => auth()->user()->id,
            ]);


            $approval = new BusinessLoanFacilityHasActivation();
            $approval->facility_id = $facility->id;
            $approval->approved_user_id = auth()->user()->id;
            $approval->ip = $request->getClientIp();
            $approval->date_time = Carbon::now();
            $approval->status = 'activated';
            $approval->save();

            /* ** gl transaction ** */
            $debit_entry = 'Loan Stock (Curr Asset)';
            $credit_entry = null;
            $payment_type = $request->payment_type;
            $cr_gl_id = null;
            if ($payment_type == 'cash') {
                //faclity transaction
                $cash_register = CashRegister::where('user_id', $request->user_id)->where('status', '1')->latest('id')->first();
                FacilityCashOut::create([
                    'cash_register_id' =>  $cash_register->id,
                    'cashier_id' => $cash_register->cashier_id,
                    'module' => 'Business Loan',
                    'facility_id' => $facility->id,
                    'amount' => $facility->facility_amount,
                    'date' => now(),
                    'created_by' => Auth::user()->id,
                    'description' => 'Loan Cash Out ' . $facility->facility_code,
                ]);

                // $credit_entry = 'Installment Payment to Cashier (Curr Asset)';
                $cr_gl_id = $cash_register->cashier->gl_id;
            } elseif ($payment_type == 'banked') {
                $cr_gl_id = BankAccount::findOrFail($request->detail_id)->gl_id;
            } elseif ($payment_type == 'fund_transfer') {
                $cr_gl_id = BankAccount::findOrFail($request->detail_id)->gl_id;
            }

            $model = 'Modules\BusinessLoan\app\Models\BusinessLoanProductGlMapping';
            $description = 'Loan Activation ' . $facility->facility_code;
            $category = 'BSA';
            $amount = $facility->facility_amount;
            $ref_no = $ref_no ?? 0;
            $dr_branch = $facility->customer->branch_id;
            $cr_branch = Auth::user()->branch_id;
            $cheque_no = '';
            $date = $facility->grunting_date;
            $created_by = $facility->updated_by;

            $gl_transaction = $this->loanGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, null, $cr_gl_id);

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

            /* Inter Bank Transaction */
            $from_branch = $facility->customer->branch_id;
            $to_branch = Auth::user()->branch_id;
            $description = $description . ' (IBT)';
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'CR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, $category . 'IT', $amount, 1);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }
            /* ********************** */
            $request->merge([
                'active_by' => auth()->user()->id,
                'ref_no' => $ref_no,
            ]);
            $singleFacilityActive = BusinessLoanSingleFacilityActive::create($request->all());
            DB::commit();
            if ($facility && $singleFacilityActive) {
                return response()->json(['message' => 'Loan Activated', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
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
        return view('businessloan::show');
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
}
