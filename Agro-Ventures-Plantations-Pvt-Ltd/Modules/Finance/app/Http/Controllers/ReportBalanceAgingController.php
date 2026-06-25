<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceCustomer;
use Modules\Finance\app\Models\FinanceSupplier;
use Yajra\DataTables\DataTables;

class ReportBalanceAgingController extends Controller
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
                $now = Carbon::now();
                $intervals = [
                    '0-30' => [$now->copy()->subDays(30)->format('Y-m-d'), $now->format('Y-m-d')],
                    '31-60' => [$now->copy()->subDays(60)->format('Y-m-d'), $now->copy()->subDays(31)->format('Y-m-d')],
                    '61-90' => [$now->copy()->subDays(90)->format('Y-m-d'), $now->copy()->subDays(61)->format('Y-m-d')],
                    'More than 90' => [$now->copy()->subDays(90)->format('Y-m-d'), null]
                ];

                $sup_gl_ids = FinanceSupplier::all();
                // $cus_gl_ids = FinanceCustomer::pluck('gl_id');
                // $gl_ids = $sup_gl_ids->merge($cus_gl_ids)->unique();

                $transactionSummarySubquery = DB::table('finance_goods_received_note_header as fgrn')
                    ->join('finance_suppliers as fs', 'fgrn.supplier_id', '=', 'fs.id')
                    ->select(
                        'fgrn.supplier_id',
                        'fs.name as supplier_name',
                        DB::raw("MAX(fgrn.gl_id) as gl_id"),
                        DB::raw("SUM(CASE WHEN grn_date BETWEEN '{$intervals['0-30'][0]}' AND '{$intervals['0-30'][1]}' THEN total_amount ELSE 0 END) AS `0-30 Days`"),
                        DB::raw("SUM(CASE WHEN grn_date BETWEEN '{$intervals['31-60'][0]}' AND '{$intervals['31-60'][1]}' THEN total_amount ELSE 0 END) AS `31-60 Days`"),
                        DB::raw("SUM(CASE WHEN grn_date BETWEEN '{$intervals['61-90'][0]}' AND '{$intervals['61-90'][1]}' THEN total_amount ELSE 0 END) AS `61-90 Days`"),
                        DB::raw("SUM(CASE WHEN grn_date < '{$intervals['More than 90'][0]}' THEN total_amount ELSE 0 END) AS `More than 90 Days`"),
                    )
                    ->where('is_paid', 0)
                    ->when($request->branch_id, function ($q) use ($request) {
                        $q->where('branch_id', $request->branch_id);
                    })
                    ->when($request->supplier_id, function ($q) use ($request) {
                        $q->where('fgrn.supplier_id', $request->supplier_id);
                    })
                    ->groupBy('fgrn.supplier_id', 'fs.name');
                // ->get();

                $data = DB::table('finance_charts_of_accounts')
                    ->joinSub($transactionSummarySubquery, 'transaction_summaries', function ($join) {
                        $join->on('finance_charts_of_accounts.id', '=', 'transaction_summaries.gl_id');
                    })
                    ->select(
                        'transaction_summaries.supplier_name',
                        'finance_charts_of_accounts.gl_code as gl_code',
                        'finance_charts_of_accounts.name as name',
                        DB::raw('(transaction_summaries.`0-30 Days`) AS `0-30 Days Net`'),
                        DB::raw('(transaction_summaries.`31-60 Days`) AS `31-60 Days Net`'),
                        DB::raw('(transaction_summaries.`61-90 Days`) AS `61-90 Days Net`'),
                        DB::raw('(transaction_summaries.`More than 90 Days`) AS `More than 90 Days Net`')
                    )
                    ->orderBy('finance_charts_of_accounts.id');

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->make(true);
            }
            $branches = Branch::all();
            $suppliers  = FinanceSupplier::all();
            return view('finance::report_balance_aging', compact('branches', 'suppliers'));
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
            $now = Carbon::now();
            $intervals = [
                '0-30' => [$now->copy()->subDays(30)->format('Y-m-d'), $now->format('Y-m-d')],
                '31-60' => [$now->copy()->subDays(60)->format('Y-m-d'), $now->copy()->subDays(31)->format('Y-m-d')],
                '61-90' => [$now->copy()->subDays(90)->format('Y-m-d'), $now->copy()->subDays(61)->format('Y-m-d')],
                'More than 90' => [$now->copy()->subDays(90)->format('Y-m-d'), null]
            ];

            $sup_gl_ids = FinanceSupplier::pluck('gl_id');
            $cus_gl_ids = FinanceCustomer::pluck('gl_id');
            $gl_ids = $sup_gl_ids->merge($cus_gl_ids)->unique();

            $transactionSummarySubquery = DB::table('finance_gl_transactions')
                ->select(
                    'gl_id',
                    DB::raw("SUM(CASE WHEN transaction_type = 'DR' AND transaction_date BETWEEN '{$intervals['0-30'][0]}' AND '{$intervals['0-30'][1]}' THEN transaction_amount ELSE 0 END) AS `0-30 Days Debit`"),
                    DB::raw("SUM(CASE WHEN transaction_type = 'CR' AND transaction_date BETWEEN '{$intervals['0-30'][0]}' AND '{$intervals['0-30'][1]}' THEN transaction_amount ELSE 0 END) AS `0-30 Days Credit`"),
                    DB::raw("SUM(CASE WHEN transaction_type = 'DR' AND transaction_date BETWEEN '{$intervals['31-60'][0]}' AND '{$intervals['31-60'][1]}' THEN transaction_amount ELSE 0 END) AS `31-60 Days Debit`"),
                    DB::raw("SUM(CASE WHEN transaction_type = 'CR' AND transaction_date BETWEEN '{$intervals['31-60'][0]}' AND '{$intervals['31-60'][1]}' THEN transaction_amount ELSE 0 END) AS `31-60 Days Credit`"),
                    DB::raw("SUM(CASE WHEN transaction_type = 'DR' AND transaction_date BETWEEN '{$intervals['61-90'][0]}' AND '{$intervals['61-90'][1]}' THEN transaction_amount ELSE 0 END) AS `61-90 Days Debit`"),
                    DB::raw("SUM(CASE WHEN transaction_type = 'CR' AND transaction_date BETWEEN '{$intervals['61-90'][0]}' AND '{$intervals['61-90'][1]}' THEN transaction_amount ELSE 0 END) AS `61-90 Days Credit`"),
                    DB::raw("SUM(CASE WHEN transaction_type = 'DR' AND transaction_date < '{$intervals['More than 90'][0]}' THEN transaction_amount ELSE 0 END) AS `More than 90 Days Debit`"),
                    DB::raw("SUM(CASE WHEN transaction_type = 'CR' AND transaction_date < '{$intervals['More than 90'][0]}' THEN transaction_amount ELSE 0 END) AS `More than 90 Days Credit`")
                )
                ->when($request->branch_id, function ($q) use ($request) {
                    $q->where('branch_id', $request->branch_id);
                })
                ->groupBy('gl_id');

            $balanceAgings = DB::table('finance_charts_of_accounts')
                ->joinSub($transactionSummarySubquery, 'transaction_summaries', function ($join) {
                    $join->on('finance_charts_of_accounts.id', '=', 'transaction_summaries.gl_id');
                })
                ->select(
                    'finance_charts_of_accounts.gl_code as gl_code',
                    'finance_charts_of_accounts.name as name',
                    DB::raw('(transaction_summaries.`0-30 Days Debit` - transaction_summaries.`0-30 Days Credit`) AS `a0_30_days_net`'),
                    DB::raw('(transaction_summaries.`31-60 Days Debit` - transaction_summaries.`31-60 Days Credit`) AS `a31_60_days_net`'),
                    DB::raw('(transaction_summaries.`61-90 Days Debit` - transaction_summaries.`61-90 Days Credit`) AS `a61_90_days_net`'),
                    DB::raw('(transaction_summaries.`More than 90 Days Debit` - transaction_summaries.`More than 90 Days Credit`) AS `more_than_90_days_net`')
                )
                ->whereIn('finance_charts_of_accounts.id', $gl_ids)
                ->orderBy('finance_charts_of_accounts.id')
                ->get();

            $headers = ['Ledger Code', 'GL Account', '0-30 Days', '31-60 Days', '61-90 Days', 'More than 90 Days'];
            $data = $balanceAgings->map(function ($balanceAging) {
                return [
                    $balanceAging->gl_code,
                    $balanceAging->name,
                    $balanceAging->a0_30_days_net,
                    $balanceAging->a31_60_days_net,
                    $balanceAging->a61_90_days_net,
                    $balanceAging->more_than_90_days_net,
                ];
            })->toArray();

            return $this->csvExportService->export($headers, $data, 'trial_balance_report.csv');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
