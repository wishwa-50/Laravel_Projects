<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceMainCategory;
use Modules\Finance\app\Models\FinanceNoteGlAccount;
use Modules\Finance\app\Models\FinanceReportMaster;
use Modules\Finance\app\Models\FinanceSubCategory;
use Yajra\DataTables\DataTables;

class ReportNoteToBSController extends Controller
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
                $filters = $request->filters;
                parse_str($filters, $parsedFilters);
                $dateFrom = $parsedFilters['date_from'] ?? null;
                $dateTo = $parsedFilters['date_to'] ?? null;

                $report = FinanceReportMaster::with('details')->where('report_type', 'Note2BS')->first();
                $noteNumbers = $report->details->pluck('note_no')->toArray();

                $noteCategoryIds = [];
                $noteGlIds = [];
                foreach ($noteNumbers as $noteNo) {
                    $notes = FinanceNoteGlAccount::with('note');
                    $noteCategoryIds[$noteNo] = $notes->whereHas('note', function ($q) use ($noteNo) {
                        $q->where('note_no', $noteNo);
                    })->pluck('category_id')->toArray();
                    $noteGlIds[$noteNo] = FinanceChartOfAccount::whereIn('category_id', $noteCategoryIds[$noteNo])->pluck('id')->toArray();
                }

                $transactions = DB::table('finance_gl_transactions as fgt')
                    ->select(
                        'fcoa.id as gl_id',
                        'fcoa.name as gl_account',
                        'fcoa.gl_code',
                        'fmc.id as main_category_id',
                        'fmc.name as main_category_name',
                        'fsc.id as sub_category_id',
                        'fsc.name as sub_category_name',
                        'fc.id as category_id',
                        'fc.name as category_name',
                        DB::raw("SUM(CASE WHEN fgt.transaction_type = 'DR' AND fgt.transaction_date < '$dateFrom' THEN fgt.transaction_amount ELSE 0 END) AS from_debit_amount"),
                        DB::raw("SUM(CASE WHEN fgt.transaction_type = 'CR' AND fgt.transaction_date < '$dateFrom' THEN fgt.transaction_amount ELSE 0 END) AS from_credit_amount"),
                        DB::raw("SUM(CASE WHEN fgt.transaction_type = 'DR' AND fgt.transaction_date >= '$dateFrom' AND fgt.transaction_date <= '$dateTo' THEN fgt.transaction_amount ELSE 0 END) AS to_debit_amount"),
                        DB::raw("SUM(CASE WHEN fgt.transaction_type = 'CR' AND fgt.transaction_date >= '$dateFrom' AND fgt.transaction_date <= '$dateTo' THEN fgt.transaction_amount ELSE 0 END) AS to_credit_amount")
                    )
                    ->join('finance_charts_of_accounts as fcoa', 'fcoa.id', '=', 'fgt.gl_id')
                    ->join('finance_categories as fc', 'fc.id', '=', 'fcoa.category_id')
                    ->join('finance_sub_categorys as fsc', 'fsc.id', '=', 'fc.sub_category_id')
                    ->join('finance_main_categorys as fmc', 'fmc.id', '=', 'fsc.main_category_id')
                    ->whereNull('fgt.deleted_at')
                    ->where('fgt.status', 1)
                    ->groupBy('fcoa.id');

                $notess = [];
                foreach ($noteGlIds as $noteKey => $glIds) {
                    if (empty($glIds)) {
                        continue;
                    }
                    $newQuery = clone $transactions;
                    $filteredTransactions = $newQuery->whereIn('gl_id', $glIds)->get();
                    $notess[$noteKey] = $filteredTransactions;
                }

                $responseData = [
                    'fromDate' => $dateFrom,
                    'toDate' => $dateTo,
                    'notes' => $notess,
                ];

                return response()->json($responseData);
            }
            $branches = Branch::all();
            $main_categories = FinanceMainCategory::all();
            $sub_categories = FinanceSubCategory::all();
            $categories = FinanceCategory::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            return view('finance::report_note_to_bs', compact('branches', 'main_categories', 'sub_categories', 'categories', 'gls'));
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
}
