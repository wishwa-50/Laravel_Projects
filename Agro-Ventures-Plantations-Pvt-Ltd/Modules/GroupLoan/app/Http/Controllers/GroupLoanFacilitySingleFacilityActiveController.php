<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Admin\app\Models\CashRegister;
use Modules\Admin\app\Models\FacilityCashOut;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\GroupLoan\app\Http\Requests\GroupLoanFacilitySingleFacilityActiveRequest;
use Modules\GroupLoan\app\Models\GroupLoanDataSheet;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanFacilityHasActivation;
use Modules\GroupLoan\app\Models\GroupLoanFacilitySingleFacilityActive;

class GroupLoanFacilitySingleFacilityActiveController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('grouploan::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grouploan::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupLoanFacilitySingleFacilityActiveRequest $request)
    {
        try {
            $facility = GroupLoanFacilityDetail::where('id', $request->facility_id)->first();
            if ($request->payment_type == 'cash') {
                if ($request->cash_in_hand < $facility->facility_amount) {
                    return response()->json(['message' => 'Cash in hand is less than facility amount. Please top up cashier or select another cashier.', 'status' => false], 500);
                }
            }
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            DB::beginTransaction();
            $due_date = '';
            $maturity_date = '';
            $center_day = $facility->center->center_day;
            // Determine the period increment
            if ($facility->repayment_type == "weekly") {
                $next_due_date = Carbon::now()->next($center_day)->addWeek();
                $due_date = $next_due_date->toDateString();
                $maturity_date = $next_due_date->copy()->addWeeks($facility->period)->toDateString();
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
                $twoWeeksLater = Carbon::now()->addWeeks(2);
                $due_date = $twoWeeksLater->next($center_day)->toDateString();
                $maturity_date = Carbon::now()->addWeeks(2 * $facility->period)->toDateString();
            }
            $facility->update([
                'facility_status' => 'activated',
                'maturity_date' => $maturity_date,
                'due_date' => $due_date,
                'grunting_date' => now(),
                'updated_by' => auth()->user()->id,
            ]);

            $approval = new GroupLoanFacilityHasActivation();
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
                    'module' => 'Micro',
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

            $model = 'Modules\GroupLoan\app\Models\GroupLoanProductGlMapping';
            $description = 'Loan Activation ' . $facility->facility_code;
            $category = 'MSA';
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
            //data sheet update
            GroupLoanDataSheet::where('facility_id', $facility->id)
                ->update(['is_activated' => 'activated']);
            $singleFacilityActive = GroupLoanFacilitySingleFacilityActive::create($request->all());
            if ($facility && $singleFacilityActive) {
                DB::commit();
                return response()->json(['message' => 'Loan Activated', 'status' => true], 200);
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('grouploan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('grouploan::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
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
