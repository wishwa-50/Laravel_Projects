<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\ChequeBookRegistry;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceOtherPaymentHeader;
use Modules\Finance\app\Models\FinancePettyCashPayment;
use Modules\Finance\app\Models\FinanceScheduledPaymentList;
use Modules\Finance\app\Models\FinanceSupplierAdvancePayment;
use Modules\Finance\app\Models\FinanceSupplierPayment;
use NumberToWords\NumberToWords;
use Yajra\DataTables\DataTables;

class FinanceChequePrintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-payment_voucher-view', ['only' => ['index', 'show']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $otherPayments = FinanceOtherPaymentHeader::with(['other_payment_details', 'bank', 'bank_account', 'branch'])
                    ->select(
                        'finance_other_payment_headers.id',
                        'from_branch_id as branch_id',
                        'bank_id',
                        'bank_account_id',
                        // 'gl_accounts.id as gl_id',
                        // 'gl_accounts.name as gl_name',
                        'finance_other_payment_headers.amount',
                        'ref_no',
                        'description',
                        DB::raw("'other_payment' as type"),
                        'approve_status',
                        'is_print_voucher',
                        'voucher_no',
                        'cheque_id',
                        'created_date',
                    )
                    ->join('finance_other_payment_details as other_payment_details', 'finance_other_payment_headers.id', '=', 'other_payment_details.other_payment_header_id')
                    ->join('finance_charts_of_accounts as gl_accounts', 'other_payment_details.gl_id', '=', 'gl_accounts.id')
                    ->groupBy('finance_other_payment_headers.id', 'from_branch_id', 'bank_id', 'bank_account_id', 'finance_other_payment_headers.amount', 'ref_no', 'description', 'approve_status', 'is_print_voucher', 'voucher_no', 'cheque_id', 'created_date')
                    ->where('payment_method', 3)
                    ->where('is_cash_cheque_print', 1)
                    ->where('approve_status', 1);


                $supplierPayments = FinanceSupplierPayment::with(['bank', 'bank_account', 'branch', 'supplier.gl_account'])
                    ->select(
                        'finance_supplier_payments.id',
                        'branch_id',
                        'bank_id',
                        'bank_account_id',
                        // 'suppliers.gl_id as gl_id',
                        // 'gl_accounts.name as gl_name',
                        'finance_supplier_payments.paid_amount',
                        'ref_no',
                        'description',
                        DB::raw("'supplier_payment' as type"),
                        'approve_status',
                        'is_print_voucher',
                        'voucher_no',
                        'cheque_id',
                        'created_date',
                    )
                    ->join('finance_suppliers as suppliers', 'finance_supplier_payments.supplier_id', '=', 'suppliers.id')
                    ->join('finance_charts_of_accounts as gl_accounts', 'suppliers.gl_id', '=', 'gl_accounts.id')
                    ->where('payment_method', 3)
                    ->where('is_cash_cheque', 1)
                    ->where('approve_status', 1);


                $advancePayments = FinanceSupplierAdvancePayment::with(['bank', 'bank_account', 'branch', 'supplier.gl_account'])
                    ->select(
                        'finance_advance_payment.id',
                        'branch_id',
                        'bank_id',
                        'bank_account_id',
                        // 'suppliers.gl_id as gl_id',
                        // 'gl_accounts.name as gl_name',
                        'finance_advance_payment.amount',
                        'ref_no',
                        'description',
                        DB::raw("'advance_payment' as type"),
                        'approve_status',
                        'is_print_voucher',
                        'voucher_no',
                        'cheque_id',
                        'created_date',
                    )
                    ->join('finance_suppliers as suppliers', 'finance_advance_payment.supplier_id', '=', 'suppliers.id')
                    ->join('finance_charts_of_accounts as gl_accounts', 'suppliers.gl_id', '=', 'gl_accounts.id')
                    ->where('payment_method', 3)
                    ->where('is_cash_cheque_print', 1)
                    ->where('approve_status', 1);

                $pettyCashReimursePayment = FinancePettyCashPayment::with(['bank', 'bank_account', 'branch', 'gl_account'])
                    ->select(
                        'finance_petty_cash_payments.id',
                        'branch_id',
                        'bank_id',
                        'bank_account_id',
                        // 'gl_id',
                        // 'gl_accounts.name as gl_name',
                        'finance_petty_cash_payments.amount',
                        'ref_no',
                        'description',
                        DB::raw("'petty_cash_payment' as type"),
                        'approve_status',
                        'is_print_voucher',
                        'voucher_no',
                        'cheque_id',
                        'created_date',
                    )
                    ->join('finance_charts_of_accounts as gl_accounts', 'finance_petty_cash_payments.gl_id', '=', 'gl_accounts.id')
                    ->where('payment_method', 3)
                    ->where('is_cash_cheque_print', 1)
                    ->where('approve_status', 1);

                $scheduledPayment = FinanceScheduledPaymentList::with(['gl_accounts', 'bank', 'bank_account', 'credit_gl', 'scheduled_payment.from_branch'])
                    ->select(
                        'finance_scheduled_payment_lists.id',
                        DB::raw("0 as branch_id"),
                        'bank_id',
                        'bank_account_id',
                        // 'gl_id',
                        // 'gl_accounts.name as gl_name',
                        DB::raw('finance_scheduled_payment_lists.payment_amount as amount'),
                        'ref_no',
                        'description',
                        DB::raw("'scheduled_payment' as type"),
                        'approve_status',
                        'is_print_voucher',
                        'voucher_no',
                        'cheque_id',
                        DB::raw('payment_date as created_date'),
                    )
                    ->join('finance_charts_of_accounts as gl_accounts', 'finance_scheduled_payment_lists.credit_gl_id', '=', 'gl_accounts.id')
                    ->where('payment_method', 'cheque')
                    ->where('approve_status', 1);

                if ($request->bank_id) {
                    $otherPayments->where('bank_id', $request->bank_id);
                    $supplierPayments->where('bank_id', $request->bank_id);
                    $advancePayments->where('bank_id', $request->bank_id);
                    $pettyCashReimursePayment->where('bank_id', $request->bank_id);
                    $scheduledPayment->where('bank_id', $request->bank_id);
                }

                if ($request->branch_id) {
                    $otherPayments->where('branch_id', $request->branch_id);
                    $supplierPayments->where('branch_id', $request->branch_id);
                    $advancePayments->where('branch_id', $request->branch_id);
                    $pettyCashReimursePayment->where('branch_id', $request->branch_id);
                }

                if ($request->gl_id) {
                    $otherPayments->where('gl_id', $request->gl_id);
                    $supplierPayments->where('suppliers.gl_id', $request->gl_id);
                    $advancePayments->where('suppliers.gl_id', $request->gl_id);
                    $pettyCashReimursePayment->where('suppliers.gl_id', $request->gl_id);
                    $scheduledPayment->where('credit_gl_id', $request->gl_id);
                }

                if ($request->payment_type == 1) {
                    $data = $otherPayments;
                } elseif ($request->payment_type == 2) {
                    $data = $supplierPayments;
                } elseif ($request->payment_type == 3) {
                    $data = $advancePayments;
                } elseif ($request->payment_type == 4) {
                    $data = $pettyCashReimursePayment;
                } elseif ($request->payment_type == 5) {
                    $data = $scheduledPayment;
                } else {
                    $data = $otherPayments->unionAll($supplierPayments)->unionAll($advancePayments)->unionAll($pettyCashReimursePayment)->unionAll($scheduledPayment);
                }

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($data) {
                        return $data->branch ? $data->branch->name : ($data->scheduled_payment ? $data->scheduled_payment->from_branch->name : '');
                    })
                    ->addColumn('bank', function ($data) {
                        return $data->bank->bank_name ?? '';
                    })
                    ->addColumn('bank_account', function ($data) {
                        return $data->bank_account->account_name ?? '';
                    })
                    ->addColumn('voucher_no', function ($data) {
                        return $data->voucher_no ?? '';
                    })
                    ->addColumn('date', function ($data) {
                        return $data->created_date ?? '';
                    })
                    ->addColumn('type', function ($data) {
                        return $data->type ?? '';
                    })
                    ->addColumn('cheque_no', function ($data) {
                        $cheque_no = ChequeBookRegistry::find($data->cheque_id)->first()?->cheque_no;
                        return $cheque_no ?? '';
                    })
                    ->addColumn('gl_account', function ($data) {
                        return $data->gl_accounts ? $data->gl_accounts->name : ($data->credit_gl ? $data->credit_gl->name : '');
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if ($data->approve_status === 1) {
                            // if (auth()->user()->can('finance-finance-cheque_print-view')) {
                            //     $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                            // }
                            if (auth()->user()->can('finance-finance-cheque_print-print')) {
                                $buttons .= ' <a href="' . route('finance.cheque_print.print', ['ref_no' => $data['ref_no']]) . '" target="_blank" class="btn btn-outline-primary btn-sm"><i class="ri-printer-fill"></i></a> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            return view('finance::cheque_print');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('finance::create');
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
        return view('finance::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('finance::edit');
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

    public function chequePrint($ref_no)
    {
        try {
            
            $paymentType = FinanceGlTransaction::where('reference_no', $ref_no)->first()->transaction_category;
            if ($paymentType == 'OTP') {
                $payment = FinanceOtherPaymentHeader::with('bank')->where('ref_no', $ref_no)->first();
            } elseif ($paymentType == 'SPP') {
                $payment = FinanceSupplierPayment::with('supplier', 'bank')->where('ref_no', $ref_no)->first();
            } elseif ($paymentType == 'SAP') {
                $payment = FinanceSupplierAdvancePayment::with('supplier', 'bank')->where('ref_no', $ref_no)->first();
            } elseif ($paymentType == 'PTCRI') {
                $payment = FinancePettyCashPayment::with('bank')->where('ref_no', $ref_no)->first();
            } elseif ($paymentType == 'SCP') {
                $payment = FinanceScheduledPaymentList::with('bank')->where('ref_no', $ref_no)->first();
            }
            // if ($payment->is_print_voucher === 1) {
            //     $if_copy = true;
            // } else {
            //     $if_copy = false;
            //     $payment->is_print_voucher = 1;
            //     $payment->update();
            // }

            $chequeClear = ChequeBookRegistry::findOrFail($payment->cheque_id);
            $chequeClear->status = 2;
            $chequeClear->save();

            function convertAmountToWords($amount) {
                $numberToWords = new NumberToWords();
                $numberTransformer = $numberToWords->getNumberTransformer('en');
                $words = $numberTransformer->toWords($amount);
                return ucwords($words);
            }

            $amount = $payment->amount ?? $payment->payment_amount;
            $amountInWords = convertAmountToWords($amount);

            $total = 0;
            $advance = 0;

            $date = $payment->created_date ?? $payment->payment_date;

            $day1 = substr($date, 8, 1);
            $day2 = substr($date, 9, 1);
            $month1 = substr($date, 5, 1);
            $month2 = substr($date, 6, 1);
            $year1 = substr($date, 2, 1);
            $year2 = substr($date, 3, 1);

            $amount_text = number_format($payment->amount ?? $payment->payment_amount, 2);

            $data = [
                'day1' => $day1,
                'day2' => $day2,
                'month1' => $month1,
                'month2' => $month2,
                'year1' => $year1,
                'year2' => $year2,
                'payee_name' => $payment->cheque_print_name,
                'amount_in_words' => $amountInWords,
                'amount' => $amount_text,
                'ac_pay_only' => $payment->is_print_ac_payee ? 'A/C Payee Only' : '',
            ];

            if ($payment->bank->bank_code == '7278') {
                return view('finance::sampath_cheque', compact('data'));
            } else if ($payment->bank->bank_code == '7056') {
                return view('finance::commercial_cheque', compact('data'));
            } else {
                return view('finance::sampath_cheque', compact('data'));
            }
            
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
