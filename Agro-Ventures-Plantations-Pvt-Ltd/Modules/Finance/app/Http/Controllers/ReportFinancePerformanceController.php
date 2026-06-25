<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceReportMaster;

class ReportFinancePerformanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $filters = $request->filters;
                parse_str($filters, $parsedFilters);
                $firstTransactionDate = FinanceGlTransaction::min('transaction_date') ?? date('Y-m-d');
                $dateFrom = $parsedFilters['date_from'] != "" ? $parsedFilters['date_from'] : $firstTransactionDate;
                $dateTo = $parsedFilters['date_to'] != "" ? $parsedFilters['date_to'] : date('Y-m-d');

                // $report = FinanceReportMaster::with('details')->where('report_type', 'PL');

                // $newQuery = clone $report;
                // $revenuesCategoryIds = $newQuery->where('report_category', 'Revenues')->first()->details->pluck('category_id')->toArray();
                // $newQuery = clone $report;
                // $costOfGoodsSoldCategoryIds = $newQuery->where('report_category', 'Cost Of Goods Sold')->first()->details->pluck('category_id')->toArray();
                // $newQuery = clone $report;
                // $operatingExpensesCategoryIds = $newQuery->where('report_category', 'Operating Expenses')->first()->details->pluck('category_id')->toArray();
                // $newQuery = clone $report;
                // $nonOperatingExpensesCategoryIds = $newQuery->where('report_category', 'Non Operating Expenses')->first()->details->pluck('category_id')->toArray();
                // $newQuery = clone $report;
                // $taxExpenseCategoryIds = $newQuery->where('report_category', 'Tax Expenses')->first()->details->pluck('category_id')->toArray();

                $revenuesCategoryIds = FinanceCategory::whereIn('sub_category_id', [8, 9])->pluck('id')->toArray();
                $costOfGoodsSoldCategoryIds = FinanceCategory::whereIn('sub_category_id', [10])->pluck('id')->toArray();
                $operatingExpensesCategoryIds = FinanceCategory::whereIn('sub_category_id', [11])->pluck('id')->toArray();
                $nonOperatingExpensesCategoryIds = FinanceCategory::whereIn('sub_category_id', [12, 14])->pluck('id')->toArray();
                $taxExpenseCategoryIds = FinanceCategory::whereIn('sub_category_id', [13])->pluck('id')->toArray();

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
                        DB::raw("SUM(CASE WHEN fgt.transaction_type = 'DR' AND fgt.transaction_date < '$dateFrom' THEN fgt.transaction_amount ELSE 0 END) AS from_debit_amount"),
                        DB::raw("SUM(CASE WHEN fgt.transaction_type = 'CR' AND fgt.transaction_date < '$dateFrom' THEN fgt.transaction_amount ELSE 0 END) AS from_credit_amount"),
                        DB::raw("SUM(CASE WHEN fgt.transaction_type = 'DR' AND fgt.transaction_date BETWEEN '$dateFrom' AND '$dateTo' THEN fgt.transaction_amount ELSE 0 END) AS to_debit_amount"),
                        DB::raw("SUM(CASE WHEN fgt.transaction_type = 'CR' AND fgt.transaction_date BETWEEN '$dateFrom' AND '$dateTo' THEN fgt.transaction_amount ELSE 0 END) AS to_credit_amount")
                    )
                    ->join('finance_charts_of_accounts as fcoa', 'fcoa.id', '=', 'fgt.gl_id')
                    ->join('finance_categories as fc', 'fc.id', '=', 'fcoa.category_id')
                    ->join('finance_sub_categorys as fsc', 'fsc.id', '=', 'fc.sub_category_id')
                    ->join('finance_main_categorys as fmc', 'fmc.id', '=', 'fsc.main_category_id')
                    ->when($parsedFilters['branch_id'], function ($q) use ($parsedFilters) {
                        $q->where('fgt.branch_id', $parsedFilters['branch_id']);
                    })
                    ->whereNull('fgt.deleted_at')
                    ->where('fgt.status', 1)
                    ->groupBy('fcoa.id', 'fmc.id', 'fsc.id', 'fc.id', 'fcoa.name', 'fcoa.gl_code', 'fmc.name', 'fsc.name', 'fc.name')
                    ->get();

                $revenues = $transactions->whereIn('category_id', $revenuesCategoryIds); // Revenue (Income)
                $costOfGoodsSold = $transactions->whereIn('category_id', $costOfGoodsSoldCategoryIds); // COGS (Direct Expenses)
                $operatingExpenses = $transactions->whereIn('category_id', $operatingExpensesCategoryIds); // Operating Expenses
                $nonOperatingExpenses = $transactions->whereIn('category_id', $nonOperatingExpensesCategoryIds); // Non-operating Income/Expenses
                $taxExpense = $transactions->whereIn('category_id', $taxExpenseCategoryIds); // Tax Expense

                $fromTotalRevenue = $revenues->sum('from_credit_amount') - $revenues->sum('from_debit_amount');
                $fromTotalCOGS = $costOfGoodsSold->sum('from_debit_amount') - $costOfGoodsSold->sum('from_credit_amount');
                $fromGrossProfit = $fromTotalRevenue - $fromTotalCOGS;

                $toTotalRevenue = $revenues->sum('to_credit_amount') - $revenues->sum('to_debit_amount');
                $toTotalCOGS = $costOfGoodsSold->sum('to_debit_amount') - $costOfGoodsSold->sum('to_credit_amount');
                $toGrossProfit = $toTotalRevenue - $toTotalCOGS;

                $fromTotalOperatingExpenses = $operatingExpenses->sum('from_debit_amount') - $operatingExpenses->sum('from_credit_amount');
                $fromOperatingProfit = $fromGrossProfit - $fromTotalOperatingExpenses;

                $toTotalOperatingExpenses = $operatingExpenses->sum('to_debit_amount') - $operatingExpenses->sum('to_credit_amount');
                $toOperatingProfit = $toGrossProfit - $toTotalOperatingExpenses;

                $fromTotalNonOperatingExpenses = $nonOperatingExpenses->sum('from_debit_amount') - $nonOperatingExpenses->sum('from_credit_amount');
                $toTotalNonOperatingExpenses = $nonOperatingExpenses->sum('to_debit_amount') - $nonOperatingExpenses->sum('to_credit_amount');

                $fromTotalTaxExpense = $taxExpense->sum('from_debit_amount') - $taxExpense->sum('from_credit_amount');
                $toTotalTaxExpense = $taxExpense->sum('to_debit_amount') - $taxExpense->sum('to_credit_amount');

                $fromNetProfit = $fromOperatingProfit - ($fromTotalNonOperatingExpenses + $fromTotalTaxExpense);
                $toNetProfit = $toOperatingProfit - ($toTotalNonOperatingExpenses + $toTotalTaxExpense);

                return response()->json([
                    'fromDate' => $dateFrom,
                    'toDate' => $dateTo,
                    'revenues' => $revenues,
                    'costOfGoodsSold' => $costOfGoodsSold,
                    'operatingExpenses' => $operatingExpenses,
                    'nonOperatingExpenses' => $nonOperatingExpenses,
                    'taxExpense' => $taxExpense,
                    'fromTotalRevenue' => $fromTotalRevenue,
                    'toTotalRevenue' => $toTotalRevenue,
                    'fromTotalCOGS' => $fromTotalCOGS,
                    'toTotalCOGS' => $toTotalCOGS,
                    'fromGrossProfit' => $fromGrossProfit,
                    'toGrossProfit' => $toGrossProfit,
                    'fromTotalOperatingExpenses' => $fromTotalOperatingExpenses,
                    'toTotalOperatingExpenses' => $toTotalOperatingExpenses,
                    'fromOperatingProfit' => $fromOperatingProfit,
                    'toOperatingProfit' => $toOperatingProfit,
                    'fromTotalNonOperatingExpenses' => $fromTotalNonOperatingExpenses,
                    'toTotalNonOperatingExpenses' => $toTotalNonOperatingExpenses,
                    'fromTotalTaxExpense' => $fromTotalTaxExpense,
                    'toTotalTaxExpense' => $toTotalTaxExpense,
                    'fromNetProfit' => $fromNetProfit,
                    'toNetProfit' => $toNetProfit,
                ]);
            }
            $branches = Branch::all();
            return view('finance::report_finance_performance', compact('branches'));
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
