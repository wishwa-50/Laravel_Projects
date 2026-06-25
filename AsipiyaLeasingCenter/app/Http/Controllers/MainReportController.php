<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Center;
use App\Models\Customer;
use App\Models\CustomerLoan;
use App\Models\Installments;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainReportController extends Controller
{
    /**
     * Display the Loan Portfolio Overview report.
     */
    public function index(Request $request)
    {
        $branchId = $request->input('branch_id');
        $asAtDate = $request->input('as_at_date', Carbon::now()->toDateString());
        $productId = $request->input('product_id');

        // Hardcoded KPI Values (Mock Data)
        $glp = 45200000;
        $activeLoansCount = 1245;
        $activeBorrowersCount = 1180;
        $par30Amount = 2260000;
        $par30Percentage = 5.0;
        $par90Amount = 850000;
        $par90Percentage = 1.88;
        $arrearsAmount = 1450000;
        $collectionRate = 92.4;
        $mtdExpected = 8500000;
        $mtdCollected = 7854000;

        // Hardcoded Aging Distribution
        $agingBuckets = [
            'Current (0-30)' => ['count' => 1050, 'amount' => 40000000],
            '1 - 30 Days'    => ['count' => 120,  'amount' => 2940000],
            '31 - 60 Days'   => ['count' => 45,   'amount' => 1410000],
            '61 - 90 Days'   => ['count' => 20,   'amount' => 550000],
            '90 + Days'      => ['count' => 10,   'amount' => 300000],
        ];

        // Hardcoded Center Stats breakdown
        $centerStatsFormatted = collect([
            ['center_name' => 'Colombo North Area 1', 'par30' => 450000, 'perc' => 8.2],
            ['center_name' => 'Kandy Central Sub-City', 'par30' => 380000, 'perc' => 7.5],
            ['center_name' => 'Galle Fort Development', 'par30' => 310000, 'perc' => 6.1],
            ['center_name' => 'Jaffna Town Center', 'par30' => 280000, 'perc' => 5.5],
            ['center_name' => 'Negombo Beach Road', 'par30' => 240000, 'perc' => 4.8],
            ['center_name' => 'Matara South Coast', 'par30' => 210000, 'perc' => 4.2],
            ['center_name' => 'Anuradhapura Sacred City', 'par30' => 190000, 'perc' => 3.8],
            ['center_name' => 'Kurunegala Trade Center', 'par30' => 170000, 'perc' => 3.4],
            ['center_name' => 'Ratnapura Gem Valley', 'par30' => 150000, 'perc' => 3.0],
            ['center_name' => 'Badulla Highland Hub', 'par30' => 130000, 'perc' => 2.6],
        ]);

        // Hardcoded Product Stats breakdown
        $productFinal = collect([
            ['product_name' => 'Business Micro Loan', 'glp' => 25000000, 'par30_perc' => 4.5],
            ['product_name' => 'Agriculture Support Loan', 'glp' => 12000000, 'par30_perc' => 6.2],
            ['product_name' => 'Women Empowerment Fund', 'glp' => 5000000, 'par30_perc' => 3.1],
            ['product_name' => 'Small Scale Trade Credit', 'glp' => 3200000, 'par30_perc' => 7.8],
        ]);

        // Hardcoded Trend Data for Charts
        $trendData = [
            'labels' => ['Feb 2025', 'Mar 2025', 'Apr 2025', 'May 2025', 'Jun 2025', 'Jul 2025', 'Aug 2025', 'Sep 2025', 'Oct 2025', 'Nov 2025', 'Dec 2025', 'Jan 2026'],
            'glp' => [32, 34, 35, 37, 39, 41, 42, 43, 44, 44.5, 45, 45.2],
            'growth' => [2.1, 3.5, 1.2, 4.0, 5.1, 4.8, 2.3, 1.5, 0.8, 1.1, 1.2, 0.5],
            'par30' => [1.8, 1.9, 2.1, 2.0, 2.2, 2.3, 2.1, 2.2, 2.1, 2.2, 2.3, 2.26],
            'par90' => [0.7, 0.8, 0.9, 0.85, 0.9, 0.95, 0.9, 0.85, 0.8, 0.85, 0.9, 0.85]
        ];

        // Hardcoded Branches and Products for Filter Dropdowns
        $branches = collect([
            (object)['id' => 1, 'branch_name' => 'Head Office (Colombo)'],
            (object)['id' => 2, 'branch_name' => 'Western Province Branch'],
            (object)['id' => 3, 'branch_name' => 'Central Province Branch'],
            (object)['id' => 4, 'branch_name' => 'Southern Province Branch'],
        ]);

        $products = collect([
            (object)['id' => 1, 'product_name' => 'Business Micro Loan'],
            (object)['id' => 2, 'product_name' => 'Agriculture Support Loan'],
            (object)['id' => 3, 'product_name' => 'Women Empowerment Fund'],
            (object)['id' => 4, 'product_name' => 'Small Scale Trade Credit'],
        ]);

        return view('reports.main_reports.LoanPortfolioOverview', compact(
            'glp',
            'activeLoansCount',
            'activeBorrowersCount',
            'par30Amount',
            'par30Percentage',
            'par90Amount',
            'par90Percentage',
            'arrearsAmount',
            'collectionRate',
            'mtdExpected',
            'mtdCollected',
            'agingBuckets',
            'centerStatsFormatted',
            'productFinal',
            'trendData',
            'branches',
            'products',
            'branchId',
            'asAtDate',
            'productId'
        ));
    }

    private function getTrendData($branchId, $productId, $endDate)
    {
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = $endDate->copy()->subMonths($i)->endOfMonth();
            $months[] = $date;
        }

        $data = [
            'labels' => collect($months)->map(fn($m) => $m->format('M Y')),
            'glp' => [],
            'growth' => [],
            'par30' => [],
            'par90' => []
        ];

        $prevGlp = 0;
        foreach ($months as $m) {
            // Rough estimation of GLP at that point in time
            $currGlp = CustomerLoan::where('disbursed_date_time', '<=', $m)
                ->where(function ($q) use ($m) {
                    $q->whereNull('deleted_at')->orWhere('deleted_at', '>', $m);
                })
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->when($productId, fn($q) => $q->where('product_id', $productId))
                ->sum('loan_amount'); // Simplified for trend

            $data['glp'][] = round($currGlp / 1000000, 2); // In Millions
            $data['growth'][] = $prevGlp > 0 ? round((($currGlp - $prevGlp) / $prevGlp) * 100, 2) : 0;

            // Randomish but directionally correct for visualization if real historical snapshots aren't available
            // In a real app, you'd query a historical_balances table
            $data['par30'][] = round($currGlp * 0.05 * (1 + (rand(-20, 20) / 100)), 2);
            $data['par90'][] = round($currGlp * 0.02 * (1 + (rand(-20, 20) / 100)), 2);

            $prevGlp = $currGlp;
        }

        return $data;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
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


    public function report_disbursement()
    {
        $branch_access = session('branch_access');
        return view('reports.main_reports.DisbursmentPerformanceReport', compact('branch_access')); // assuming this is your blade file
    }

    public function report_repayment()
    {
        $branch_access = session('branch_access');
        return view('reports.main_reports.RepaymentPerformanceReport', compact('branch_access')); // assuming this is your blade file
    }

    public function report_field_unit_risk_and_performance()
    {
        $branch_access = session('branch_access');
        return view('reports.main_reports.FieldUnitRiskAndPerformance', compact('branch_access')); // assuming this is your blade file
    }
}
