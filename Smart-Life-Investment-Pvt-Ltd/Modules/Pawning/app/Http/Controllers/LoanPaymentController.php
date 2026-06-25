<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Pawning\app\Http\Requests\StorePaymentRequest;
use Modules\Pawning\app\Models\PawningLoan;
use Modules\Pawning\app\Models\PawningLoanTransaction;
use Modules\Pawning\app\Models\PawningPayment;
use Modules\Pawning\app\Models\Product;
use Modules\Pawning\app\Traits\LoanCalculation;

class LoanPaymentController extends Controller
{
    use LoanCalculation;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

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
            if ($input['payment_amount'] >= ($input['interestBalance'] + $input['odAmount'] + $input['other_charge'] + $input['latter_charge'])) {
                $input['transaction_amount'] = 1;
                $input['payment_status'] = 1;
                $input['created_date'] = now();
                $input['created_user_id'] = auth()->user()->id;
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
                                $$paid_odAmount = $remaining_amount;
                                $remaining_amount = 0;
                            } else {
                                $$paid_odAmount = $input['odAmount'];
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
                    // Assign remaining amount to paid_odAmount
                    $formatted_value = sprintf("%.2f", floor($remaining_amount * 100) / 100);
                    $early_settlement_fee = $formatted_value;
                    $input['transaction_amount'] = $paidAmount;
                    $input['capital_amount'] = $paid_capitalBalance;
                    $input['interest_amount'] = $paid_interest;
                    $input['od_amount'] = $paid_odAmount;
                    $input['receipt_no'] = $payment->id;
                    // $input['latter_charge'] = $paid_latter_charge;
                    // $input['other_charge'] = $paid_other_charge;
                    $input['transaction_type'] = 'MI';
                    $input['transaction_status'] = 1;
                    $input['early_settlement_fee'] = $early_settlement_fee;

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
                    // *** update latest product version ***
                    if ($loan_transaction) {
                        $loan = PawningLoan::find($request->loan_id);
                        $product = Product::where('main_product_id', $loan->main_product_id)->where('is_latest', '1')->latest()->first();
                        if ($product) {
                            $loan->product_id = $product->id;
                            $loan->main_product_id = $product->main_product_id;
                            $loan->product_version = $product->version;
                            $loan->update();
                            // $this->convert_loan($loan);
                        }
                    }
                    // *** update latest product version ***
                    if ($paymentTransaction) {
                        $currentDateTime = now();
                        if ($paid_capitalBalance >= 0) {
                            $loan = PawningLoan::find($request->loan_id);
                            $loan->capital_balance_amount = $loan->capital_balance_amount - $paid_capitalBalance;
                            $loan->loan_renewal_date = $currentDateTime->format('Y-m-d');
                            $loan->maturity_date = now()->addMonths(LoanPeriods::find($loan->period)->month);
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
                        $loan->current_loan_amount = $request->currentAmount - $request->payment_amount;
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
                ->where('loan_status', 1)
                ->when($request->code, function ($query) use ($request) {
                    return $query->where('code', 'like', '%' . $request->code . '%');
                })->first();
                $loan_dtl = $loan_dtl ? $loan_dtl : null;
                $early_settlement_fee = $this->setEarlySettlementFee($loan_dtl) ?? null;

                $interest_amount = $this->InterestAmount($loan_dtl) ?? null;
                $over_due_amount = $this->over_due_amount($loan_dtl);
                $current_amount = $this->current_amount($loan_dtl->loan_amount, $early_settlement_fee, $interest_amount, $loan_dtl->id) + ($over_due_amount);
                $pawningCharges = $this->pawning_loan_charges($loan_dtl->id);
                return response()->json(
                    [
                        'loan_dtl' => $loan_dtl,
                        'early_settlement_fee' => $early_settlement_fee,
                        'interest_amount' => $interest_amount,
                        'current_amount' => $current_amount + $pawningCharges['total_charges'],
                        'over_due_amount' => $over_due_amount,
                        'pawningCharges' => $pawningCharges,
                    ]
                );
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
