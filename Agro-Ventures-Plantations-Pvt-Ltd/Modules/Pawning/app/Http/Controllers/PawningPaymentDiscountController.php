<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Pawning\app\Http\Requests\PawningPaymentDiscountApproveRequest;
use Modules\Pawning\app\Http\Requests\PawningPaymentDiscountRequest;
use Modules\Pawning\app\Models\PawningLoan;
use Modules\Pawning\app\Models\PawningLoanTransaction;
use Modules\Pawning\app\Models\PawningPayment;
use Modules\Pawning\app\Models\PawningPaymentDiscount;
use Yajra\DataTables\DataTables;

class PawningPaymentDiscountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data =  PawningPaymentDiscount::with('loan', 'loan.customer')
                    ->where('discount_status', 0)->latest('id');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('loan_code', function ($row) {
                        return $row->loan->code ?? '';
                    })
                    ->addColumn('cus_code', function ($row) {
                        return $row->loan->customer->code ?? '';
                    })
                    ->addColumn('cus_name', function ($row) {
                        return $row->loan->customer->name_with_initial ?? '';
                    })
                    ->addColumn('cancel_reason', function ($row) {
                        return $row->payment->cancel_reason ?? '';
                    })
                    ->addColumn('transaction_type', function ($row) {
                        return 'Discount';
                    })
                    ->addColumn('created_at', function ($row) {
                        $carbonDateTime = Carbon::parse($row->created_at);
                        return $carbonDateTime->format('Y-d-d h:s');
                    })

                    ->addColumn('status', function ($row) {
                        if ($row->status == 'pending') {
                            return '<span class="badge bg-warning">Pending</span>';
                        } elseif ($row->status == 'approved') {
                            return '<span class="badge bg-success">Approved</span>';
                        } elseif ($row->status == 'rejected') {
                            return '<span class="badge bg-danger">Rejected</span>';
                        } else {
                            return '<span class="badge bg-secondary">Unknown</span>';
                        }
                    })
                    ->addColumn('request_user', function ($row) {
                        return $row->created_by ? $row->created_by->name : '';
                    })
                    ->addColumn('approved_user', function ($row) {
                        return $row->status == 'approved' && $row->approved_by ?
                            $row->approved_by->name : '';
                    })
                    ->addColumn('rejected_by', function ($row) {
                        return $row->status == 'approved' && $row->approved_by ?
                            $row->approved_by->name : '';
                    })

                    // ->addColumn('action', function ($row) {
                    //     $buttons = '';
                    //     if (auth()->user()->can('create-user')) {
                    //         $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanApproveModal" class="btn btn-success btn-sm btn-approve my-1" data-id=\'' . json_encode($row->id) . '\'>Approve</button> ';
                    //     }
                    //     return $buttons;
                    // })

                    ->rawColumns(['status'])
                    ->make(true);
            }
            return view('pawning::paymentdiscounts.index');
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
    public function store(PawningPaymentDiscountRequest $request)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $input['discount_amount']  = $input['interest_discount_amount'] + $input['od_discount_amount'];
            $input['created_user_id'] = auth()->user()->id;
            $input['discount_status'] = 0;
            $input['created_date'] = now();
            $input['interest_discount_amount'] = $input['interest_discount_amount'];
            $input['od_discount_amount'] = $input['od_discount_amount'];
            $payment = PawningPaymentDiscount::create($input);
            if ($payment) {
                DB::commit();
                return response()->json(['message' => 'Success!! Recept No : ' . $payment->id, 'status' => true], 200);
            } else {
                DB::rollBack();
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

    public function wave_off_approvel(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data =  PawningPaymentDiscount::with('loan', 'loan.customer')
                    ->where('status', 'pending');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('loan_code', function ($row) {
                        return $row->loan->code ?? '';
                    })
                    ->addColumn('cus_code', function ($row) {
                        return $row->loan->customer->code ?? '';
                    })
                    ->addColumn('cus_name', function ($row) {
                        return $row->loan->customer->name_with_initial ?? '';
                    })
                    ->addColumn('cancel_reason', function ($row) {
                        return $row->payment->cancel_reason ?? '';
                    })
                    ->addColumn('transaction_type', function ($row) {
                        return 'Discount';
                    })
                    ->addColumn('created_at', function ($row) {
                        $carbonDateTime = Carbon::parse($row->created_at);
                        return $carbonDateTime->format('Y-d-d h:s');
                    })

                    ->addColumn('status', function ($row) {
                        if ($row->status == 'pending') {
                            return '<span class="badge bg-warning">Pending</span>';
                        } elseif ($row->status == 'approved') {
                            return '<span class="badge bg-success">Approved</span>';
                        } elseif ($row->status == 'rejected') {
                            return '<span class="badge bg-danger">Rejected</span>';
                        } else {
                            return '<span class="badge bg-secondary">Unknown</span>';
                        }
                    })
                    ->addColumn('request_user', function ($row) {
                        return $row->created_by ? $row->created_by->name : '';
                    })
                    ->addColumn('approved_user', function ($row) {
                        return $row->status == 'approved' && $row->approved_by ?
                            $row->approved_by->name : '';
                    })
                    ->addColumn('rejected_by', function ($row) {
                        return $row->status == 'approved' && $row->approved_by ?
                            $row->approved_by->name : '';
                    })

                    ->addColumn('action', function ($row) {
                        $buttons = '';
                        if (auth()->user()->can('create-user')) {
                            if ($row->status == 'pending') {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanApproveModal" class="btn btn-success btn-sm btn-approve my-1" data-id=\'' . json_encode($row->id) . '\'>Approve</button> ';
                            }
                        }
                        return $buttons;
                    })

                    ->rawColumns(['status', 'action'])
                    ->make(true);
            }
            return view('pawning::paymentdiscounts.approve');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function wave_off_approved(PawningPaymentDiscountApproveRequest $request)
    {
        DB::beginTransaction();
        try {
            $input = $request->all();
            $payment_dis = PawningPaymentDiscount::find($input['id']);
            if (!$payment_dis) {
                return response()->json(['message' => 'Data Not Found', 'status' => false], 404);
            }
            $payment_dis->status = 'approved';
            $payment_dis->approved_remark = $input['comment'];
            $payment_dis->approved_user = auth()->user()->id;
            $res = $payment_dis->save();
            if ($res) {
                // dd($payment_dis);
                $input['other_charge'] = 0;
                $input['latter_charge'] = 0;
                $input['interestAmount'] = $payment_dis->interest_discount_amount;
                $input['odAmount'] = $payment_dis->od_discount_amount;
                $input['payment_status'] = 1;
                $input['created_date'] = now();
                $input['created_user_id'] = auth()->user()->id;
                $input['receipt_no'] = $this->getReceiptNumber();
                $input['loan_id'] = $payment_dis->loan_id;
                $input['payment_amount'] = $payment_dis->discount_amount;
                $input['remark'] = ' Discount Approved - ' . $payment_dis->remark;
                $payment = PawningPayment::create($input);
                if ($payment) {
                    $paidAmount = $payment_dis->discount_amount;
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
                    if ($payment_dis->discount_amount == ($payment_dis->interest_discount_amount + $payment_dis->od_discount_amount)) {
                        $loan_transaction->receipt_status = "Renew";
                    } else {
                        $loan_transaction->receipt_status = "Interest & other";
                    }
                    $loan_transaction->update();

                    if ($paymentTransaction) {
                        $currentDateTime = now();
                        $loan = PawningLoan::find($input['loan_id']);
                        if ($loan_transaction->transaction_amount == ($payment_dis->interest_discount_amount + $payment_dis->od_discount_amount)) {
                            if ($loan->day_count_early > $loan->product->rates[0]->days_to) {
                                $loan->loan_renewal_date = $currentDateTime->format('Y-m-d');
                            }
                        }
                        if ($loan_transaction->receipt_status == "Renew") {
                            $loan->maturity_date = now()->addMonths($loan->period_value);
                        }
                        $loan->save();
                        $balance = $loan->agreed_amount - $loan->total_capital_amount;
                        if ($balance < 0) {
                            $balance = 0;
                        }
                        DB::commit();
                        return response()->json(['message' => 'Success!! Receipt No : ' . $payment->id, 'status' => true], 200);
                    } else {
                        DB::rollback();
                        return response()->json(['message' => 'Server error', 'status' => false], 500);
                    }
                }
            } else {
                DB::rollBack();
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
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
