<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Yajra\DataTables\DataTables;

class ReportTrialBalanceController extends Controller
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
                
                if ($request->date_from && $request->date_to) {
                    $firstDayOfMonth = $request->date_from;
                    $today = $request->date_to;
                } else {
                    $firstDayOfMonth = Carbon::now()->startOfMonth()->format('Y-m-d');
                    $today = Carbon::now()->format('Y-m-d');
                }

                $data = FinanceGlTransaction::with('gl_account', 'branch', 'gl_account.sub_category.main_category')
                    ->join('finance_charts_of_accounts as gl_account', 'gl_account.id', 'finance_gl_transactions.gl_id')
                    ->select(
                        'gl_account.gl_code',
                        'gl_account.name',
                        DB::raw("SUM(CASE WHEN transaction_type = 'DR' AND transaction_date BETWEEN '{$firstDayOfMonth}' AND '{$today}'  THEN transaction_amount ELSE 0 END) as cur_month_debit"),
                        DB::raw("SUM(CASE WHEN transaction_type = 'CR' AND transaction_date BETWEEN '{$firstDayOfMonth}' AND '{$today}'  THEN transaction_amount ELSE 0 END) as cur_month_credit"),
                        DB::raw("SUM(CASE WHEN transaction_type = 'DR' THEN transaction_amount ELSE 0 END) as debit"),
                        DB::raw("SUM(CASE WHEN transaction_type = 'CR' THEN transaction_amount ELSE 0 END) as credit")
                    )
                    ->when($request->branch_id, function ($q) use ($request) {
                        $q->where('branch_id', $request->branch_id);
                    })
                    // ->when($request->date_from, function ($q) use ($request) {
                    //     $q->whereBetween('transaction_date', [$request->date_from, $request->date_to]);
                    // })
                    ->where(function ($q) {
                        $q->where('status', 1);
                        // ->orWhereNull('status');
                    })
                    ->whereNotIn('gl_account.main_category_id', [7])
                    ->groupBy('gl_id', 'gl_account.gl_code', 'gl_account.name')
                    ->orderBy('gl_account.gl_code', 'ASC');

                $grandTotal = FinanceGlTransaction::join('finance_charts_of_accounts as gl_account', 'gl_account.id', 'finance_gl_transactions.gl_id')
                    ->select(
                        DB::raw("SUM(CASE WHEN transaction_type = 'DR' AND transaction_date BETWEEN '{$firstDayOfMonth}' AND '{$today}' THEN transaction_amount ELSE 0 END) as cur_month_total_debit"),
                        DB::raw("SUM(CASE WHEN transaction_type = 'CR' AND transaction_date BETWEEN '{$firstDayOfMonth}' AND '{$today}' THEN transaction_amount ELSE 0 END) as cur_month_total_credit"),
                        DB::raw("SUM(CASE WHEN transaction_type = 'DR' THEN transaction_amount ELSE 0 END) as total_debit"),
                        DB::raw("SUM(CASE WHEN transaction_type = 'CR' THEN transaction_amount ELSE 0 END) as total_credit")
                    )
                    ->when($request->branch_id, function ($q) use ($request) {
                        $q->where('branch_id', $request->branch_id);
                    })
                    // ->when($request->date_from, function ($q) use ($request) {
                    //     $q->whereBetween('transaction_date', [$request->date_from, $request->date_to]);
                    // })
                    ->where(function ($q) {
                        $q->where('status', 1);
                        // ->orWhereNull('status');
                    })
                    ->whereNotIn('gl_account.main_category_id', [7])
                    ->first();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->with([
                        'curMonthDebitGrandTotal' => $grandTotal->cur_month_total_debit,
                        'curMonthCreditGrandTotal' => $grandTotal->cur_month_total_credit,
                        'debitGrandTotal' => $grandTotal->total_debit,
                        'creditGrandTotal' => $grandTotal->total_credit,
                        'grandTotal' => $grandTotal->total_debit - $grandTotal->total_credit,
                    ])
                    ->make(true);
            }
            $branches = Branch::all();
            return view('finance::report_trial_balance', compact('branches'));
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
        try {
            $firstDayOfMonth = Carbon::now()->startOfMonth()->format('Y-m-d');
            $today = Carbon::now()->format('Y-m-d');

            $trialBalances = FinanceGlTransaction::with('gl_account', 'branch', 'gl_account.sub_category.main_category')
                ->join('finance_charts_of_accounts as gl_account', 'gl_account.id', 'finance_gl_transactions.gl_id')
                ->select(
                    'gl_account.gl_code',
                    'gl_account.name',
                    DB::raw("SUM(CASE WHEN transaction_type = 'DR' AND transaction_date BETWEEN '{$firstDayOfMonth}' AND '{$today}'  THEN transaction_amount ELSE 0 END) as cur_month_debit"),
                    DB::raw("SUM(CASE WHEN transaction_type = 'CR' AND transaction_date BETWEEN '{$firstDayOfMonth}' AND '{$today}'  THEN transaction_amount ELSE 0 END) as cur_month_credit"),
                    DB::raw("SUM(CASE WHEN transaction_type = 'DR' THEN transaction_amount ELSE 0 END) as debit"),
                    DB::raw("SUM(CASE WHEN transaction_type = 'CR' THEN transaction_amount ELSE 0 END) as credit")
                )
                ->when($request->branch_id, function ($q) use ($request) {
                    $q->where('branch_id', $request->branch_id);
                })
                // ->when($request->date_from, function ($q) use ($request) {
                //     $q->whereBetween('transaction_date', [$request->date_from, $request->date_to]);
                // })
                ->where(function ($q) {
                    $q->where('status', 1);
                    // ->orWhereNull('status');
                })
                ->groupBy('gl_id')
                ->orderBy('gl_id', 'ASC')
                ->get();

            $headers = ['Ledger Code', 'GL Account', 'Current Month Debit', 'Current Month Credit', 'Balance Including Opening Debit', 'Balance Including Opening Credit', 'Balance'];
            $data = $trialBalances->map(function ($trialBalance) {
                return [
                    $trialBalance->gl_code,
                    $trialBalance->name,
                    $trialBalance->cur_month_debit,
                    $trialBalance->cur_month_credit,
                    $trialBalance->debit,
                    $trialBalance->credit,
                    $trialBalance->debit - $trialBalance->credit,
                ];
            })->toArray();

            return $this->csvExportService->export($headers, $data, 'trial_balance_report.csv');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
