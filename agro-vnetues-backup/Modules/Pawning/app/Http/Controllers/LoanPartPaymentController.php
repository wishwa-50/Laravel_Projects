<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Pawning\app\Http\Requests\StorePaymentRequest;
use Modules\Pawning\app\Models\PawningLoan;
use Modules\Pawning\app\Models\PawningLoanTransaction;
use Modules\Pawning\app\Models\PawningPayment;

class LoanPartPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pawning::payment.part_payment_create');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pawning::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePaymentRequest $request)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            if ($input['payment_amount'] <= ($input['interestBalance'] + $input['odAmount'])) {
                $input['transaction_amount'] = 1;
                $input['payment_status'] = 1;
                $input['created_date'] = now();
                $input['created_user_id'] = auth()->user()->id;
                $payment =PawningPayment::create($input);
                if ($payment) {
                    $paidAmount = $request->payment_amount;
                    $paid_interest = 0;
                    $paid_capital = 0;
                    $paid_odAmount = 0;
                    $early_settlement_fee = 0;
                    if($input['payment_amount'] == $input['interestBalance']){
                        $paid_interest=$input['payment_amount'];
                    }elseif($input['payment_amount'] > $input['interestBalance']){
                        $paid_interest=$input['interestBalance'];
                        $reamining= $input['payment_amount']-$paid_interest;
                        $paid_odAmount= $reamining;
                    }else{
                        $paid_interest=$input['payment_amount'];
                    }
                    $input['transaction_amount'] = $paidAmount;
                    $input['interest_amount'] = $paid_interest;
                    $input['od_amount'] = $paid_odAmount;
                    $input['receipt_no'] = $payment->id;
                    $input['transaction_type'] = 'PP';
                    $input['transaction_status'] = 1;
                    $input['early_settlement_fee'] =$early_settlement_fee;

                    $paymentTransaction = PawningLoanTransaction::create($input);
                    $loan_transaction=PawningLoanTransaction::find($paymentTransaction->id);
                    if($loan_transaction->capital_amount>0){
                        $loan_transaction->receipt_status="Enhancement";
                    }elseif($loan_transaction->interest_amount>0){
                        $loan_transaction->receipt_status="Renew";
                    }
                    elseif($loan_transaction->od_amount>0 && $loan_transaction->interest_amount>0){
                        $loan_transaction->receipt_status="Renew";
                    }
                    elseif(($request->interestAmount+$request->odAmount)==$request->payment_amount){
                        $loan_transaction->receipt_status="Renew";
                    }
                    $loan_transaction->update();
                    if ($paymentTransaction) {
                        $currentDateTime = now();
                        if ($paid_capital > 0) {
                            $loan = PawningLoan::find($request->loan_id);
                            $loan->capital_balance_amount = $loan->capital_balance_amount - $paid_capital;
                            $loan->current_loan_amount=$request->currentAmount;
                            $loan->loan_renewal_date=$currentDateTime->format('Y-m-d');
                            $loan->save();
                        }
                        $loan = PawningLoan::find($request->loan_id);
                        $loan->current_loan_amount=$request->currentAmount-$request->payment_amount;
                        $loan->update();
                        DB::commit();
                        return response()->json(['message' => 'Success!! Receipt No : ' . $payment->id, 'status' => true], 200);
                    } else {
                        DB::rollback();
                        return response()->json(['message' => 'Server error', 'status' => false], 500);
                    }
                }
            } else {
                DB::rollback();
                return response()->json(['message' => 'Payment amount can not be grater than sum of OD amount and interest amount!!!. Please use payment.', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('pawning::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('pawning::edit');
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
