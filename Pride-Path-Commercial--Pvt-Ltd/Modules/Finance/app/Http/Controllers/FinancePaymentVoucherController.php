<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceOtherPayment;
use Modules\Finance\app\Models\FinanceOtherPaymentHeader;
use Modules\Finance\app\Models\FinancePettyCashPayment;
use Modules\Finance\app\Models\FinanceSupplierAdvancePayment;
use Modules\Finance\app\Models\FinanceSupplierPayment;
use NumberToWords\NumberToWords;
use Yajra\DataTables\DataTables;

class FinancePaymentVoucherController extends Controller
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
                        'approved_date',
                        'is_print_voucher',
                    )
                    ->join('finance_other_payment_details as other_payment_details', 'finance_other_payment_headers.id', '=', 'other_payment_details.other_payment_header_id')
                    ->join('finance_charts_of_accounts as gl_accounts', 'other_payment_details.gl_id', '=', 'gl_accounts.id')
                    ->groupBy('finance_other_payment_headers.id', 'from_branch_id', 'bank_id', 'bank_account_id', 'finance_other_payment_headers.amount', 'ref_no', 'description', 'approve_status', 'approved_date', 'is_print_voucher')
                    ->where('approve_status', 1);

                $supplierPayments = FinanceSupplierPayment::with(['bank', 'bank_account', 'branch', 'supplier.gl_account'])
                    ->select(
                        'finance_supplier_payments.id',
                        'branch_id',
                        'bank_id',
                        'bank_account_id',
                        // 'suppliers.gl_id as gl_id',
                        // 'gl_accounts.name as gl_name',
                        'finance_supplier_payments.paid_amount as amount',
                        'ref_no',
                        'description',
                        DB::raw("'supplier_payment' as type"),
                        'approve_status',
                        'approved_date',
                        'is_print_voucher'
                    )
                    ->join('finance_suppliers as suppliers', 'finance_supplier_payments.supplier_id', '=', 'suppliers.id')
                    ->join('finance_charts_of_accounts as gl_accounts', 'suppliers.gl_id', '=', 'gl_accounts.id')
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
                        'approved_date',
                        'is_print_voucher'
                    )
                    ->join('finance_suppliers as suppliers', 'finance_advance_payment.supplier_id', '=', 'suppliers.id')
                    ->join('finance_charts_of_accounts as gl_accounts', 'suppliers.gl_id', '=', 'gl_accounts.id')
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
                        'approved_date',
                        'is_print_voucher',
                    )
                    ->join('finance_charts_of_accounts as gl_accounts', 'finance_petty_cash_payments.gl_id', '=', 'gl_accounts.id')
                    ->where('approve_status', 1);

                if ($request->bank_id) {
                    $otherPayments->where('bank_id', $request->bank_id);
                    $supplierPayments->where('bank_id', $request->bank_id);
                    $advancePayments->where('bank_id', $request->bank_id);
                    $pettyCashReimursePayment->where('bank_id', $request->bank_id);
                }

                if ($request->branch_id) {
                    $otherPayments->where('branch_id', $request->branch_id);
                    $supplierPayments->where('branch_id', $request->branch_id);
                    $advancePayments->where('branch_id', $request->branch_id);
                    $pettyCashReimursePayment->where('branch_id', $request->branch_id);
                }

                if ($request->payment_type == 1) {
                    $data = $otherPayments;
                } elseif ($request->payment_type == 2) {
                    $data = $supplierPayments;
                } elseif ($request->payment_type == 3) {
                    $data = $advancePayments;
                } elseif ($request->payment_type == 4) {
                    $data = $pettyCashReimursePayment;
                } else {
                    $data = $otherPayments->unionAll($supplierPayments)->unionAll($advancePayments)->unionAll($pettyCashReimursePayment);
                }

                $data->orderBy('approved_date', 'DESC');

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($data) {
                        return $data->branch ? $data->branch->name : '';
                    })
                    ->addColumn('bank', function ($data) {
                        return $data->bank->bank_name ?? '';
                    })
                    ->addColumn('bank_account', function ($data) {
                        return $data->bank_account->account_name ?? '';
                    })
                    ->addColumn('type', function ($data) {
                        if ($data->type == 'other_payment') {
                            return 'Other Payment';
                        } elseif ($data->type == 'supplier_payment') {
                            return 'Supplier Payment';
                        } elseif ($data->type == 'advance_payment') {
                            return 'Adavnce Payment';
                        } elseif ($data->type == 'petty_cash_payment') {
                            return 'Petty Cash Reimbursement';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('approved_date', function ($data) {
                        return $data->approved_date ?? '';
                    })
                    ->addColumn('print', function ($data) {
                        if ($data->is_print_voucher === 1) {
                            return '<span class="badge bg-success">Printed</span>';
                        } else {
                            return '<span class="badge bg-warning">Not Printed</span>';
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if ($data->approve_status === 1) {
                            if (auth()->user()->can('finance-finance-payment_voucher-print')) {
                                $buttons .= ' <a href="' . route('finance.payment_voucher.print', ['ref_no' => $data['ref_no']]) . '" target="_blank" class="btn btn-outline-primary btn-sm"><i class="ri-printer-fill"></i></a> ';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['print', 'action'])
                    ->make(true);
            }
            return view('finance::payment_voucher');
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

    public function printVoucher($ref_no)
    {
        $debit = FinanceGlTransaction::with('gl_account')
            ->whereHas('gl_account', function ($q) {
                $q->whereNull('inter_branch');
            })
            ->where('reference_no', $ref_no)->where('transaction_type', 'DR')
            ->get();
        $debitarray = [];
        foreach ($debit as $key => $value) {
            $debitarray[] = [
                'account' => $value->gl_account->name,
                'amount' => $value->transaction_amount,
            ];
        }

        $credit = FinanceGlTransaction::with('gl_account')
            ->whereHas('gl_account', function ($q) {
                $q->whereNull('inter_branch');
            })
            ->where('reference_no', $ref_no)->where('transaction_type', 'CR')
            ->get();
        $creditarray = [];
        foreach ($credit as $key => $value) {
            $creditarray[] = [
                'account' => $value->gl_account->name,
                'amount' => $value->transaction_amount,
            ];
        }
        $paymentType = FinanceGlTransaction::where('reference_no', $ref_no)->first()->transaction_category;

        if ($paymentType == 'OTP') {
            $payment = FinanceOtherPaymentHeader::with('other_payment_details', 'bank', 'bank_account')->where('ref_no', $ref_no)->first();
            if ($payment) {
                $payee = $payment->cheque_print_name ? $payment->cheque_print_name : ($payment->fund_transfer_to ? $payment->fund_transfer_to : '');
                // $branch = $payment->from_branch->name;
                $branch = '';
                $address = '';
                $contact_no = '';
                $other_payment_details = $payment->other_payment_details;
                $details = [];
                foreach ($other_payment_details as $key => $detail) {
                    $amount = $detail->amount ?? 0;
                    $amountParts = explode('.', number_format($amount, 2, '.', ''));
                    $details[] = [
                        'ac_code' => $detail->gl_account->gl_code ?? '',
                        'ac_name' => $detail->gl_account->name ?? '',
                        'reference' => $detail->reference ?? '',
                        'branch' => $detail->to_branch->name ?? '',
                        'amount' => $amountParts[0],
                        'decimals' => $amountParts[1] ?? '00',
                    ];
                }
            }
        } elseif ($paymentType == 'SPP') {
            $payment = FinanceSupplierPayment::with('supplier', 'bank', 'bank_account')->where('ref_no', $ref_no)->first();
            if ($payment) {
                $payee = $payment->supplier->name ?? '';
                // $branch = $payment->branch->name;
                $branch = '';
                $address = $payment->supplier->address;
                $contact_no = $payment->supplier->contact_no ?? '';
                $amount = $payment->paid_amount ?? 0;
                $amountParts = explode('.', number_format($amount, 2, '.', ''));
                $details[] = [
                    'ac_code' => $payment->supplier->gl_account->gl_code ?? '',
                    'ac_name' => $payment->supplier->gl_account->name ?? '',
                    'reference' => $payment->description ?? '',
                    'branch' => $payment->branch->name ?? '',
                    'amount' => $amountParts[0],
                    'decimals' => $amountParts[1] ?? '00',
                ];
            }
        } elseif ($paymentType == 'SAP') {
            $payment = FinanceSupplierAdvancePayment::with('supplier', 'bank', 'bank_account')->where('ref_no', $ref_no)->first();
            if ($payment) {
                $payee = $payment->supplier->name ?? '';
                // $branch = $payment->branch->name;
                $branch = '';
                $address = $payment->supplier->address;
                $contact_no = $payment->supplier->contact_no ?? '';
                $amount = $payment->amount ?? 0;
                $amountParts = explode('.', number_format($amount, 2, '.', ''));
                $details[] = [
                    'ac_code' => $payment->supplier->gl_account->gl_code ?? '',
                    'ac_name' => $payment->supplier->gl_account->name ?? '',
                    'reference' => $payment->description ?? '',
                    'branch' => $payment->branch->name ?? '',
                    'amount' => $amountParts[0],
                    'decimals' => $amountParts[1] ?? '00',
                ];
            }
        } elseif ($paymentType == 'PTCRI') {
            $payment = FinancePettyCashPayment::with('bank', 'bank_account')->where('ref_no', $ref_no)->first();
            if ($payment) {
                $payee = $payment->cheque_print_name ? $payment->cheque_print_name : ($payment->fund_transfer_to ? $payment->fund_transfer_to : '');
                // $branch = $payment->branch->name;
                $branch = '';
                $address = '';
                $contact_no = '';
                $amount = $payment->amount ?? 0;
                $amountParts = explode('.', number_format($amount, 2, '.', ''));
                $details[] = [
                    'ac_code' => $payment->gl_account->gl_code ?? '',
                    'ac_name' => $payment->gl_account->name ?? '',
                    'reference' => $payment->description ?? '',
                    'branch' => $payment->branch->name ?? '',
                    'amount' => $amountParts[0],
                    'decimals' => $amountParts[1] ?? '00',
                ];
            }
        }

        if ($payment) {
            if ($payment->is_print_voucher === 1) {
                $if_copy = true;
            } else {
                $if_copy = false;
                $payment->is_print_voucher = 1;
                $payment->update();
            }
        } else {
            return redirect()->back();
        }

        function convertAmountToWords($amount)
        {
            $numberToWords = new NumberToWords();
            $numberTransformer = $numberToWords->getNumberTransformer('en');
            return $numberTransformer->toWords($amount);
        }

        if ($payment) {
            // $amount = $payment->paid_amount;
            $amountInWords = convertAmountToWords($amount);

            if ($payment->payment_method == 2) {
                $payment_method = 'Fund Transfer';
            } else if ($payment->payment_method == 3) {
                $payment_method = 'Cheque';
            } else {
                $payment_method = '';
            }
        }
        $data = [];

        if ($payment) {
            $total = $payment->amount ?? ($payment->paid_amount ?? 0);
            $amountParts = explode('.', number_format($total, 2, '.', ''));
            $data = [
                'payee' => $payee,
                'address' => $address,
                'contact' => $contact_no,
                'date' => $payment->approved_date??$payment->created_at,
                'voucher_no' => $payment->voucher_no,
                'bank_name' => $payment->bank->bank_name ?? '',
                'bank_account_no' => $payment->bank_account->account_no ?? '',
                'bank_account_name' => $payment->bank_account->account_name ?? '',
                'branch' => $branch,
                'payment_method' => $payment_method,
                'cheque_no' => $payment->payment_method == 3 ? $payment->cheque->cheque_no .' /' : '',
                'ac_code' => $payment->ref_no,
                'description' => $payment->description,
                'details' => $details,
                'total' => $amountParts[0],
                'total_decimal' => $amountParts[1] ?? '00',
                'grandTotal' => $payment->amount ?? $payment->paid_amount,
                'amountInWords' => $amountInWords,
                'ref_no' => $ref_no,
                'debitarray' => $debitarray,
                'creditarray' => $creditarray,
                'if_copy' => $if_copy,
                'name' => '',
                'nic_no' => '199900000000',
            ];
        }
        // dd($data);
        return view('finance::print_voucher', compact('data'));
    }
}
