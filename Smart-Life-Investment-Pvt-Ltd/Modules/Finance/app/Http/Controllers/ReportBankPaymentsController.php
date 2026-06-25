<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceOtherPayment;
use Modules\Finance\app\Models\FinanceOtherPaymentHeader;
use Modules\Finance\app\Models\FinanceSupplierAdvancePayment;
use Modules\Finance\app\Models\FinanceSupplierPayment;
use Yajra\DataTables\DataTables;

class ReportBankPaymentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $csvExportService;

    public function __construct(CsvExportService $csvExportService)
    {
        $this->csvExportService = $csvExportService;
    }

    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $otherPayments = FinanceOtherPaymentHeader::with(['bank', 'branch'])
                    ->select(
                        'voucher_no',
                        'finance_other_payment_headers.created_date as payment_date',
                        'finance_other_payment_headers.id',
                        'finance_other_payment_headers.from_branch_id as branch_id',
                        'banks.bank_name',
                        'finance_other_payment_headers.bank_account_id',
                        'cheque.cheque_no',
                        'gl_accounts.name as debit_gl',
                        'bank_gl_accounts.name as credit_gl',
                        'other_payment_details.amount',
                        'ref_no',
                        'other_payment_details.reference as description',
                        DB::raw("'Other Payment' as type"),
                    )
                    ->join('finance_other_payment_details as other_payment_details', 'finance_other_payment_headers.id', '=', 'other_payment_details.other_payment_header_id')
                    ->join('finance_charts_of_accounts as gl_accounts', 'other_payment_details.gl_id', '=', 'gl_accounts.id')
                    ->leftJoin('cheque_book_registries as cheque', 'finance_other_payment_headers.cheque_id', '=', 'cheque.id')
                    ->join('bank_accounts', 'finance_other_payment_headers.bank_account_id', '=', 'bank_accounts.id')
                    ->join('finance_charts_of_accounts as bank_gl_accounts', 'bank_accounts.gl_id', '=', 'bank_gl_accounts.id')
                    ->join('banks', 'finance_other_payment_headers.bank_id', '=', 'banks.id')
                    ->groupBy('other_payment_details.id', 'voucher_no', 'finance_other_payment_headers.created_date', 'finance_other_payment_headers.id', 'finance_other_payment_headers.from_branch_id', 'banks.bank_name', 'finance_other_payment_headers.bank_account_id', 'cheque.cheque_no', 'gl_accounts.name', 'bank_gl_accounts.name', 'other_payment_details.amount', 'ref_no', 'other_payment_details.reference')
                    ->where('approve_status', 2);

                $supplierPayments = FinanceSupplierPayment::with(['bank', 'branch'])
                    ->select(
                        'voucher_no',
                        'finance_supplier_payments.created_date as payment_date',
                        'finance_supplier_payments.id',
                        'finance_supplier_payments.branch_id',
                        'banks.bank_name',
                        'finance_supplier_payments.bank_account_id',
                        'cheque.cheque_no',
                        'gl_accounts.name as debit_gl',
                        'bank_gl_accounts.name as credit_gl',
                        'finance_supplier_payments.paid_amount as amount',
                        'ref_no',
                        'description',
                        DB::raw("'Supplier Payment' as type"),
                    )
                    ->join('finance_suppliers as suppliers', 'finance_supplier_payments.supplier_id', '=', 'suppliers.id')
                    ->join('finance_charts_of_accounts as gl_accounts', 'suppliers.gl_id', '=', 'gl_accounts.id')
                    ->leftJoin('cheque_book_registries as cheque', 'finance_supplier_payments.cheque_id', '=', 'cheque.id')
                    ->join('bank_accounts', 'finance_supplier_payments.bank_account_id', '=', 'bank_accounts.id')
                    ->join('finance_charts_of_accounts as bank_gl_accounts', 'bank_accounts.gl_id', '=', 'bank_gl_accounts.id')
                    ->join('banks', 'finance_supplier_payments.bank_id', '=', 'banks.id')
                    ->where('approve_status', 1);

                $advancePayments = FinanceSupplierAdvancePayment::with(['bank', 'branch'])
                    ->select(
                        'voucher_no',
                        'finance_advance_payment.created_date as payment_date',
                        'finance_advance_payment.id',
                        'finance_advance_payment.branch_id',
                        'banks.bank_name',
                        'finance_advance_payment.bank_account_id',
                        'cheque.cheque_no',
                        'gl_accounts.name as debit_gl',
                        'bank_gl_accounts.name as credit_gl',
                        'finance_advance_payment.amount',
                        'ref_no',
                        'description',
                        DB::raw("'Advance Payment' as type"),
                    )
                    ->join('finance_suppliers as suppliers', 'finance_advance_payment.supplier_id', '=', 'suppliers.id')
                    ->join('finance_charts_of_accounts as gl_accounts', 'suppliers.gl_id', '=', 'gl_accounts.id')
                    ->join('cheque_book_registries as cheque', 'finance_advance_payment.cheque_id', '=', 'cheque.id')
                    ->join('bank_accounts', 'finance_advance_payment.bank_account_id', '=', 'bank_accounts.id')
                    ->join('finance_charts_of_accounts as bank_gl_accounts', 'bank_accounts.gl_id', '=', 'bank_gl_accounts.id')
                    ->join('banks', 'finance_advance_payment.bank_id', '=', 'banks.id')
                    ->where('approve_status', 1);

                if ($request->bank_id) {
                    $otherPayments->where('banks.id', $request->bank_id);
                    $supplierPayments->where('banks.id', $request->bank_id);
                    $advancePayments->where('banks.id', $request->bank_id);
                }

                if ($request->branch_id) {
                    $otherPayments->where('finance_other_payment_headers.from_branch_id', $request->branch_id);
                    $supplierPayments->where('finance_supplier_payments.branch_id', $request->branch_id);
                    $advancePayments->where('finance_advance_payment.branch_id', $request->branch_id);
                }

                if ($request->gl_id) {
                    $otherPayments->where('other_payment_details.gl_id', $request->gl_id);
                    $supplierPayments->where('suppliers.gl_id', $request->gl_id);
                    $advancePayments->where('suppliers.gl_id', $request->gl_id);
                }

                $data = $otherPayments->union($supplierPayments)->union($advancePayments);

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('voucher_no', function ($row) {
                        return $row->voucher_no;
                    })
                    ->addColumn('date', function ($row) {
                        return $row->payment_date;
                    })
                    ->addColumn('type', function ($row) {
                        return $row->type;
                    })
                    ->addColumn('cheque_no', function ($row) {
                        return $row->cheque_no;
                    })
                    ->addColumn('debit_ledger', function ($row) {
                        return $row->debit_gl;
                    })
                    ->addColumn('bank_name', function ($row) {
                        return $row->bank_name;
                    })
                    ->addColumn('description', function ($row) {
                        return $row->description;
                    })
                    ->addColumn('amount', function ($row) {
                        return $row->amount;
                    })
                    ->addColumn('status', function ($row) {
                        return $row->approved_status;
                    })
                    ->make(true);
            }
            $branches = Branch::all();
            $banks = Bank::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            return view('finance::report_bank_payments', compact('branches', 'banks', 'gls'));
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

    public function exportCsvAll(Request $request)
    {
        $otherPayments = FinanceOtherPayment::with(['bank', 'branch', 'gl_account'])
            ->select(
                'finance_other_payments.id',
                'branch_id',
                'bank_id',
                'gl_id',
                'finance_other_payments.amount',
                'ref_no',
                'description',
                DB::raw("'other_payment' as type")
            )
            ->where('approve_status', 1);

        $supplierPayments = FinanceSupplierPayment::with(['bank', 'branch', 'supplier.gl_account'])
            ->select(
                'finance_supplier_payments.id',
                'branch_id',
                'bank_id',
                'suppliers.gl_id as gl_id',
                'finance_supplier_payments.amount',
                'ref_no',
                'description',
                DB::raw("'supplier_payment' as type")
            )
            ->join('finance_suppliers as suppliers', 'finance_supplier_payments.supplier_id', '=', 'suppliers.id')
            ->join('finance_charts_of_accounts as gl_accounts', 'suppliers.gl_id', '=', 'gl_accounts.id')
            ->where('approve_status', 1);

        $advancePayments = FinanceSupplierAdvancePayment::with(['bank', 'branch', 'supplier.gl_account'])
            ->select(
                'finance_advance_payment.id',
                'branch_id',
                'bank_id',
                'suppliers.gl_id as gl_id',
                'finance_advance_payment.amount',
                'ref_no',
                'description',
                DB::raw("'advance_payment' as type")
            )
            ->join('finance_suppliers as suppliers', 'finance_advance_payment.supplier_id', '=', 'suppliers.id')
            ->join('finance_charts_of_accounts as gl_accounts', 'suppliers.gl_id', '=', 'gl_accounts.id')
            ->where('approve_status', 1);

        if ($request->bank_id) {
            $otherPayments->where('bank_id', $request->bank_id);
            $supplierPayments->where('bank_id', $request->bank_id);
            $advancePayments->where('bank_id', $request->bank_id);
        }

        if ($request->branch_id) {
            $otherPayments->where('branch_id', $request->branch_id);
            $supplierPayments->where('branch_id', $request->branch_id);
            $advancePayments->where('branch_id', $request->branch_id);
        }

        if ($request->gl_id) {
            $otherPayments->where('gl_id', $request->gl_id);
            $supplierPayments->where('suppliers.gl_id', $request->gl_id);
            $advancePayments->where('suppliers.gl_id', $request->gl_id);
        }

        $bankPayments = $otherPayments->unionAll($supplierPayments)->unionAll($advancePayments)->get();


        $headers = ['Branch', 'Bank', 'GL Account', 'Reference', 'Description', 'Amount'];
        $data = $bankPayments->map(function ($bankPayment) {
            return [
                $bankPayment->branch->name,
                $bankPayment->bank->bank_name,
                $bankPayment->gl_account->name,
                $bankPayment->ref_no,
                $bankPayment->description,
                $bankPayment->amount,
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'bank_payments_report.csv');
    }
}
