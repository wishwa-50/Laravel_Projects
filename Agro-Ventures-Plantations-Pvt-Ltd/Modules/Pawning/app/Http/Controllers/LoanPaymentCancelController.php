<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use DateTime;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Pawning\app\Http\Requests\PawningPayementCancelRequest;
use Modules\Pawning\app\Models\PawningLoan;
use Modules\Pawning\app\Models\PawningLoanTransaction;
use Modules\Pawning\app\Models\PawningPayment;
use Yajra\DataTables\DataTables;

class LoanPaymentCancelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = PawningLoanTransaction::with('loan', 'loan.customer', 'payment')
                    ->where('transaction_status', 1)
                    ->where('status', 1)
                    ->latest('id')
                    ->take(1);

                if (auth()->user()->getRoleNames()[0] != 'Super Admin') {
                    $query->whereHas('loan', function ($q) {
                        $q->where('branch_id', auth()->user()->branch_id);
                    });
                }

                $data = $query->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($row) {
                        $buttons = '';
                        if (auth()->user()->can('create-user')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentCancelModel" class="btn btn-danger btn-sm btn-cancel my-1" data-id=\'' . json_encode($row->id) . '\'>Cancel</button> ';
                        }
                        return $buttons;
                    })
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->make(true);
            }
            return view('pawning::payment.payment_cancel');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(PawningPayementCancelRequest $request)
    {
        $id = $request->input('id');
        try {
            $transactions = PawningLoanTransaction::find($id);
            $transactions->status = 0;
            $payments = PawningPayment::find($transactions->receipt_no);
            $payments->cancel_reason = $request->reason;
            $payments->cancel_user = auth()->user()->id;
            $payments->update();
            $transactions->update();
            return response()->json(['message' => 'successfully deleted', 'status' => true], 200);
        } catch (\Throwable $th) {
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

    public function payment_cancel_approvel(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = PawningLoanTransaction::with('loan.customer', 'payment')->where('status', 0)->latest('id');
                return Datatables::of($data)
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
                    ->addColumn('action', function ($row) {
                        $buttons = '';
                        if (auth()->user()->can('create-user')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#paymentCancelApprovelModel" class="btn btn-success btn-sm btn-approve my-1" data-id=\'' . json_encode($row->id) . '\'>Approve</button> ';
                        }
                        return $buttons;
                    })

                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('pawning::payment.payment_cance_approval');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function pawning_approve_payment_cancel(PawningPayementCancelRequest $request)
    {
        $id= $request->input('id');
        try {
            $loan_renewal_date=null;
            $transactions=PawningLoanTransaction::find($id);
            $payments=PawningPayment::find($transactions->receipt_no);
            $payments->payment_status=0;
            $payments->cancel_approved_user_comment=$request->reason;
            $payments->cancel_approved_user=auth()->user()->id;
            $payments->update();
            $loan= PawningLoan::find($transactions->loan_id);
            $loan->increment('capital_balance_amount', $transactions->capital_amount);
            $loan->loan_status= 1;
            $loan->settled_date=null;
            $loan->save();
            $latest_transaction=PawningLoanTransaction::where('loan_id',$loan->id)->where('remaining_intrest',0)->first();
            if($latest_transaction){
                $date = DateTime::createFromFormat('Y-m-d H:i:s', $latest_transaction->created_date);
                $loan_renewal_date=$date->format('Y-m-d');
            }
            if($loan_renewal_date){
                $loan->loan_renewal_date= $loan_renewal_date;
            }else{
                $date = DateTime::createFromFormat('Y-m-d H:i:s',  $loan->cash_issue_date);
                $loan_renewal_date=$date->format('Y-m-d');
                $loan->loan_renewal_date= $loan_renewal_date;
            }
            $loan->update();
            $transactions->delete();
            return response()->json(['message' => 'successfully deleted', 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
