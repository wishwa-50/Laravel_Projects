<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceMainCategory;
use Modules\Finance\app\Models\FinanceReportMaster;
use Modules\Finance\app\Models\FinanceSubCategory;

class ReportFinanceCashFlowController extends Controller
{
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $filters = $request->filters;
                parse_str($filters, $parsedFilters);
                $dateFrom = $parsedFilters['date_from'] ?? null;
                $dateTo = $parsedFilters['date_to'] ?? null;

                $reportCategories = [
                    'OperationActivitiesCashIn' => 'Operation Activities Cash In',
                    'OperationActivitiesCashOut' => 'Operation Activities Cash Out',
                    'InvestmentActivitiesCashIn' => 'Investment Activities Cash In',
                    'InvestmentActivitiesCashOut' => 'Investment Activities Cash Out',
                    'FinancingActivitiesCashIn' => 'Financing Activities Cash In',
                    'FinancingActivitiesCashOut' => 'Financing Activities Cash Out',
                ];

                $report = FinanceReportMaster::with('details')->where('report_type', 'CashFlow');

                $glIdsByCategory = [];
                foreach ($reportCategories as $key => $category) {
                    $glIdsByCategory[$key] = (clone $report)->where('report_category', $category)->first()?->details->pluck('gl_id')->toArray() ?? [];
                }

                $baseQuery = DB::table('finance_gl_transactions as fgt')
                    ->select(
                        'fgt.gl_id',
                        'fcoa.name as gl_account',
                        'fcoa.gl_code',
                        'fmc.id as main_category_id',
                        'fmc.name as main_category_name',
                        'fsc.id as sub_category_id',
                        'fsc.name as sub_category_name',
                        'fc.id as category_id',
                        'fc.name as category_name',
                        DB::raw("SUM(CASE WHEN fgt.transaction_type = 'DR' THEN fgt.transaction_amount ELSE 0 END) as debit_amount"),
                        DB::raw("SUM(CASE WHEN fgt.transaction_type = 'CR' THEN fgt.transaction_amount ELSE 0 END) as credit_amount")
                    )
                    ->join('finance_charts_of_accounts as fcoa', 'fcoa.id', '=', 'fgt.gl_id')
                    ->join('finance_categories as fc', 'fc.id', '=', 'fcoa.category_id')
                    ->join('finance_sub_categorys as fsc', 'fsc.id', '=', 'fc.sub_category_id')
                    ->join('finance_main_categorys as fmc', 'fmc.id', '=', 'fsc.main_category_id')
                    ->where('fmc.main_category_type_id', 2)
                    ->where('status', 1)
                    ->where('fmc.name', '!=', 'Inter Branch')
                    ->groupBy('fcoa.id', 'fcoa.name', 'fcoa.gl_code', 'fmc.id', 'fmc.name', 'fsc.id', 'fsc.name', 'fc.id', 'fc.name');

                $currentTransactions = (clone $baseQuery)
                    ->when($dateFrom, fn($q) => $q->whereBetween('transaction_date', [$dateFrom, $dateTo]))
                    ->get();

                if ($dateFrom) {
                    $previousTransactions = (clone $baseQuery)
                        ->where('transaction_date', '<', $dateFrom)
                        ->get();
                } else {
                    $previousTransactions = [];
                }

                $filterTransactions = fn($transactions, $glIds) => $transactions->whereIn('gl_id', $glIds);

                $getNetAmount = fn($transactions) => $transactions->sum(fn($item) => $item->debit_amount - $item->credit_amount);

                $response = [
                    'fromDate' => $dateFrom,
                    'toDate' => $dateTo,
                    'totalCashFlow' => 0,
                    'totalPrevCashFlow' => 0,
                ];

                foreach ($glIdsByCategory as $key => $glIds) {
                    $current = $filterTransactions($currentTransactions, $glIds);
                    $previous = $dateFrom ? $filterTransactions($previousTransactions, $glIds) : [];

                    $response[$key] = $glIds ? (count($current) > 0 ? [$current] : []) : [];

                    $isPrev = str_contains($key, 'Prev');
                    $activityType = str_replace(['Activities', 'CashIn', 'CashOut'], '', $key);
                    $totalKey = 'total' . ucfirst($activityType) . 'Activities';

                    if (!isset($response[$totalKey])) $response[$totalKey] = 0;
                    $response[$totalKey] += $getNetAmount($current);

                    if (!isset($response['totalPrevCashFlow'])) $response['totalPrevCashFlow'] = 0;
                    $response['totalPrevCashFlow'] += $dateFrom ? $getNetAmount($previous) : 0;
                }

                $response['totalCashFlow'] =
                    $response['totalOperationActivities'] +
                    $response['totalInvestmentActivities'] +
                    $response['totalFinancingActivities'];

                return response()->json($response);
            }
            $branches = Branch::all();
            $main_categories = FinanceMainCategory::all();
            $sub_categories = FinanceSubCategory::all();
            $categories = FinanceCategory::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            return view('finance::report_cash_flow_statement', compact('branches', 'main_categories', 'sub_categories', 'categories', 'gls'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
