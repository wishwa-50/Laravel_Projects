<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\CashRegister;
use Modules\Pawning\app\Http\Requests\StorePaymentRequest;
use Modules\Pawning\app\Models\PawningLoan;
use Modules\Pawning\app\Models\PawningLoanTransaction;
use Modules\Pawning\app\Models\PawningPayment;
use Yajra\DataTables\DataTables;

class LoanPartPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = PawningLoanTransaction::with('loan', 'loan.customer', 'payment')
                    ->whereIn('transaction_type', ['PP'])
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
            return view('pawning::payment.part_payment_create');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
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
           $cash_register = CashRegister::where('status', '1')
                ->where('user_id', auth()->user()->id)
                ->latest('id')
                ->first();
            if ($input['payment_amount'] <= ($input['currentAmountRenewal'])) {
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
                    }
                    // Assign remaining amount to paid_odAmount
                    $paid_odAmount = $remaining_amount;
                    // Creating payment transaction
                    $input['transaction_amount'] = $paidAmount;
                    $input['interest_amount'] = $paid_interest;
                    $input['od_amount'] = $paid_odAmount;
                    $input['receipt_no'] = $payment->id;
                    $input['latter_charge'] = $paid_latter_charge;
                    $input['other_charge'] = $paid_other_charge;
                    $input['transaction_type'] = 'PP';
                    $input['transaction_status'] = 1;

                    $paymentTransaction = PawningLoanTransaction::create($input);
                    $loan_transaction = PawningLoanTransaction::find($paymentTransaction->id);
                    if ($request->currentAmountRenewal == $request->payment_amount) {
                        $loan_transaction->receipt_status = "Renew";
                    } else {
                        $loan_transaction->receipt_status = "Interest & other";
                    }
                    $loan_transaction->update();

                    if ($paymentTransaction) {
                        $currentDateTime = now();
                        $loan = PawningLoan::find($request->loan_id);
                        $loan->current_loan_amount = $request->currentAmount;
                        if ($loan_transaction->transaction_amount == $request->currentAmountRenewal) {
                            if ($loan->day_count_early > $loan->product->rates[0]->days_to) {
                                $loan->loan_renewal_date = $currentDateTime->format('Y-m-d');
                            }
                        } else {
                            $loan_transaction->remaining_intrest = $request->interestAmount - $loan_transaction->interest_amount;
                            $loan_transaction->remaining_od = $request->odAmount - $loan_transaction->od_amount;
                            $loan_transaction->update();
                        }
                        if ($loan_transaction->receipt_status == "Renew") {
                            $loan->maturity_date = now()->addMonths($loan->period_value);
                        }
                        $loan->save();
                        $balance = $loan->agreed_amount - $loan->total_capital_amount;
                        if ($balance < 0) {
                            $balance = 0;
                        }
                        $loan = PawningLoan::find($request->loan_id);
                        $loan->current_loan_amount = $request->currentAmount - $request->payment_amount;
                        $loan->capital_balance_amount = $balance;
                        $loan->update();
                        DB::commit();
                        return response()->json(['message' => 'Success!! Receipt No : ' . $payment->id, 'status' => true], 200);
                    } else {
                        DB::rollback();
                        return response()->json(['message' => 'Server error', 'status' => false], 500);
                    }
                }
            } else {
                return response()->json(['message' => 'Payment amount can not be grater than sum of OD amount,interest and charges amount!!!. Please use Payment.', 'status' => false], 500);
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
