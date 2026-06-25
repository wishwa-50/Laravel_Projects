<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Yajra\DataTables\DataTables;

class ReportAuditTrialController extends Controller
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
                $data = FinanceGlTransaction::with('gl_account', 'branch', 'gl_account.sub_category.main_category')
                    ->when($request->gl_id, function ($q) use ($request) {
                        $q->where('gl_id', $request->gl_id);
                    })
                    ->when($request->branch_id, function ($q) use ($request) {
                        $q->where('branch_id', $request->branch_id);
                    })
                    ->when($request->date_from, function ($q) use ($request) {
                        $q->whereBetween('transaction_date', [$request->date_from, $request->date_to]);
                    })
                    ->when($request->description, function ($q) use ($request) {
                        $q->where('description', 'like', '%' . $request->description . '%');
                    })
                    // ->whereHas('gl_account.sub_category', function ($q) {
                    //     $q->whereNotIn('main_category_id', [7]);
                    // })
                    ->where('status', 1)
                    ->orderBy('id', 'ASC');

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('gl_code', function ($data) {
                        return $data->gl_account->gl_code ?? '';
                    })
                    ->addColumn('branch', function ($data) {
                        return $data->branch->name ?? '';
                    })
                    ->addColumn('reference_no', function ($data) {
                        return $data->reference_no ?? '';
                    })
                    ->addColumn('gl_account', function ($data) {
                        return $data->gl_account->name ?? '';
                    })
                    ->addColumn('date', function ($data) {
                        return $data->transaction_date ?? '';
                    })
                    ->addColumn('description', function ($data) {
                        return $data->description ?? '';
                    })
                    ->addColumn('credit_amount', function ($data) {
                        return $data->transaction_type == 'CR' ? $data->transaction_amount : 0;
                    })
                    ->addColumn('debit_amount', function ($data) {
                        return $data->transaction_type == 'DR' ? $data->transaction_amount : 0;
                    })
                    ->addColumn('amount', function ($data) {
                        return $data->transaction_type == 'CR' ? '(' . $data->transaction_amount . ')' : $data->transaction_amount ?? '';
                    })
                    // ->with([
                    //     'debitGrandTotal' => $data->where('transaction_type', 'DR')->sum('transaction_amount'),
                    //     'creditGrandTotal' => $data->where('transaction_type', 'CR')->sum('transaction_amount'),
                    // ])
                    ->make(true);
            }
            $branches = Branch::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            return view('finance::report_audit_trial', compact('branches', 'gls'));
        } catch (\Throwable $th) {
            dd($th);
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
    public function store(Request $request)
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

    public function exportCsvAll(Request $request)
    {
        $auditTrails = FinanceGlTransaction::with('gl_account', 'branch', 'gl_account.sub_category.main_category')
            ->when($request->gl_id, function ($q) use ($request) {
                $q->where('gl_id', $request->gl_id);
            })
            ->when($request->branch_id, function ($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            })
            ->when($request->date_from, function ($q) use ($request) {
                $q->whereBetween('transaction_date', [$request->date_from, $request->date_to]);
            })
            ->where('status', 1)
            ->orderBy('id', 'ASC')
            ->get();

        $headers = ['Id', 'Ledger Code', 'Reference No.', 'Branch',  'GL Account', 'Date', 'Debit Amount', 'Credit Amount', 'Amount'];
        $data = $auditTrails->map(function ($auditTrail) {
            return [
                $auditTrail->id,
                $auditTrail->gl_account->gl_code,
                $auditTrail->reference_no,
                $auditTrail->branch->name,
                $auditTrail->gl_account->name,
                $auditTrail->created_at->format('Y-m-d'),
                $auditTrail->transaction_type == 'DR' ? $auditTrail->transaction_amount : 0,
                $auditTrail->transaction_type == 'CR' ? $auditTrail->transaction_amount : 0,
                $auditTrail->transaction_amount,
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'audit_trail_report.csv');
    }
}
