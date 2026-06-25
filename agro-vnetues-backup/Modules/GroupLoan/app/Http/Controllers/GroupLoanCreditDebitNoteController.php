<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\GroupLoan\app\Http\Requests\GroupLoanCreditDebitNoteRequest;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanPayment;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;
use Yajra\DataTables\DataTables;

class GroupLoanCreditDebitNoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:cashier-micro_loan-credit_debit_note-view', ['only' => ['index','show']]);
        $this->middleware('permission:cashier-micro_loan-credit_debit_note-create', ['only' => ['create','store','getReceiptNumber']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = PaymentTransactionSummery::with('facility.customer', 'created_by', 'receipt')
                    ->branchFilter($request->branch_id)
                    ->whereIn('transaction_category', ['credit_note', 'debit_note'])
                    ->when($request->filled('facility_code'), function ($query) use ($request) {
                        $query->where('facility_code', $request->facility_code);
                    })
                    ->when($request->filled('customer_code'), function ($query) use ($request) {
                        $query->whereHas('facility.customer', function ($query) use ($request) {
                            $query->where('code', $request->customer_code);
                        });
                    })
                    ->when($request->filled('from'), function ($query) use ($request) {
                        $query->whereDate('created_at', '>=', $request->from);
                    })
                    ->when($request->filled('to'), function ($query) use ($request) {
                        $query->whereDate('created_at', '<=', $request->to);
                    });
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('date_time', function ($query) {
                        return $query->created_at->format('d-m-Y H:i:s');
                    })
                    ->addColumn('status', function ($data) {
                        return '<span class="badge bg-success text-uppercase">' . $data->status. '</span>';
                    })
                    ->addColumn('receipt_no', function ($query) {
                        return $query->receipt->recipt_no ?? "-";
                    })
                    ->rawColumns(['receipt_no','status'])
                    ->make(true);
            }
            $branchs = Branch::all();
            return view('grouploan::CreditDebitNote.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupLoanCreditDebitNoteRequest $request)
    {
        DB::beginTransaction();
        try {
            $facility = GroupLoanFacilityDetail::where('facility_code', $request->facility_code)->first();
            $input = $request->all();
            $input['installment_status'] = 'completed';
            $input['created_by'] = auth()->user()->id;
            $input['created_ip'] = $request->ip();
            $type = $request->transaction_category;
            $input['date'] = now();
            if($type=== 'debit_note'){
            $input['payment_type'] = 'debit';
            }else{
                $input['payment_type'] = 'cash';
            }
            $debit = 0;
            $credit = 0;
            $input['recipt_no'] = $this->getReceiptNumber();
            $get_latest = PaymentTransactionSummery::where('facility_code', $request->facility_code)->latest('id')->first();
            $input['facility_id'] = $facility->id;
            if ($type == "credit_note") {
                $credit = $request->amount;
                $input['balance'] = $get_latest->balance - $request->amount;
                $input['paid_amount'] = $request->amount;
                $input['status'] = 'confirm';
                $paymnet = GroupLoanPayment::create($input);
                $input['receipt_no_id'] = $paymnet->id;
                $facility->current_balance -= $request->amount;
                $facility->update();
            } elseif ($type == "debit_note") {
                $debit = $request->amount;
                $input['balance'] = $get_latest->balance + $request->amount;
                $facility->current_balance += $request->amount;
                $facility->update();

            }
            $input['debit'] = $debit;
            $input['credit'] = $credit;
            $transactionData = PaymentTransactionSummery::create($input);
            DB::commit();
            if ($transactionData) {
                return response()->json(['message' => 'Credit/Debit Note Created Successfully', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error ', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getReceiptNumber()
    {
        $data = GroupLoanPayment::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 6, '0', STR_PAD_LEFT);
            $receiptNumber = 'MF/' . $newId;
        } else {
            $receiptNumber = 'MF/000001';
        }
        return $receiptNumber;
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
