<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\Admin\app\Models\Branch;
use Illuminate\Support\Facades\Auth;
use Modules\GroupLoan\app\Models\GroupLoanPosPayment;
use Modules\Admin\app\Models\Cashier;
use Modules\Customer\app\Models\Customer;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Admin\app\Models\BankAccount;
use Modules\GroupLoan\app\Models\GroupLoanPayment;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $pending_loans = GroupLoanFacilityDetail::where('facility_status', 'pending')->count();
            $active_loans = GroupLoanFacilityDetail::where('facility_status', 'activated')->count();
            $canceled_loans = GroupLoanFacilityDetail::where('facility_status', 'canceled')->count();
            $matured_loans = GroupLoanFacilityDetail::where('facility_status', 'matured')->count();
            $settled_loans = GroupLoanFacilityDetail::where('facility_status', 'settled')->count();
            $rescheduled_loans = GroupLoanFacilityDetail::where('facility_status', 'rescheduled')->count();

            return view(
                'grouploan::Dashboard.dashboard',
                ['pending_loan' => $pending_loans, 'active_loan' => $active_loans, 'canceled_loan' => $canceled_loans, 'matured_loan' => $matured_loans, 'settled_loans' => $settled_loans, 'rescheduled_loans' => $rescheduled_loans]
            );
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grouploan::create');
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
        return view('grouploan::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('grouploan::edit');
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

    public function getDataDashboard()
    {
        try {
            $authUser = auth()->user()->name;
            if (Auth::user()->hasRole('super_admin')) {
                $branches = Branch::all()->pluck('id');
            } else {
                $branches = Auth::user()->branches()->get()->pluck('id');
            }

            // $day_data = GroupLoanFacilityDetail::whereHas('customer', function ($q) use ($branches) {
            //     $q->whereIn('branch_id', $branches);
            // })->whereDate('grunting_date', Carbon::today())->get();

            // $week_data = GroupLoanFacilityDetail::whereHas('customer', function ($q) use ($branches) {
            //     $q->whereIn('branch_id', $branches);
            // })->whereBetween('grunting_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->get();

            // $month_data = GroupLoanFacilityDetail::whereHas('customer', function ($q) use ($branches) {
            //     $q->whereIn('branch_id', $branches);
            // })->whereBetween('grunting_date', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])->get();

            // $last_month_data = GroupLoanFacilityDetail::whereHas('customer', function ($q) use ($branches) {
            //     $q->whereIn('branch_id', $branches);
            // })->whereBetween('grunting_date', [
            //     Carbon::now()->startOfMonth()->subMonth(),
            //     Carbon::now()->endOfMonth()->subMonth()
            // ])->get();

            $result = [];

            $datasets = [
                'day' => [],
                'week' => [],
                'month' => [],
                'last_month' => [],
            ];

            $allBranches = Branch::whereIn('id', $branches)->get();
            $result = [];

            // foreach ($allBranches as $branch) {
            //     $branchName = $branch->name;

            //     $result[$branchName] = [];

            //     foreach ($datasets as $period => $collection) {
            //         // Filter the collection for the current branch
            //         $filtered = $collection->filter(function ($item) use ($branch) {
            //             return $item->customer && $item->customer->branch_id === $branch->id;
            //         });

            //         $result[$branchName][$period] = [
            //             'facility_count' => $filtered->count(),
            //             'facility_total' => $filtered->sum('facility_amount'),
            //         ];
            //     }
            // }

            return response()->json([
                'result' => $result,
                'authUser' => $authUser,
                'collection' => $this->dashboard_collection_details($branches),
                'customers' =>$this->get_branch_customers($branches),
                'cash_hand_bank' =>$this->get_cash_bank_details()
            ], 200);
        } catch (\Throwable $th) {
            dd($th);
        }
    }


    public function dashboard_collection_details($branches)
{
    try {
        $startOfLastMonth = Carbon::now()->copy()->subMonthNoOverflow()->startOfMonth();
        $endOfLastMonth   = Carbon::now()->copy()->subMonthNoOverflow()->endOfMonth();

        $allBranches = Branch::whereIn('id', $branches)->get();
        $result = [];

        foreach ($allBranches as $branch) {
            $branchId   = $branch->id;
            $branchName = $branch->name;

            // ------------------- APP PAYMENTS -------------------
            
            $day_total_app = GroupLoanPosPayment::whereIn('status', ['pending', 'approved'])
                ->whereHas('facility.customer', fn($q) => $q->where('branch_id', $branchId))
                ->whereDate('date_time', Carbon::today())
                ->sum('amount');

            $week_total_app = GroupLoanPosPayment::whereIn('status', ['pending', 'approved'])
                ->whereHas('facility.customer', fn($q) => $q->where('branch_id', $branchId))
                ->whereBetween('date_time', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                ->sum('amount');

            $month_total_app = GroupLoanPosPayment::whereIn('status', ['pending', 'approved'])
                ->whereHas('facility.customer', fn($q) => $q->where('branch_id', $branchId))
                ->whereBetween('date_time', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                ->sum('amount');

            $last_month_total_app = GroupLoanPosPayment::whereIn('status', ['pending', 'approved'])
                ->whereHas('facility.customer', fn($q) => $q->where('branch_id', $branchId))
                ->whereBetween('date_time', [$startOfLastMonth, $endOfLastMonth])
                ->sum('amount');

            // ------------------- WEB PAYMENTS -------------------

            $day_total_web = GroupLoanPayment::whereHas('facility.customer', fn($q) => $q->where('branch_id', $branchId))
                ->where('data_source', 'web')
                ->whereDate('created_at', Carbon::today())
                ->sum('paid_amount');

            $week_total_web = GroupLoanPayment::whereHas('facility.customer', fn($q) => $q->where('branch_id', $branchId))
                ->where('data_source', 'web')
                ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                ->sum('paid_amount');

            $month_total_web = GroupLoanPayment::whereHas('facility.customer', fn($q) => $q->where('branch_id', $branchId))
                ->where('data_source', 'web')
                ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                ->sum('paid_amount');

            $last_month_total_web = GroupLoanPayment::whereHas('facility.customer', fn($q) => $q->where('branch_id', $branchId))
                ->where('data_source', 'web')
                ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
                ->sum('paid_amount');

            // ------------------- COMBINED TOTALS -------------------
            $result[$branchName] = [
                'day'        => $day_total_app + $day_total_web,
                'week'       => $week_total_app + $week_total_web,
                'month'      => $month_total_app + $month_total_web,
                'last_month' => $last_month_total_app + $last_month_total_web,
            ];
        }

        return $result;
    } catch (\Throwable $th) {
        dd($th);
    }
}


    public function get_branch_customers($branches)
    {
        try {
            $allBranches = Branch::whereIn('id', $branches)->get();
            $result = [];

            foreach ($allBranches as $branch) {
                $branchName = $branch->name;
                $customers = Customer::whereIn('branch_id', [$branch->id])->get();
                $activeLoanCustomers = GroupLoanFacilityDetail::whereIn('facility_status',['activated','matured'])->whereHas('customer', function ($q) use ($branch) {
                    $q->where('branch_id', $branch->id);
                })->get();
                $result[$branchName] = [
                    'total_customers' => $customers->count(),
                    'active_customers' => $customers->where('status','active')->count(),
                ];
            }
            return $result;
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function get_cash_bank_details()
    {
        try {
            $today = Carbon::today();
            $branch_cashiers_gl_ids = Cashier::pluck('gl_id')->toArray();
            $cr_transaction_amount = FinanceGlTransaction::whereIn('gl_id', $branch_cashiers_gl_ids)->where('status',1)->where('transaction_type', 'CR')->sum('transaction_amount');
            $dr_transaction_amount = FinanceGlTransaction::whereIn('gl_id', $branch_cashiers_gl_ids)->where('status',1)->where('transaction_type', 'DR')->sum('transaction_amount');
            $cash_in_hand = $dr_transaction_amount-$cr_transaction_amount;

            $bankBalances = [
                'current' => [],
                'saving' => [],
            ];

            $bankAccounts = BankAccount::select('account_name', 'gl_id', 'account_type')->get();

            foreach ($bankAccounts as $bankAccount) {
                $crAmount = FinanceGlTransaction::where('gl_id', $bankAccount->gl_id)
                    ->where('status', 1)
                    ->where('transaction_type', 'CR')
                    ->sum('transaction_amount');

                $drAmount = FinanceGlTransaction::where('gl_id', $bankAccount->gl_id)
                    ->where('status', 1)
                    ->where('transaction_type', 'DR')
                    ->sum('transaction_amount');

                $balance = $drAmount - $crAmount;

                // Normalize account type (just in case)
                $type = strtolower($bankAccount->account_type);

                // Add to the correct type group
                if (in_array($type, ['current', 'saving'])) {
                    $bankBalances[$type][$bankAccount->account_name] = $balance;
                }
            }

            return [
                'cash_in_hand' => $cash_in_hand,
                'bank_balance' => $bankBalances,
            ];
        }
        catch (\Throwable $th) {
            dd($th);
        }
    }
}
