<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\MainProducts;
use Modules\GroupLoan\app\Models\GroupLoanProduct;
use Modules\GroupLoan\app\Models\GroupLoanProductHasPeriod;
use Modules\GroupLoan\app\Traits\GroupLoanLoanInstallmentSchedule;
use Modules\Leasings\app\Traits\LeasingAmortisationTrait;

class LoanTrialCalculationController extends Controller
{
    use GroupLoanLoanInstallmentSchedule,LeasingAmortisationTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mainProduct=MainProducts::whereNotIn('id',[1,2,3,5])->get();
        $products=GroupLoanProduct::where('status','active')->get();
        return view('admin::Trial_calculation.index',compact('mainProduct','products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('admin::edit');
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

    public function loan_installment_schedule(Request $request)
    {
        try {
            $data = $this->group_loan_installment_schedule($request->repayment_type, $request->product_period, $request->facility_amount, $request->interest_rate);
            return response()->json(['data' => $data]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function leasing_installment(Request $request)
    {
        try {
            $data = $this->installment($request->facility_amount, $request->interest_rate, $request->product_period, $request->down_payment);
            return response()->json(['data' => $data]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_product_details(Request $request){
        try {
           return GroupLoanProduct::with('periods.period_data')->find($request->product_id);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function get_product_period_details(Request $request){
        try {
             return GroupLoanProductHasPeriod::with('period_data')->where('product_id',$request->product_id)->where('period_id',$request->period_id)->first();
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

}
