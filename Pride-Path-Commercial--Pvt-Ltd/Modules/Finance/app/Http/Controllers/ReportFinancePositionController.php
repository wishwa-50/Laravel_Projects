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
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceReportMaster;
use Yajra\DataTables\DataTables;

class ReportFinancePositionController extends Controller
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
                $firstTransactionDate = FinanceGlTransaction::min('transaction_date') ?? date('Y-m-d');
                $dateFrom = $parsedFilters['date_from'] != "" ? $parsedFilters['date_from'] : $firstTransactionDate;
                $dateTo = $parsedFilters['date_to'] != "" ? $parsedFilters['date_to'] : date('Y-m-d');

                // $report = FinanceReportMaster::with('details')->where('report_type', 'BS');

                // $newQuery = clone $report;
                // $nonCurrentAssetsCategoryIds = $newQuery->where('report_category', 'Non Current Assets')->first()->details->pluck('category_id')->toArray();
                // $newQuery = clone $report;
                // $currentAssetsCategoryIds = $newQuery->where('report_category', 'Current Assets')->first()->details->pluck('category_id')->toArray();
                // $newQuery = clone $report;
                // $equityCategoryIds = $newQuery->where('report_category', 'Equity')->first()->details->pluck('category_id')->toArray();
                // $newQuery = clone $report;
                // $nonCurrentLiabilitiesCategoryIds = $newQuery->where('report_category', 'Non Current Liabilities')->first()->details->pluck('category_id')->toArray();
                // $newQuery = clone $report;
                // $currentLiabilitiesCategoryIds = $newQuery->where('report_category', 'Current Liabilities')->first()->details->pluck('category_id')->toArray();

                $nonCurrentAssetsCategoryIds = FinanceCategory::where('sub_category_id', 2)->pluck('id')->toArray();
                $currentAssetsCategoryIds = FinanceCategory::where('sub_category_id', 1)->pluck('id')->toArray();
                $equityCategoryIds = FinanceCategory::whereHas('sub_category', fn ($query) => $query->whereIn('main_category_id', [3, 7]))->pluck('id')->toArray();
                $nonCurrentLiabilitiesCategoryIds = FinanceCategory::where('sub_category_id', 4)->pluck('id')->toArray();
                $currentLiabilitiesCategoryIds = FinanceCategory::where('sub_category_id', 3)->pluck('id')->toArray();

                $transactions = DB::table('finance_gl_transactions as fgt')
                    ->select(
                        'fcoa.name as gl_account',
                        'fcoa.gl_code',
                        'fmc.id as main_category_id',
                        'fmc.name as main_category_name',
                        'fsc.id as sub_category_id',
                        'fsc.name as sub_category_name',
                        'fc.id as category_id',
                        'fc.name as category_name',
                        'fgt.transaction_type as transaction_type',
                        DB::raw("SUM(CASE WHEN fgt.transaction_type = 'DR' THEN fgt.transaction_amount ELSE 0 END) as debit_amount"),
                        DB::raw("SUM(CASE WHEN fgt.transaction_type = 'CR' THEN fgt.transaction_amount ELSE 0 END) as credit_amount")
                    )
                    ->join('finance_charts_of_accounts as fcoa', 'fcoa.id', '=', 'fgt.gl_id')
                    ->join('finance_categories as fc', 'fc.id', '=', 'fcoa.category_id')
                    ->join('finance_sub_categorys as fsc', 'fsc.id', '=', 'fc.sub_category_id')
                    ->join('finance_main_categorys as fmc', 'fmc.id', '=', 'fsc.main_category_id')
                    ->when($dateFrom, function ($q) use ($dateFrom, $dateTo) {
                        $q->whereBetween('transaction_date', [$dateFrom, $dateTo]);
                    })
                    ->when($parsedFilters['branch_id'], function ($q) use ($parsedFilters) {
                        $q->where('fgt.branch_id', $parsedFilters['branch_id']);
                    })
                    ->whereIn('fmc.main_category_type_id', [2, 3])
                    ->whereNull('fgt.deleted_at')
                    ->where('status', 1)
                    ->whereNot('fmc.name', 'Inter Branch')
                    ->groupBy('fcoa.id', 'fmc.id', 'fcoa.name', 'fcoa.gl_code', 'fmc.name', 'fsc.id', 'fsc.name', 'fc.id', 'fc.name', 'fgt.transaction_type')
                    ->get();

                $nonCurrentAssets = [];
                $currentAssets = [];
                $equity = [];
                $nonCurrentLiabilities = [];
                $currentLiabilities = [];

                foreach ($nonCurrentAssetsCategoryIds as $id) {
                    $transaction = $transactions->whereIn('category_id', $id);
                    if ($transaction->isNotEmpty()) {
                        $nonCurrentAssets[] = $transaction;
                    }
                }

                foreach ($currentAssetsCategoryIds as $id) {
                    $transaction = $transactions->whereIn('category_id', $id);
                    if ($transaction->isNotEmpty()) {
                        $currentAssets[] = $transaction;
                    }
                }

                foreach ($equityCategoryIds as $id) {
                    $transaction = $transactions->whereIn('category_id', $id);
                    if ($transaction->isNotEmpty()) {
                        $equity[] = $transaction;
                    }
                }

                foreach ($nonCurrentLiabilitiesCategoryIds as $id) {
                    $transaction = $transactions->whereIn('category_id', $id);
                    if ($transaction->isNotEmpty()) {
                        $nonCurrentLiabilities[] = $transaction;
                    }
                }

                foreach ($currentLiabilitiesCategoryIds as $id) {
                    $transaction = $transactions->whereIn('category_id', $id);
                    if ($transaction->isNotEmpty()) {
                        $currentLiabilities[] = $transaction;
                    }
                }

                $ibttransaction = $transactions->whereIn('category_id', 15)->where('transaction_type', 'DR');
                if ($transaction->isNotEmpty()) {
                    $currentAssets[] = $ibttransaction;
                }

                $ibttransaction = $transactions->whereIn('category_id', 15)->where('transaction_type', 'CR');
                if ($transaction->isNotEmpty()) {
                    $currentLiabilities[] = $ibttransaction;
                }

                // Calculate totals
                $totalNonCurrentAssets = $transactions->whereIn('category_id', $nonCurrentAssetsCategoryIds)
                    ->sum(function ($item) {
                        return $item->debit_amount - $item->credit_amount;
                    });
                $totalCurrentAssets = $transactions->whereIn('category_id', $currentAssetsCategoryIds)
                    ->sum(function ($item) {
                        return $item->debit_amount - $item->credit_amount;
                    });

                $totalCurrentAssets += $transactions->whereIn('category_id', 15)
                    ->where('transaction_type', 'DR')
                    ->sum(function ($item) {
                        return $item->debit_amount - $item->credit_amount;
                    });
                $totalAssets = $totalNonCurrentAssets + $totalCurrentAssets;

                $totalEquity = $transactions->whereIn('category_id', $equityCategoryIds)
                    ->sum(function ($item) {
                        return $item->debit_amount - $item->credit_amount;
                    });
                $totalNonCurrentLiabilities = $transactions->whereIn('category_id', $nonCurrentLiabilitiesCategoryIds)
                    ->sum(function ($item) {
                        return $item->debit_amount - $item->credit_amount;
                    });
                $totalCurrentLiabilities = $transactions->whereIn('category_id', $currentLiabilitiesCategoryIds)
                    ->sum(function ($item) {
                        return $item->debit_amount - $item->credit_amount;
                    });

                $totalCurrentLiabilities += $transactions->whereIn('category_id', 15)
                    ->where('transaction_type', 'CR')
                    ->sum(function ($item) {
                        return $item->debit_amount - $item->credit_amount;
                    });
                $totalLiabilities = $totalNonCurrentLiabilities + $totalCurrentLiabilities;

                $balance = $totalAssets + ($totalLiabilities + $totalEquity);

                return response()->json([
                    'nonCurrentAssets' => $nonCurrentAssets,
                    'currentAssets' => $currentAssets,
                    'equity' => $equity,
                    'nonCurrentLiabilities' => $nonCurrentLiabilities,
                    'currentLiabilities' => $currentLiabilities,
                    'totalAssets' => $totalAssets,
                    'totalEquity' => $totalEquity,
                    'totalLiabilities' => $totalLiabilities,
                    'balance' => $balance,
                ]);
            }
            $branches = Branch::all();
            return view('finance::report_finance_position', compact('branches'));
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
