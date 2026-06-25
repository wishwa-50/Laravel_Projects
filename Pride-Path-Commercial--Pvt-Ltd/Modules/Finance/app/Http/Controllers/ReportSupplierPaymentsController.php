<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceSupplier;
use Modules\Finance\app\Models\FinanceSupplierPayment;
use Yajra\DataTables\DataTables;

class ReportSupplierPaymentsController extends Controller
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
        if ($request->ajax()) {
            $data = FinanceSupplierPayment::with('supplier', 'bank', 'branch', 'cheque')
                ->when($request->branch, function ($q) use ($request) {
                    $q->where('branch_id', $request->branch);
                })
                ->when($request->supplier, function ($q) use ($request) {
                    $q->where('supplier_id', $request->supplier);
                })
                ->when($request->bank, function ($q) use ($request) {
                    $q->where('bank_id', $request->bank);
                })
                ->when($request->date_from, function ($q) use ($request) {
                    $q->whereBetween('created_date', [$request->date_from . ' 00:00:00', $request->date_to . ' 23:59:59']);
                });
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('status', function($data) {
                    if ($data->approve_status === 1) {
                        return '<span class="badge bg-success m-1">Approved</span>';
                    } elseif ($data->approve_status === 0) {
                        return '<span class="badge bg-danger m-1">Rejected</span>';
                    } else {
                        return '<span class="badge bg-warning m-1">Pending</span>';
                    }
                })
                ->addColumn('approved_by', function ($data) {
                    if ($data->approve_status === 1) {
                        return $data->approved_user->name ?? '';
                    } elseif ($data->approve_status === 0) {
                        return $data->rejected_user->name ?? '';
                    } else {
                        return '';
                    }
                })
                ->addColumn('approved_date', function ($data) {
                    if ($data->approve_status === 1) {
                        return $data->approved_date;
                    } elseif ($data->approve_status === 0) {
                        return $data->rejected_date;
                    } else {
                        return '';
                    }
                })
                ->rawColumns(['status'])
                ->make(true);
        }
        $banks = Bank::all();
        $suppliers = FinanceSupplier::all();
        $branches = Branch::all();
        return view('finance::report_suplier_payments', compact('branches', 'banks', 'suppliers'));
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
        $supplierPayments = FinanceSupplierPayment::with('supplier', 'bank', 'branch', 'cheque')
            ->when($request->branch, function ($q) use ($request) {
                $q->where('branch_id', $request->branch);
            })
            ->when($request->supplier, function ($q) use ($request) {
                $q->where('supplier_id', $request->supplier);
            })
            ->when($request->bank, function ($q) use ($request) {
                $q->where('bank_id', $request->bank);
            })
            ->when($request->date_from, function ($q) use ($request) {
                $q->whereBetween('created_date', [$request->date_from . ' 00:00:00', $request->date_to . ' 23:59:59']);
            })
            ->get();

        $headers = ['Id', 'Bank', 'Supplier', 'Reference No', 'Description', 'Amount', 'Status', 'Approved / Rejected by', 'Approved / Rejected at'];
        $data = $supplierPayments->map(function ($supplierPayment) {
            if ($supplierPayment->approve_status === 1) {
                $approved_by = $supplierPayment->approved_user->name ?? '';
                $approved_date = $supplierPayment->approved_date ?? '';
                $status = 'Approved';
            } elseif ($supplierPayment->approve_status === 0) {
                $approved_by = $supplierPayment->rejected_user->name ?? '';
                $approved_date = $supplierPayment->rejected_date ?? '';
                $status = 'Rejected';
            } else {
                $approved_by = '';
                $approved_date = '';
                $status = 'Pending';
            }
            return [
                $supplierPayment->id,
                $supplierPayment->bank->bank_name,
                $supplierPayment->supplier->name,
                $supplierPayment->ref_no,
                $supplierPayment->description,
                $supplierPayment->amount,
                $status,
                $approved_by,
                $approved_date,
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'suplier_payments_report.csv');
    }
}
