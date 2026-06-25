<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\CashRegister;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Pawning\app\Http\Requests\StorePaymentRequest;
use Modules\Pawning\app\Models\PawningLoan;
use Modules\Pawning\app\Models\PawningLoanTransaction;
use Modules\Pawning\app\Models\PawningPayment;
use Modules\Pawning\app\Models\Product;
use Modules\Pawning\app\Traits\CalculatesDueInstallment;
use Modules\Pawning\app\Traits\LoanCalculation;
use Yajra\DataTables\DataTables;

class LoanPaymentController extends Controller
{
    use LoanCalculation , CalculatesDueInstallment;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) {
         try {
            if ($request->ajax()) {
                $query = PawningLoanTransaction::with('loan', 'loan.customer', 'payment')
                    ->whereIn('transaction_type', ['MI'])
                    ->where('transaction_status', 1)
                    ->latest('id');
                if (auth()->user()->getRoleNames()[0] != 'Super Admin') {
                    $query->whereHas('loan', function ($query) {
                        $query->where('branch_id', auth()->user()->branch_id);
                    });
                }
                $query->when($request->filled('loan_code'), function ($query) use ($request) {
                    $query->whereHas('loan', fn($query) => $query->where('code', $request->loan_code));
                })
                    ->when($request->filled('cus_code'), function ($query) use ($request) {
                        $query->whereHas('loan.customer', fn($query) => $query->where('code', $request->cus_code));
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('loan.customer', fn($query) => $query->where('nic', $request->nic));
                    })
                    ->when($request->filled('date_from'), function ($query) use ($request) {
                        $query->whereBetween('created_date', [
                            $request->date_from . ' 00:00:00', // Start of the day
                            $request->date_to . ' 23:59:59' // End of today
                        ]);
                    });

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function ($query) {
                        static $id  = 1;
                        return $id++;
                    })
                    ->make(true);
            }
             return view('pawning::payment.index');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pawning::payment.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePaymentRequest $request)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
             $cash_register = CashRegister::where('status', '1')
                ->where('user_id', auth()->user()->id)
                ->latest('id')
                ->first();
            if ($input['payment_amount'] >= ($input['interestBalance'] + $input['odAmount'] + $input['other_charge'] + $input['latter_charge'])) {
                $input['transaction_amount'] = 1;
                $input['payment_status'] = 1;
                $input['created_date'] = now();
                $input['created_user_id'] = auth()->user()->id;
                $input['cash_register_id'] = $cash_register->id;
                $input['receipt_no'] = $this->getReceiptNumber();
                $payment = PawningPayment::create($input);
                if ($payment) {
                    $paidAmount = $request->payment_amount;
                    $paid_interest = 0;
                    $paid_odAmount = 0;
                    $paid_latter_charge = 0;
                    $paid_other_charge = 0;
                    $remaining_amount = 0;
                    $paid_capital = 0;
                    $early_settlement_fee = 0;
                    $paid_capitalBalance = 0;
                    // Check if payment amount is less than other charge
                    if ($paidAmount < $input['other_charge']) {
                        $paid_other_charge = $paidAmount;
                        $remaining_amount = 0;
                    } else {
                        $paid_other_charge = $input['other_charge'];
                        $remaining_amount = $paidAmount - $input['other_charge'];
                    }
                    // Check if there is remaining amount after paying other charge
                    if ($remaining_amount > 0) {
                        // Check if remaining amount is less than or equal to latter charge
                        if ($remaining_amount <= $input['latter_charge']) {
                            $paid_latter_charge = $remaining_amount;
                            $remaining_amount = 0;
                        } else {
                            $paid_latter_charge = $input['latter_charge'];
                            $remaining_amount -= $input['latter_charge'];
                        }
                        // Check if there is still remaining amount after paying latter charge
                        if ($remaining_amount > 0) {
                            // Check if remaining amount is less than or equal to interest amount
                            if ($remaining_amount <= $input['interestAmount']) {
                                $paid_interest = $remaining_amount;
                                $remaining_amount = 0;
                            } else {
                                $paid_interest = $input['interestAmount'];
                                $remaining_amount -= $input['interestAmount'];
                            }
                        }
                        if ($remaining_amount > 0) {
                            if ($remaining_amount <= $input['odAmount']) {
                                $paid_odAmount = $remaining_amount;
                                $remaining_amount = 0;
                            } else {
                                $paid_odAmount = $input['odAmount'];
                                $remaining_amount -= $input['odAmount'];
                            }
                        }
                        if ($remaining_amount > 0) {
                            if ($remaining_amount <= $input['capitalBalance']) {
                                $paid_capitalBalance = $remaining_amount;
                                $remaining_amount = 0;
                            } else {
                                $paid_capitalBalance = $input['capitalBalance'];
                                $remaining_amount -= $input['capitalBalance'];
                            }
                        }
                    }
                    // dd( $paid_capitalBalance);
                    // Assign remaining amount to paid_odAmount
                    $formatted_value = sprintf("%.2f", floor($remaining_amount * 100) / 100);
                    $early_settlement_fee=0;
                    $remaining_value=0;
                    if($formatted_value > 0){
                        $early_settlement_fee_=$request->earlySetFee;
                        if($formatted_value > $early_settlement_fee_){
                            $early_settlement_fee=$request->earlySetFee;
                            $remaining_value=$formatted_value-$early_settlement_fee;
                        }else{
                            $early_settlement_fee = $formatted_value;
                        }
                    }
                    $input['transaction_amount'] = $paidAmount;
                    $input['capital_amount'] = $paid_capitalBalance;
                    $input['interest_amount'] = $paid_interest;
                    $input['od_amount'] = $paid_odAmount;
                    $input['receipt_no'] = $payment->id;
                    $input['latter_charge'] = $paid_latter_charge;
                    $input['other_charge'] = $paid_other_charge;
                    $input['transaction_type'] = 'MI';
                    $input['transaction_status'] = 1;
                    $input['early_settlement_fee'] = $early_settlement_fee;
                    $total_paid=$paid_capitalBalance+$paid_interest+$paid_odAmount+$paid_latter_charge+$paid_other_charge+$early_settlement_fee;
                    if($total_paid < $paidAmount){
                        $input['over_payments'] = $paidAmount-$total_paid;
                    }

                    $paymentTransaction = PawningLoanTransaction::create($input);
                    $loan_transaction = PawningLoanTransaction::find($paymentTransaction->id);
                    if ($loan_transaction->capital_amount > 0 && $loan_transaction->interest_amount > 0) {
                        $loan_transaction->receipt_status = "Interest & Capital PP";
                    } elseif ($loan_transaction->capital_amount > 0 && $loan_transaction->interest_amount == 0) {
                        $loan_transaction->receipt_status = "Capital PP";
                    } elseif ($loan_transaction->interest_amount > 0 && $loan_transaction->capital_amount == 0) {
                        $loan_transaction->receipt_status = "Renew";
                    } elseif ($loan_transaction->od_amount > 0 && $loan_transaction->interest_amount > 0) {
                        $loan_transaction->receipt_status = "Renew";
                    } elseif (($request->interestAmount + $request->odAmount) == $request->payment_amount) {
                        $loan_transaction->receipt_status = "Renew";
                    }
                    $loan_transaction->update();
                    if ($paymentTransaction) {
                        $currentDateTime = now();

                        if ($paidAmount == $request->currentAmount) {
                            $loan = PawningLoan::find($request->loan_id);
                            $loan->capital_balance_amount = $loan->capital_balance_amount - $paid_capitalBalance;
                            if ($request->currentAmount == $request->payment_amount) {
                                $loan->loan_status = 4;
                                $loan->settled_date = $currentDateTime = now();
                                $loan_transaction = PawningLoanTransaction::find($paymentTransaction->id);
                                $loan_transaction->receipt_status = "Redeem";
                                $loan_transaction->update();
                            }
                            $loan->save();
                        }
                        $loan = PawningLoan::find($request->loan_id);
                        if($loan->day_count_early > $loan->product->rates[0]->days_to){
                            $loan->loan_renewal_date = $currentDateTime->format('Y-m-d');//
                        }
                        $loan->current_loan_amount = $request->currentAmount - $request->payment_amount;
                        $loan->update();
                        if ($loan->current_loan_amount <= 0) {
                            $loan->loan_status = 4;
                            $loan->update();
                            $loan->settled_date = $currentDateTime = now();
                            $loan_transaction = PawningLoanTransaction::find($paymentTransaction->id);
                            $loan_transaction->receipt_status = "Redeem";
                            $loan_transaction->update();
                        }
                        $balance=$loan->agreed_amount-$loan->total_capital_amount;
                        if($balance<0){
                            $balance=0;
                        }
                        $loan = PawningLoan::find($request->loan_id);
                        $loan->capital_balance_amount =$balance;
                        $loan->over_payments= $remaining_value;
                        if($loan->loan_status !=4){
                            $loan->maturity_date = now()->addMonths( $loan->period_value);
                        }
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
                return response()->json(['message' => 'Payment amount can not be less than the sum of OD amount and interest amount!!! Please use Renewal.', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollback();
            dd($th);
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

    public function get_payment_details(Request $request)
    {
        try {
            if ($request->code) {
                $loan_dtl = PawningLoan::with('customer', 'type', 'product.periods', 'product.early_settlements', 'period')
                    ->whereIn('loan_status', [1, 3])
                    ->when($request->code, function ($query) use ($request) {
                        return $query->where('code', $request->code);
                    })->first();
                if ($loan_dtl) {
                    $loan_dtl = $loan_dtl ? $loan_dtl : null;
                    $early_settlement_fee = $this->setEarlySettlementFee($loan_dtl) ?? null;
                    $interest_amount = $this->InterestAmount($loan_dtl) ?? null;
                    $over_due_amount = $this->over_due_amount($loan_dtl);
                    $current_amount = $this->current_amount($loan_dtl->loan_amount, $early_settlement_fee, $interest_amount, $loan_dtl->id) + ($over_due_amount);
                    $pawningCharges = $this->pawning_loan_charges($loan_dtl->id);
                    $due_installment = $this->calculateDueInstallment($loan_dtl->cash_issue_date, $loan_dtl->maturity_date, $loan_dtl->period,$loan_dtl);
                    return response()->json(
                        [
                            'loan_dtl' => $loan_dtl,
                            'early_settlement_fee' => $early_settlement_fee,
                            'interest_amount' => $interest_amount,
                            'current_amount' => $current_amount + $pawningCharges['total_charges'],
                            'over_due_amount' => $over_due_amount,
                            'pawningCharges' => $pawningCharges,
                            'due_installment' => $due_installment,
                        ]
                    );
                } else {
                    return response()->json(['message' => "Loan code not found....", 'status' => false], 500);
                }
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    function getReceiptNumber()
    {
        $data = PawningPayment::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 6, '0', STR_PAD_LEFT);
            $receiptNumber = 'RAT/' . $newId;
        } else {
            $receiptNumber = 'RAT/000001';
        }
        return  $receiptNumber;
    }
}
