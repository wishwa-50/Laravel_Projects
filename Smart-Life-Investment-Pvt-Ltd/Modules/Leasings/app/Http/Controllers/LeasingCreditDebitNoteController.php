<?php

namespace Modules\Leasings\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Leasings\app\Http\Requests\LeasingCreditDebitNoteRequest;
use Modules\Leasings\app\Http\Requests\LeasingDefaultWriteOffRequest;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Leasings\app\Models\LeasingPayment;
use Modules\Leasings\app\Models\LeasingPaymentTransactionSummery;
use Yajra\DataTables\DataTables;

class LeasingCreditDebitNoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:micro_loan-cashier-credit_debit_note-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:micro_loan-cashier-credit_debit_note-create', ['only' => ['create', 'store', 'getReceiptNumber']]);
    }

    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = LeasingPaymentTransactionSummery::with('facility.customer', 'created_by', 'receipt')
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
                        return $query->receipt->receipt_no ?? "-";
                    })
                    ->rawColumns(['receipt_no','status'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('leasings::CreditDebitNote.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leasings::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LeasingCreditDebitNoteRequest $request)
    {
        DB::beginTransaction();
        try {
            $facility = LeasingFacilityDetail::where('facility_code', $request->facility_code)->first();
            $input = $request->all();
            $input['installment_status'] = 'completed';
            $input['created_by'] = auth()->user()->id;
            $input['created_ip'] = $request->ip();
            $type = $request->transaction_category;
            $input['date'] = now();
            $input['payment_type'] = 'cash';
            $debit = 0;
            $credit = 0;
            $input['receipt_no'] = $this->getReceiptNumber();
            $get_latest = LeasingPaymentTransactionSummery::where('facility_code', $request->facility_code)->latest('id')->first();
            $input['facility_id'] = $facility->id;
            if ($type == "credit_note") {
                $credit = $request->amount;
                $input['balance'] = $get_latest->balance;
                $input['paid_amount'] = $request->amount;
                $input['status'] = 'confirm';
                $payment = LeasingPayment::create($input);
                $input['receipt_no_id'] = $payment->id;
                $facility->facility_amount += $request->amount;
                $facility->update();
            } elseif ($type == "debit_note") {
                $debit = $request->amount;
                $input['balance'] = $get_latest->balance + $request->amount;
                $facility->facility_amount -= $request->amount;
                $facility->update();

            }
            $input['debit'] = $debit;
            $input['credit'] = $credit;
            $transactionData = LeasingPaymentTransactionSummery::create($input);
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
        $data = LeasingPayment::latest('id')->first();
        if ($data != null) {
            $newId = str_pad($data->id + 1, 6, '0', STR_PAD_LEFT);
            $receiptNumber = 'MF/HP/' . $newId;
        } else {
            $receiptNumber = 'MF/HP/000001';
        }
        return $receiptNumber;
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('leasings::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('leasings::edit');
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
