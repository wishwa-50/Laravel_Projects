<?php

namespace App\Http\Controllers;

use App\Http\Controllers\BankLogController;
use App\Http\Controllers\CapitalBalanceController;
use App\Models\Customer;
use App\Models\CustomerLoan;
use App\Models\CustomerPayments;
use App\Models\Installments;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index(Store $session)
    {
        // dd($session);
        $branchId = session('branch_id');
        $pending_loan_amount = CustomerLoan::where('branch_id', $branchId)
            ->where('loan_status', 'pending')
            ->sum('loan_amount');
        $pending_loan_count = CustomerLoan::where('branch_id', $branchId)
            ->where('loan_status', 'pending')
            ->count();

        $active_loan_amount = CustomerLoan::where('branch_id', $branchId)
            ->where('loan_status', 'active')
            ->sum('loan_amount');

        $active_loan_count = CustomerLoan::where('branch_id', $branchId)
            ->where('loan_status', 'active')
            ->count();

        $customers_count = Customer::where('branch_id', $branchId)
            ->count();

        $gross_loan_capital = Installments::sum('capital_balance');

        //this function will get cheques with checque date within this month
        $cheque_payments_value = CustomerPayments::whereHas('customerLoan.customer', function ($query) use ($branchId) {
            $query->where('branch_id', $branchId);
        })
            ->where('payment_type', 'cheque')
            ->whereBetween('cheque_date', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->sum('total_paid_amount');

        //this function will get total panalty balance of the active loans
        $total_panalty_balance = Installments::where('branch_id', $branchId)
            ->where('status', 'active')
            ->sum('panalty_balance');

        $today_due_total = Installments::where('branch_id', $branchId)
            ->where('status', 'active')
            ->where('due_date', Carbon::now()->toDateString())
            ->sum('installment_amount');

        $today_payments_total = Installments::where('branch_id', $branchId)
            ->where('status', 'active')
            ->where('due_date', Carbon::now()->toDateString())
            ->sum('paid_total');

        //today due balance equals to today due total - today payments total
        $today_due_balance = $today_due_total - $today_payments_total;

        // Fetch installments due today with necessary relationships to find the collector (officer)
        $installments = Installments::with(['customerLoan.center.route'])
            ->where('branch_id', $branchId)
            ->where('status', 'active')
            ->where('due_date', Carbon::now()->toDateString())
            ->get();

        // Group installments by officer ID (from route)
        $groupedByOfficer = $installments->groupBy(function ($installment) {
            return $installment->customerLoan->center->route->id_officer ?? 'Unassigned';
        });

        $collectors_progress = [];

        foreach ($groupedByOfficer as $officerId => $officerInstallments) {
            // Skip unassigned if necessary, or handle them separately. 
            // Here we treat 'Unassigned' as a group.
            if ($officerId === 'Unassigned') {
                $officerName = 'Unassigned';
            } else {
                // Ideally, we should confirm this user exists, possibly by pre-loading users or caching.
                // For now, we fetch or use a simple lookup if possible. 
                // Since this is inside a loop, it might be N+1 if not careful, but usually number of officers is low.
                // Let's optimize by fetching all officers beforehand if needed, but for simplicity:
                $officer = User::find($officerId);
                $officerName = $officer ? $officer->Full_Name : 'Unknown Officer';
            }

            $installmentCount = $officerInstallments->count();
            $expectedAmount = $officerInstallments->sum('installment_amount');
            $paidAmount = $officerInstallments->sum('paid_total');

            // Count installments that have any payment made
            $paidInstallmentsCount = $officerInstallments->where('paid_total', '>', 0)->count();

            // Calculate percentage
            $paidPercentage = $expectedAmount > 0 ? ($paidAmount / $expectedAmount) * 100 : 0;

            $collectors_progress[] = [
                'collector_name' => $officerName,
                'installment_count' => $installmentCount,
                'expected_amount' => $expectedAmount,
                'paid_amount' => $paidAmount,
                'paid_installments_count' => $paidInstallmentsCount,
                'paid_percentage' => round($paidPercentage, 2),
            ];
        }

        // Output for verification (as per plan)
        // dd($collectors_progress);


        // dd([
        //     'pending_loan_amount' => $pending_loan_amount,
        //     'pending_loan_count' => $pending_loan_count,
        //     'active_loan_count' => $active_loan_count,
        //     'customers_count' => $customers_count,
        //     'gross_loan_capital' => $gross_loan_capital,
        //     'chequepaymentsvalue' => $cheque_payments_value,
        //     'totalpanaltybalance' => $total_panalty_balance,
        //     'today_due_total' => $today_due_total,
        //     'today_payments_total' => $today_payments_total,
        //     'today_due_balance' => $today_due_balance,
        //     'collectors progress' => $collectors_progress,
        // ]);

        return view('home', compact(
            'pending_loan_amount',
            'pending_loan_count',
            'active_loan_amount',
            'active_loan_count',
            'customers_count',
            'gross_loan_capital',
            'cheque_payments_value',
            'total_panalty_balance',
            'today_due_total',
            'today_payments_total',
            'today_due_balance',
            'collectors_progress'
        ));
    }
}
