<?php

namespace App\Http\Controllers;

use App\Models\Center;
use App\Models\CompanyBankAccount;
use App\Models\Customer;
use App\Models\CustomerLoan;
use App\Models\CustomerLog;
use App\Models\CustomerPayments;
use App\Models\Group;
use App\Models\Installments;
use App\Models\LoanLogs;
use App\Models\Route;
use App\Services\AccountCenterService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class CustomerPaymentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $branch_id = session('branch_id');

        $routes = Route::where('branch_id', $branch_id)->get();
        $centers = Center::whereIn('route_id', $routes->pluck('id'))->get();
        $groups = Group::whereIn('center_id', $centers->pluck('id'))->get();
        $customers = Customer::where('branch_id', $branch_id)->get();
        $active_loans = CustomerLoan::where('branch_id', $branch_id)->where('loan_status', 'active')->select('loan_no')->distinct()->get();
        $banks = [];

        // Fetch officers from API
        $officers = [];
        try {
            $token = session('auth_token');
            $request = Http::timeout(5);
            $baseUrl = env('ACCOUNT_CENTER_BACKEND_URL');

            if ($token) {
                $request = $request->withHeaders([
                    'Authorization' => 'Bearer ' . $token
                ]);
            }

            $response = $request->get($baseUrl . "/api/microfinance/send-credit-officer-data-by-branch-id/{$branch_id}");
            if ($response->successful()) {
                $officers = $response->json();
            }
        } catch (\Exception $e) {
            // Log error if needed
        }

        return view('pages.CustomerPayments.SingleRepayment', compact('routes', 'centers', 'groups', 'officers', 'customers', 'banks', 'active_loans'));
    }

    /**
     * Get data for Yajra DataTables.
     */
    public function getData(Request $request)
    {
        $branch_id = (int) session('branch_id');
        $today     = date('Y-m-d');

        $query = CustomerLoan::query()
            ->select('id', 'loan_no', 'loan_amount', 'customer_id', 'route_id', 'center_id', 'groups_id', 'branch_id', 'loan_status')
            ->with(['customer:id,customer_code,full_name,first_name,last_name'])
            ->withSum(['installments as today_due' => function ($q) use ($today, $branch_id) {
                $q->where('branch_id', $branch_id)
                    ->where('status', 'pending')
                    ->whereDate('collection_date', $today);
            }], 'total_balance')
            ->withSum(['installments as total_due' => function ($q) use ($branch_id) {
                $q->where('branch_id', $branch_id)
                    ->where('status', 'pending');
            }], 'total_balance')
            ->where('branch_id', $branch_id)
            ->where('loan_status', 'active');


        if ($request->route_id) {
            $query->where('route_id', $request->route_id);
        }
        if ($request->center_id) {
            $query->where('center_id', $request->center_id);
        }
        if ($request->group_id) {
            $query->where('groups_id', $request->group_id); // ✅ fixed
        }
        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }
        if ($request->loan_no) {
            $query->where('loan_no', 'like', '%' . $request->loan_no . '%');
        }

        // ✅ Status filter: use the computed today_due instead of whereHas (faster)
        if ($request->status_filter === 'today') {
            $query->havingRaw('COALESCE(today_due,0) > 0');
        }

        // officer filter - keep it, but this is expensive (see note below)
        if ($request->officer_id) {
            $query->whereHas('route.routeHasOfficers', function ($q) use ($request) {
                $q->where('officer_id', $request->officer_id);
            });
        }

        // ---- Totals (same filters) ----
        $sumQuery = (clone $query)->getQuery(); // keep same where clauses

        $totalPrincipal = (clone $query)->sum('loan_amount');

        // today_due & total_due are withSum aliases, so easiest is sum via subquery result:
        $rowsForTotals = (clone $query)->get(['id', 'loan_amount', 'today_due', 'total_due']);

        $totalTodayDue = $rowsForTotals->sum(function ($r) {
            return (float)($r->today_due ?? 0);
        });
        $totalDue      = $rowsForTotals->sum(function ($r) {
            return (float)($r->total_due ?? 0);
        });


        return DataTables::of($query)
            ->addColumn('member_name', function ($row) {
                return $row->customer
                    ? ($row->customer->full_name ?? ($row->customer->first_name . ' ' . $row->customer->last_name))
                    : '-';
            })
            ->addColumn('cus_number', function ($row) {
                return $row->customer->customer_code ?? '-';
            })
            ->editColumn('loan_amount', fn($row) => number_format($row->loan_amount, 2))
            ->editColumn('today_due', fn($row) => number_format($row->today_due ?? 0, 2))
            ->editColumn('total_due', fn($row) => number_format($row->total_due ?? 0, 2))
            ->addColumn('action', function ($row) {
                return '
            <div class="d-flex gap-1 justify-content-center">
                <button class="btn btn-sm btn-primary btn-payment" data-id="' . $row->id . '" title="Make Payment">Payment</button>
                <a href="' . route('loan.old_view_np', $row->id) . '" class="btn btn-light btn-action-pill btn-sm border shadow-sm fw-bold px-3"><i class="ri-eye-line me-1"></i> View</a>
                <button class="btn btn-sm btn-orange btn-comment" data-id="' . $row->id . '" title="Add/View Comments">Comment</button>
                <button class="btn btn-sm btn-orange btn-loan-log" data-id="' . $row->id . '" title="View Loan Logs">Loan Log</button>
            </div>
        ';
            })
            ->rawColumns(['action'])
            ->with([
                'totals' => [
                    'principal' => (float)$totalPrincipal,
                    'today_due' => (float)$totalTodayDue,
                    'total_due' => (float)$totalDue,
                ]
            ])
            ->make(true);
    }


    /**
     * Display the specified resource (Loan details for payment).
     */
    public function show($id)
    {
        $branch_id = session('branch_id'); // use same style everywhere
        $today = date('Y-m-d');

        $loan = CustomerLoan::with('customer')
            ->where('id', $id)
            ->where('branch_id', $branch_id)
            ->where('loan_status', 'active')
            ->first();

        if (!$loan) {
            return response()->json(['error' => 'Loan not found'], 404);
        }

        // ✅ TODAY installments (you can decide logic)
        // Option A (Recommended): today due OR today collection
        $todayInstallmentQuery = $loan->installments()
            ->where('branch_id', $branch_id)
            ->where(function ($q) use ($today) {
                $q->whereDate('due_date', $today)
                    ->orWhereDate('collection_date', $today);
            })
            ->where('status', 0); // unpaid only (change if your status meaning differs)

        $today_due_total = (float) $todayInstallmentQuery->sum('total_balance');

        // ✅ Total due unpaid (all pending)
        $total_due = (float) $loan->installments()
            ->where('branch_id', $branch_id)
            ->where('status', 0)
            ->sum('total_balance');

        // ✅ Today breakdown (optional but very useful for allocation UI later)
        $today_breakdown = $loan->installments()
            ->where('branch_id', $branch_id)
            ->where(function ($q) use ($today) {
                $q->whereDate('due_date', $today)
                    ->orWhereDate('collection_date', $today);
            })
            ->where('status', 0)
            ->selectRaw('
            IFNULL(SUM(capital_balance),0) as capital,
            IFNULL(SUM(interest_balance),0) as interest,
            IFNULL(SUM(panalty_balance),0) as penalty,
            IFNULL(SUM(addtional_charge_balance),0) as additional,
            IFNULL(SUM(saving_balance),0) as saving,
            IFNULL(SUM(total_balance),0) as total
        ')
            ->first();

        $customerName =
            $loan->customer->name_with_initials
            ?? $loan->customer->full_name
            ?? trim(($loan->customer->first_name ?? '') . ' ' . ($loan->customer->last_name ?? ''));

        return response()->json([
            // basic
            'loan_id'   => $loan->id,
            'loan_no'   => $loan->loan_no,

            'cus_id'    => $loan->customer->id ?? null,
            'cus_no'    => $loan->customer->customer_code ?? ($loan->customer->cus_number ?? ''),
            'cus_name'  => $customerName,

            // amounts from loan table
            'loan_amt'        => number_format((float)$loan->loan_amount, 2, '.', ''),
            'total_loan_amt'  => number_format((float)$loan->total_loan_amount, 2, '.', ''),
            'inst_amt'        => number_format((float)$loan->installment_amount, 2, '.', ''),

            // balances from loan table (use your columns)
            'penalty_balance'       => number_format((float)$loan->panalty_balance, 2, '.', ''),
            'other_charges_balance' => number_format((float)($loan->other_charges_balance ?? 0), 2, '.', ''),
            'additional_balance'    => number_format((float)($loan->additional_charges_balance ?? 0), 2, '.', ''),
            'savings_balance'       => number_format((float)($loan->collectable_savings_balance ?? 0), 2, '.', ''),
            'outstanding'           => number_format((float)$loan->total_loan_balance, 2, '.', ''),

            // due
            'today_due'  => number_format($today_due_total, 2, '.', ''),
            'total_due'  => number_format($total_due, 2, '.', ''),

            // breakdown
            'today_breakdown' => [
                'capital'     => number_format((float)($today_breakdown->capital ?? 0), 2, '.', ''),
                'interest'    => number_format((float)($today_breakdown->interest ?? 0), 2, '.', ''),
                'penalty'     => number_format((float)($today_breakdown->penalty ?? 0), 2, '.', ''),
                'additional'  => number_format((float)($today_breakdown->additional ?? 0), 2, '.', ''),
                'saving'      => number_format((float)($today_breakdown->saving ?? 0), 2, '.', ''),
                'total'       => number_format((float)($today_breakdown->total ?? 0), 2, '.', ''),
            ],

            // default pay amount (you decide)
            'pay_default' => number_format(($today_due_total > 0 ? $today_due_total : $total_due), 2, '.', ''),

            'today' => $today,
        ]);
    }


    /**
     * Handle payment submission.
     */
    public function store(Request $request)
    {
        $branchId = (int) session('branch_id');
        $userId   = (int) (session('user_id') ?? 0); // change to Auth::id() if you use auth
        $now      = Carbon::now();

        // 1) Base validation
        $v = Validator::make($request->all(), [
            'customer_loan_id' => 'required|integer',
            'payment_date'     => 'required|date',
            'payment_method'   => 'required|in:Cash,Bank Transfer,Bank Deposit,Cheque',
            'paid_amount'      => 'required|numeric|min:0.01',

            // optional fields (validated conditionally)
            'company_bank_id'  => 'nullable|integer',
            'slip'             => 'nullable|file|max:5120',

            'cheque_type'      => 'nullable|string',
            'cheque_no'        => 'nullable|string|max:50',
            'cheque_date'      => 'nullable|date',
            'name_on_cheque'   => 'nullable|string|max:150',
        ]);

        // Conditional validation by payment method
        $v->sometimes(['company_bank_id'], 'required|integer', function ($input) {
            return in_array($input->payment_method, ['Bank Transfer', 'Bank Deposit'], true);
        });

        $v->sometimes(['cheque_type', 'cheque_no', 'cheque_date', 'name_on_cheque'], 'required', function ($input) {
            return $input->payment_method === 'Cheque';
        });


        if ($v->fails()) {
            return response()->json([
                'success' => false,
                'message' => $v->errors()->first(),
                'errors'  => $v->errors()
            ], 422);
        }

        $payDate    = Carbon::parse($request->payment_date)->toDateString();
        $paidAmount = (float) $request->paid_amount;
        $payMethod  = (string) $request->payment_method;

        return DB::transaction(function () use ($request, $branchId, $userId, $now, $payDate, $paidAmount, $payMethod) {

            // 2) Lock loan row
            $loan = CustomerLoan::query()
                ->where('id', $request->customer_loan_id)
                ->where('branch_id', $branchId)
                ->where('loan_status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$loan) {
                return response()->json(['success' => false, 'message' => 'Loan not found or inactive'], 404);
            }

            // 3) Interest method check (flat only)
            $interestMethod = strtolower(trim((string)$loan->interest_method));
            switch ($interestMethod) {
                case 'flat_rate':
                case 'flat rate':
                case 'flat':
                    break;
                default:
                    return response()->json([
                        'success' => false,
                        'message' => "Unsupported interest method: {$loan->interest_method}"
                    ], 422);
            }

            // 4) Prepare collected account label
            $repaymentOption  = 'individual payments';
            $collectedAccount = 'cash';

            if (in_array($payMethod, ['Bank Transfer', 'Bank Deposit'], true)) $collectedAccount = 'bank';
            if ($payMethod === 'Cheque') $collectedAccount = 'cheque';



            // 5) File upload (slip / cheque receipt)
            $slipPath = null;
            if ($request->hasFile('slip')) {
                $slipPath = $request->file('slip')->store('payments/slips', 'public');
            }

            // 6) Get pending installments and lock them (IMPORTANT: your status is strings)
            $installments = Installments::query()
                ->where('customer_loan_id', $loan->id)
                ->where('branch_id', $branchId)
                ->where('status', 'pending')
                ->orderBy('due_date')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($installments->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'No pending installments to pay'], 422);
            }

            // 7) Allocation totals
            $paidOther    = 0.0;
            $paidPenalty  = 0.0;
            $paidInterest = 0.0;
            $paidCapital  = 0.0;
            $paidSaving   = 0.0;

            $remaining = $paidAmount;

            $deduct = function (&$remaining, &$balance): float {
                $pay = min($remaining, $balance);
                $remaining -= $pay;
                $balance   -= $pay;
                return $pay;
            };

            foreach ($installments as $ins) {
                if ($remaining <= 0) break;

                // current balances
                $addBal = (float) ($ins->addtional_charge_balance ?? 0);
                $penBal = (float) ($ins->panalty_balance ?? 0);
                $intBal = (float) ($ins->interest_balance ?? 0);
                $capBal = (float) ($ins->capital_balance ?? 0);
                $savBal = (float) ($ins->saving_balance ?? 0);

                $beforeTotal = $addBal + $penBal + $intBal + $capBal + $savBal;

                // ✅ REQUIRED ORDER: Penalty -> Other -> Interest -> Capital -> Saving
                $x = $deduct($remaining, $penBal);
                $paidPenalty  += $x;
                $x = $deduct($remaining, $addBal);
                $paidOther    += $x;
                $x = $deduct($remaining, $intBal);
                $paidInterest += $x;
                $x = $deduct($remaining, $capBal);
                $paidCapital  += $x;
                $x = $deduct($remaining, $savBal);
                $paidSaving   += $x;

                $newTotal = $addBal + $penBal + $intBal + $capBal + $savBal;

                $paidThisInstallment = $beforeTotal - $newTotal;

                // update installment balances
                $ins->addtional_charge_balance = $addBal;
                $ins->panalty_balance          = $penBal;
                $ins->interest_balance         = $intBal;
                $ins->capital_balance          = $capBal;
                $ins->saving_balance           = $savBal;
                $ins->total_balance            = $newTotal;

                $ins->paid_total = (float) ($ins->paid_total ?? 0) + (float) $paidThisInstallment;

                // ✅ keep your status style
                $ins->status = ($newTotal <= 0.00001) ? 'done' : 'pending';

                $ins->save();
            }

            $applied = $paidAmount - $remaining;

            if ($applied <= 0) {
                return response()->json(['success' => false, 'message' => 'Payment not applied'], 422);
            }

            // 8) Recalculate loan balances from pending installments (status string)
            $sum = Installments::query()
                ->where('customer_loan_id', $loan->id)
                ->where('branch_id', $branchId)
                ->where('status', 'pending')
                ->selectRaw('
                IFNULL(SUM(addtional_charge_balance),0) as add_bal,
                IFNULL(SUM(panalty_balance),0) as pen_bal,
                IFNULL(SUM(interest_balance),0) as int_bal,
                IFNULL(SUM(capital_balance),0) as cap_bal,
                IFNULL(SUM(saving_balance),0) as sav_bal,
                IFNULL(SUM(total_balance),0) as total_bal
            ')
                ->first();

            // update loan
            $loan->additional_charges_balance  = (float) ($sum->add_bal ?? 0);
            $loan->panalty_balance             = (float) ($sum->pen_bal ?? 0);
            $loan->interest_balance            = (float) ($sum->int_bal ?? 0);
            $loan->capital_balance             = (float) ($sum->cap_bal ?? 0);
            $loan->collectable_savings_balance = (float) ($sum->sav_bal ?? 0);
            $loan->total_loan_balance          = (float) ($sum->total_bal ?? 0);
            $loan->total_paid_amount           = (float) ($loan->total_paid_amount ?? 0) + $applied;
            // ✅ if fully settled -> mark done
            if ($loan->total_loan_balance <= 0.00001) {
                $loan->total_loan_balance = 0;         // keep clean
                $loan->loan_status = 'done';           // ✅ your requirement
            }

            $loan->save();

            // Sync calculated fields for performance (arrears/due)
            $loan->syncCalculatedFields();





            if ($loan->loan_status === 'done') {
                Installments::query()
                    ->where('customer_loan_id', $loan->id)
                    ->where('branch_id', $branchId)
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'done',
                        'total_balance' => 0
                    ]);
            }


            // 9) payable amount (arrears + today)
            $payable = (float) Installments::query()
                ->where('customer_loan_id', $loan->id)
                ->where('branch_id', $branchId)
                ->where('status', 'pending')
                ->whereDate('due_date', '<=', $payDate)
                ->sum('total_balance');

            if ($payable <= 0) {
                $payable = (float) ($loan->installment_amount ?? 0);
            }

            $paidStatusType = 'normal payment';
            if ($applied + 0.00001 < $payable) $paidStatusType = 'under paid';
            if ($applied - 0.00001 > $payable) $paidStatusType = 'over paid';

            // 10) create customer payment
            $payment = new CustomerPayments();
            $payment->date_time        = $now;
            $payment->repayment_option = $repaymentOption;
            $payment->payment_type     = $payMethod;
            $payment->collected_account = $collectedAccount;

            if ($payMethod === 'Cheque') {
                $payment->cheque_no                 = $request->cheque_no;
                $payment->name_on_the_cheque        = $request->name_on_cheque;
                $payment->cheque_date               = Carbon::parse($request->cheque_date);
                $payment->cheque_type               = $request->cheque_type;
                $payment->cheque_receipt_image_path = $slipPath;
            }

            if (in_array($payMethod, ['Bank Transfer', 'Bank Deposit'], true)) {
                $payment->image_filepath = $slipPath;
            }

            $payment->payble_installment_amount = round($payable, 2);

            $payment->paid_other_charges = round($paidOther, 2);
            $payment->paid_panalty       = round($paidPenalty, 2);
            $payment->paid_interest      = round($paidInterest, 2);
            $payment->paid_capital       = round($paidCapital, 2);

            $payment->paid_for_loan      = round($paidInterest + $paidCapital, 2);
            $payment->paid_for_saving    = round($paidSaving, 2);
            $payment->total_paid_amount  = round($applied, 2);

            $payment->total_othercharges_balance_after = (float) ($sum->add_bal ?? 0);
            $payment->total_panalty_after              = (float) ($sum->pen_bal ?? 0);
            $payment->total_interest_balance_after     = (float) ($sum->int_bal ?? 0);
            $payment->total_capital_balance_after      = (float) ($sum->cap_bal ?? 0);
            $payment->total_pending_balance_after      = (float) ($sum->total_bal ?? 0);

            $payment->paid_status_type         = $paidStatusType;
            $payment->payment_processed_status = 'processed';
            $payment->payment_reversal_status  = 'none';

            // Always send numeric values (avoid NULL DB error)
            $payment->center_id = (int) ($loan->center_id ?? 0);
            $payment->route_id  = (int) ($loan->route_id ?? 0);

            $payment->company_user_id  = $userId;
            $payment->customer_loan_id = $loan->id;

            $payment->normal_paid_amount = ($paidStatusType === 'normal payment') ? round($applied, 2) : 0;
            $payment->over_paid_amount   = ($paidStatusType === 'over paid') ? round(max(0, $applied - $payable), 2) : 0;

            $payment->save();

            // ============================================================
// ✅ IF SAVING AMOUNT PAID -> UPDATE CUSTOMER SAVING ACCOUNT + LOG
// ============================================================
            if ($paidSaving > 0.00001) {

                // Find customer's ACTIVE saving account (change column names if different)
                $savingAcc = \App\Models\CustomerSavingAccount::query()
                    ->where('customer_id', (int)$loan->customer_id)
                    ->where('account_status', 'active')
                    ->lockForUpdate()
                    ->first();

                if (!$savingAcc) {
                    // If you want to allow payment even without saving account, change this to just skip.
                    throw new \Exception("Customer saving account not found or inactive.");
                }

                $currentSavBal = (float) ($savingAcc->balance ?? 0);
                $newSavBal     = $currentSavBal + (float)$paidSaving;

                $savingAcc->balance = $newSavBal;
                $savingAcc->save();

                // Insert saving log
                \App\Models\SavingAccountLog::create([
                    'customer_saving_account_id' => $savingAcc->id,
                    'date_time'   => $now,
                    'type'        => 'deposit',
                    'type_id'     => (string)$payment->id, // link payment id
                    'description' => "Saving deposit via Loan Payment (Receipt #{$payment->id})",
                    'credit'      => round((float)$paidSaving, 2),
                    'debit'       => 0,
                    'balance'     => round($newSavBal, 2),
                    'created_by'  => $userId ?: null,
                ]);
            }

            // ✅ bankAccountId (only for bank methods)
            $bankAccountId = '0';
            if (in_array($payMethod, ['Bank Transfer', 'Bank Deposit'], true)) {
                $bankAccountId = (int) $request->company_bank_id;
            }

            // ✅ Call Double Entries API (if fails -> throw -> DB rollback)
            $desc = "Loan payment ({$payMethod}) - Receipt #{$payment->id}";

            postLoanPaymentDoubleEntries(
                branchId: $branchId,
                loanId: (int)$loan->id,
                customerId: (int)$loan->customer_id,
                amount: (float)$applied,
                penalty: (float)$paidPenalty,
                interest: (float)$paidInterest,
                capital: (float)$paidCapital,
                saving: (float)$paidSaving,
                additional: (float)$paidOther,
                bankAccountId: $bankAccountId,
                description: $desc,
            );


            // 11) create loan log
            $log = new LoanLogs();
            $log->customer_loan_id     = $loan->id;
            $log->date_time            = $now;
            $log->type                 = 'Customer Payment';
            $log->type_id              = $payment->id;
            $log->description          = 'Single repayment payment';
            $log->amount               = round($applied, 2);

            $log->paid_other_charges   = round($paidOther, 2);
            $log->paid_panalty         = round($paidPenalty, 2);
            $log->paid_interest        = round($paidInterest, 2);
            $log->paid_capital         = round($paidCapital, 2);
            $log->paid_saving          = round($paidSaving, 2);
            $log->paid_recovery        = 0;

            $log->other_charge_balance   = (float) ($sum->add_bal ?? 0);
            $log->penalty_balance        = (float) ($sum->pen_bal ?? 0);
            $log->interest_balance       = (float) ($sum->int_bal ?? 0);
            $log->capital_balance        = (float) ($sum->cap_bal ?? 0);
            $log->pending_saving_balance = (float) ($sum->sav_bal ?? 0);
            $log->total_pending_balance  = (float) ($sum->total_bal ?? 0);

            $log->save();

            // 12) ✅ customer log insert
            CustomerLog::log(
                $loan->customer_id,
                'payment',
                $payment->id,
                'Customer payment processed (' . $payMethod . ') - ' . number_format($applied, 2)
            );


            $loanFresh = $loan->fresh(['customer']);
            $accCenterCustomerId = (int)($loanFresh->customer->acc_center_cus_id ?? 0);

            $vars = $this->buildLoanPaymentSmsVars($loanFresh, $payment);

            DB::afterCommit(function () use ($branchId, $accCenterCustomerId, $vars, $payment, $loanFresh) {

                if ($accCenterCustomerId <= 0) {
                    \Log::warning('SMS skipped: acc_center_cus_id missing', [
                        'loan_id'     => (int)($loanFresh->id ?? 0),
                        'customer_id' => (int)($loanFresh->customer_id ?? 0),
                        'payment_id'  => (int)($payment->id ?? 0),
                    ]);
                    return;
                }

                sendTemplateSms(
                    branchId: $branchId,
                    customerId: $accCenterCustomerId,
                    templateName: 'Loan Payment SMS',
                    smsType: 'loan_payment',
                    vars: $vars,
                    meta: [
                        'event'      => 'loan_payment',
                        'payment_id' => (int)$payment->id,
                        'loan_id'    => (int)$loanFresh->id,
                    ]
                );
            });


            return response()->json([
                'success'    => true,
                'message'    => 'Payment processed successfully',
                'payment_id' => $payment->id,

                'paid_total' => round($applied, 2),
                'remaining'  => round($remaining, 2),

                'paid_status_type' => $paidStatusType,

                'breakdown'  => [
                    'other'    => round($paidOther, 2),
                    'penalty'  => round($paidPenalty, 2),
                    'interest' => round($paidInterest, 2),
                    'capital'  => round($paidCapital, 2),
                    'saving'   => round($paidSaving, 2),
                    'total'    => round($applied, 2),
                ],

                'balances_after' => [
                    'additional' => round((float)($sum->add_bal ?? 0), 2),
                    'penalty'    => round((float)($sum->pen_bal ?? 0), 2),
                    'interest'   => round((float)($sum->int_bal ?? 0), 2),
                    'capital'    => round((float)($sum->cap_bal ?? 0), 2),
                    'saving'     => round((float)($sum->sav_bal ?? 0), 2),
                    'total'      => round((float)($sum->total_bal ?? 0), 2),
                ],
            ]);
        });
    }



    public function cashAndBankAccounts()
    {
        $branchId = (int) session('branch_id');

        if ($branchId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Branch not found in session (branch_id).'
            ], 422);
        }

        $baseUrl = rtrim(env('ACCOUNT_CENTER_BACKEND_URL'), '/');
        $url = $baseUrl . "/api/subsystem/{$branchId}/cash-and-bank-accounts";

        try {
            $token = session('auth_token');

            $req = Http::timeout(15)
                ->acceptJson()
                ->withHeaders([
                    'Accept' => 'application/json',
                ]);

            // If Account Center requires auth token (most likely)
            if (!empty($token)) {
                $req = $req->withToken($token);
            }

            $res = $req->get($url);

            // ✅ If backend error, return body for debugging (truncate)
            if (!$res->successful()) {
                $body = $res->body();

                Log::error('Account Center API error', [
                    'url'     => $url,
                    'status'  => $res->status(),
                    'body'    => mb_substr($body, 0, 2000),
                    'branch'  => $branchId,
                    'hasToken' => !empty($token),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Account Center API error',
                    'status'  => $res->status(),
                    'debug'   => mb_substr($body, 0, 700), // ✅ show small body
                    'url'     => $url,                     // ✅ show URL
                ], 502);
            }

            return response()->json([
                'success' => true,
                'data'    => $res->json(),
            ]);
        } catch (\Throwable $e) {

            Log::error('Account Center API exception', [
                'url'     => $url,
                'branch'  => $branchId,
                'hasToken' => !empty(session('auth_token')),
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to reach Account Center API',
                'debug'   => $e->getMessage(),
                'url'     => $url,
            ], 500);
        }
    }


    public function historyIndex()
    {
        $branch_id = (int) session('branch_id');

        // ✅ routes filtered by branch (ONLY if routes table has branch_id)
        $routes = Route::query()
            ->where('branch_id', $branch_id)
            ->select('id', 'route_name')
            ->get();

        // ✅ centers from those routes (NOT using centers.branch_id)
        $centers = Center::query()
            ->whereIn('route_id', $routes->pluck('id'))
            ->select('id', 'center_name', 'route_id')
            ->get();

        // ✅ groups from those centers (NOT using groups.branch_id)
        $groups = Group::query()
            ->whereIn('center_id', $centers->pluck('id'))
            ->select('id', 'group_code', 'center_id')
            ->get();

        // ✅ customers: this table has branch_id (from your schema)
        $customers = Customer::query()
            ->where('branch_id', $branch_id)
            ->select('id', 'customer_code', 'full_name', 'first_name', 'last_name', 'new_nic', 'old_nic')
            ->get();

        // ✅ loans: if customer_loans doesn't have branch_id, filter by customer_ids
        $active_loans = CustomerLoan::query()
            ->whereIn('customer_id', $customers->pluck('id'))
            ->select('id', 'loan_no')
            ->distinct()
            ->get();

        // Officers from API
        $officers = [];
        try {
            $token   = session('auth_token');
            $baseUrl = env('ACCOUNT_CENTER_BACKEND_URL');

            $req = Http::timeout(8);
            if ($token) $req = $req->withToken($token);

            $res = $req->get($baseUrl . "/api/microfinance/send-credit-officer-data-by-branch-id/{$branch_id}");
            if ($res->successful()) $officers = $res->json();
        } catch (\Throwable $e) {
        }

        return view('pages.CustomerPayments.PaymentHistory', compact(
            'routes',
            'centers',
            'groups',
            'customers',
            'active_loans',
            'officers'
        ));
    }


    public function historyData(Request $request)
    {
        $branchId = (int) session('branch_id');

        $dateFrom = $request->date_from ?: date('Y-m-d');
        $dateTo   = $request->date_to   ?: date('Y-m-d');

        $query = CustomerPayments::query()
            ->with([
                'customerLoan:id,loan_no,customer_id,route_id,center_id,groups_id,branch_id',
                'customerLoan.customer:id,customer_code,full_name,first_name,last_name'
            ])
            ->whereHas('customerLoan', fn($q) => $q->where('branch_id', $branchId))
            ->whereDate('date_time', '>=', $dateFrom)
            ->whereDate('date_time', '<=', $dateTo);

        // filters
        if ($request->loan_no) {
            $query->whereHas('customerLoan', fn($q) => $q->where('loan_no', 'like', '%' . $request->loan_no . '%'));
        }
        if ($request->route_id) {
            $query->whereHas('customerLoan', fn($q) => $q->where('route_id', $request->route_id));
        }
        if ($request->center_id) {
            $query->whereHas('customerLoan', fn($q) => $q->where('center_id', $request->center_id));
        }
        if ($request->group_id) {
            $query->whereHas('customerLoan', fn($q) => $q->where('groups_id', $request->group_id));
        }
        if ($request->customer_id) {
            $query->whereHas('customerLoan', fn($q) => $q->where('customer_id', $request->customer_id));
        }
        if ($request->pay_method) {
            $query->where('payment_type', $request->pay_method);
        }

        // totals
        $totalPaid  = (clone $query)->sum('total_paid_amount');
        $totalCount = (clone $query)->count();

        return DataTables::of($query)
            ->addColumn('loan_no', fn($row) => $row->customerLoan->loan_no ?? '-')
            ->addColumn('member', function ($row) {
                $c = $row->customerLoan->customer ?? null;
                if (!$c) return '-';
                return $c->full_name ?? trim(($c->first_name ?? '') . ' ' . ($c->last_name ?? ''));
            })
            ->addColumn('cus_code', fn($row) => $row->customerLoan->customer->customer_code ?? '-')
            ->editColumn('date_time', fn($row) => $row->date_time ? date('Y-m-d H:i', strtotime($row->date_time)) : '-')
            ->editColumn('total_paid_amount', fn($row) => number_format((float)$row->total_paid_amount, 2))

            ->addColumn('pay_type_badge', function ($row) {
                $opt = strtolower(trim((string)($row->repayment_option ?? '')));

                if (str_contains($opt, 'bulk')) {
                    return '<span class="badge bg-primary-subtle text-primary border border-primary-subtle">BULK</span>';
                }
                if (str_contains($opt, 'individual')) {
                    return '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">SINGLE</span>';
                }
                if (str_contains($opt, 'mobile')) {
                    return '<span class="badge bg-success-subtle text-success border border-success-subtle">MOBILE</span>';
                }
                return '<span class="badge bg-dark-subtle text-dark border border-dark-subtle">OTHER</span>';
            })

            ->addColumn('breakdown', function ($row) {
                $p = number_format((float)($row->paid_panalty ?? 0), 2);
                $o = number_format((float)($row->paid_other_charges ?? 0), 2);
                $i = number_format((float)($row->paid_interest ?? 0), 2);
                $c = number_format((float)($row->paid_capital ?? 0), 2);
                $s = number_format((float)($row->paid_for_saving ?? 0), 2);

                return "<div class='small'>
                    <div>Penalty: <b>{$p}</b> | Other: <b>{$o}</b></div>
                    <div>Interest: <b>{$i}</b> | Capital: <b>{$c}</b> | Saving: <b>{$s}</b></div>
                </div>";
            })

            ->addColumn('action', function ($row) {
                $printUrl = route('customer-payments.print', $row->id);
                $undoUrl  = route('customer-payments.undo', $row->id);

                $isReversed = (($row->payment_reversal_status ?? 'none') !== 'none');

                $undoBtn = $isReversed
                    ? '<span class="badge bg-secondary px-3 py-2">Reversed</span>'
                    : '<button type="button" class="btn btn-sm btn-outline-danger btn-undo-payment" data-url="' . $undoUrl . '">
                        <i class="fa fa-undo me-1"></i> Undo
                   </button>';

                return '<div class="d-flex gap-2 justify-content-center">
                        <a href="' . $printUrl . '" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="fa fa-print me-1"></i> Reprint
                        </a>
                        ' . $undoBtn . '
                    </div>';
            })

            // ✅ ONLY THIS ONE
            ->rawColumns(['action', 'breakdown', 'pay_type_badge'])

            ->with([
                'totals' => [
                    'paid_total' => (float)$totalPaid,
                    'count'      => (int)$totalCount,
                ]
            ])
            ->make(true);
    }



    public function historyPrint($id)
    {
        $payment = CustomerPayments::query()
            ->where('id', $id)
            ->with([
                'customerLoan:id,loan_no,loan_amount,total_loan_amount,customer_id',
                'customerLoan.customer:id,customer_code,full_name,first_name,last_name,name_with_initials'
            ])
            ->firstOrFail();

        return view('pages.CustomerPayments.PrintPaymentReceipt', compact('payment'));
    }

    public function undoPayment(Request $request, int $id)
    {

        $branchId = (int) session('branch_id');
        $userId   = (int) (session('user_id') ?? 0);
        $now      = Carbon::now();

        $v = Validator::make($request->all(), [
            'reason' => 'nullable|string|max:255',
        ]);

        if ($v->fails()) {
            return response()->json([
                'success' => false,
                'message' => $v->errors()->first(),
                'errors'  => $v->errors()
            ], 422);
        }

        // --- Account Center Integration ---
        $accountCenterService = new AccountCenterService();
        $companyData = user_data('company');
        $companyId = is_array($companyData) ? (int)($companyData['idCompany'] ?? 0) : 0;

        // 1) Check Approval Process
        $approvalCheck = $accountCenterService->checkApprovalProcess(
            $companyId,
            "PAYMENT UNDO",
            "microfinance"
        );

        $needsApproval = false;
        if (!empty($approvalCheck['success']) && !empty($approvalCheck['approvalProcess'])) {
            $needsApproval = true;
        }
        $skipApproval = (bool) $request->boolean('__skip_approval');

        /**
         * ✅ APPROVAL FLOW (DO NOT UNDO HERE)
         * We only submit approval request to Account Center and return.
         */
        if (!$skipApproval && $needsApproval) {

            // ✅ Fetch minimal context to send correct data to AC
            $payment = CustomerPayments::query()
                ->where('id', $id)
                ->first();

            if (!$payment) {
                return response()->json(['success' => false, 'message' => 'Payment not found'], 404);
            }

            // If already reversed, no approval needed
            if (($payment->payment_reversal_status ?? 'none') === 'reversed') {
                return response()->json(['success' => false, 'message' => 'This payment is already reversed'], 422);
            }

            $loan = CustomerLoan::query()
                ->where('id', (int)$payment->customer_loan_id)
                ->where('branch_id', $branchId)
                ->first();

            if (!$loan) {
                return response()->json(['success' => false, 'message' => 'Loan not found'], 404);
            }

            // Amounts to send to AC
            $paidPenalty  = (float) ($payment->paid_panalty ?? 0);
            $paidOther    = (float) ($payment->paid_other_charges ?? 0);
            $paidInterest = (float) ($payment->paid_interest ?? 0);
            $paidCapital  = (float) ($payment->paid_capital ?? 0);
            $paidSaving   = (float) ($payment->paid_for_saving ?? 0);
            $totalApplied = (float) ($payment->total_paid_amount ?? 0);

            if ($totalApplied <= 0.00001) {
                return response()->json(['success' => false, 'message' => 'Invalid payment amount to undo'], 422);
            }

            $reason = trim((string)($request->reason ?? ''));

            // ✅ Build a clean payload (THIS is what AC should receive)
            $approvalPayload = [
                'companyId'       => $companyId,
                'branchId'        => $branchId,
                'userId'          => $userId,
                'asipiyaSoftware' => 'microfinance',
                'approvalName'    => 'PAYMENT UNDO',

                // ✅ Fix: description was broken in your code
                'description'     => 'Request to undo customer payment (pending approval)',

                // ✅ "data" should contain all the context AC needs
                'data' => [
                    // Identification
                    'action'              => 'PAYMENT_UNDO',
                    'payment_id'          => (int) $payment->id,
                    'customer_loan_id'    => (int) $loan->id,
                    'loan_no'             => (string) ($loan->Loan_No ?? ''),
                    'customer_id'         => (int) ($loan->customer_id ?? 0),

                    // Reason & meta
                    'reason'              => $reason,
                    'requested_by_userId' => $userId,
                    'requested_at'        => $now->toDateTimeString(),
                    'branch_id'           => $branchId,
                    'company_id'          => $companyId,

                    // Payment context
                    'payment_type'        => (string) ($payment->payment_type ?? ''),
                    'company_bank_id'     => (int) ($payment->company_bank_id ?? 0),
                    'receipt_no'          => (string) ($payment->id ?? ''),

                    // Amount breakdown (AC + audit friendly)
                    'total_paid_amount'   => round($totalApplied, 2),
                    'paid_penalty'        => round($paidPenalty, 2),
                    'paid_other_charges'  => round($paidOther, 2),
                    'paid_interest'       => round($paidInterest, 2),
                    'paid_capital'        => round($paidCapital, 2),
                    'paid_saving'         => round($paidSaving, 2),
                ],
            ];

            $response = $accountCenterService->submitApprovalRequest($approvalPayload);

            if (!empty($response['success'])) {
                return response()->json([
                    'success'          => true,
                    'requiresApproval' => true,
                    'message'          => 'Payment undo request sent for approval.',
                    'data'             => $response,
                ]);
            }

            throw new \Exception('Account Center request failed: ' . ($response['message'] ?? 'Unknown error'));
        }
        return DB::transaction(function () use ($id, $branchId, $userId, $now, $request) {
            //                Log::info("hello");
            // 1) Lock payment row
            $payment = CustomerPayments::query()
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return response()->json(['success' => false, 'message' => 'Payment not found'], 404);
            }

            // already reversed?
            if (($payment->payment_reversal_status ?? 'none') === 'reversed') {
                return response()->json(['success' => false, 'message' => 'This payment is already reversed'], 422);
            }

            // 2) Lock loan row
            $loan = CustomerLoan::query()
                ->where('id', (int) $payment->customer_loan_id)
                ->where('branch_id', $branchId)
                ->lockForUpdate()
                ->first();

            if (!$loan) {
                return response()->json(['success' => false, 'message' => 'Loan not found'], 404);
            }

            // 3) Amounts to reverse (from payment row)
            $paidPenalty  = (float) ($payment->paid_panalty ?? 0);
            $paidOther    = (float) ($payment->paid_other_charges ?? 0);
            $paidInterest = (float) ($payment->paid_interest ?? 0);
            $paidCapital  = (float) ($payment->paid_capital ?? 0);
            $paidSaving   = (float) ($payment->paid_for_saving ?? 0);
            $totalApplied = (float) ($payment->total_paid_amount ?? 0);

            if ($totalApplied <= 0.00001) {
                return response()->json(['success' => false, 'message' => 'Invalid payment amount to undo'], 422);
            }

            // 4) Bank Account Id (if you store it in payment table)
            $bankAccountId = 0;

            if (in_array($payment->payment_type, ['Bank Transfer', 'Bank Deposit'], true)) {
                $bankAccountId = (int) ($payment->company_bank_id ?? 0);
            }

            // Cheque crossed -> need bank account too
            if (($payment->payment_type === 'Cheque') && strtolower(trim((string)($payment->cheque_type ?? ''))) === 'crossed') {
                $bankAccountId = (int) ($payment->company_bank_id ?? 0);
            }

            // 5) Restore installments (reverse allocation correctly with CAP)
            $installments = Installments::query()
                ->where('customer_loan_id', $loan->id)
                ->where('branch_id', $branchId)
                ->orderByDesc('due_date')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->get();

            if ($installments->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'Installments not found'], 422);
            }

            $remPenalty  = $paidPenalty;
            $remOther    = $paidOther;
            $remInterest = $paidInterest;
            $remCapital  = $paidCapital;
            $remSaving   = $paidSaving;

            /**
             * Add-back with CAP (room = original_amount - current_balance)
             * This is required to distribute undo correctly per installment.
             */
            $addBackCap = function (&$remain, &$balance, $original): float {
                $remain   = (float) $remain;
                $balance  = (float) $balance;
                $original = (float) ($original ?? 0);

                if ($remain <= 0) return 0.0;

                $room = max(0.0, $original - $balance);
                if ($room <= 0) return 0.0;

                $x = min($remain, $room);
                $balance += $x;
                $remain  -= $x;

                return $x;
            };

            foreach ($installments as $ins) {

                if ($remPenalty <= 0 && $remOther <= 0 && $remInterest <= 0 && $remCapital <= 0 && $remSaving <= 0) {
                    break;
                }

                // Current balances
                $addBal = (float) ($ins->addtional_charge_balance ?? 0);
                $penBal = (float) ($ins->panalty_balance ?? 0);
                $intBal = (float) ($ins->interest_balance ?? 0);
                $capBal = (float) ($ins->capital_balance ?? 0);
                $savBal = (float) ($ins->saving_balance ?? 0);

                $beforeTotal = $addBal + $penBal + $intBal + $capBal + $savBal;

                // ✅ original scheduled amounts (adjust names if your columns differ)
                $origAdd = (float) ($ins->addtional_charge_amount ?? $ins->addtional_charge ?? 0);
                $origPen = (float) ($ins->panalty_amount ?? $ins->panalty ?? 0);
                $origInt = (float) ($ins->interest_amount ?? $ins->interest ?? 0);
                $origCap = (float) ($ins->capital_amount ?? $ins->capital ?? 0);
                $origSav = (float) ($ins->saving_amount ?? $ins->saving ?? 0);

                // reverse order of store allocation:
                // store: Penalty -> Other -> Interest -> Capital -> Saving
                // undo : Saving -> Capital -> Interest -> Other -> Penalty
                $addBackCap($remSaving,   $savBal, $origSav);
                $addBackCap($remCapital,  $capBal, $origCap);
                $addBackCap($remInterest, $intBal, $origInt);
                $addBackCap($remOther,    $addBal, $origAdd);
                $addBackCap($remPenalty,  $penBal, $origPen);

                $newTotal = $addBal + $penBal + $intBal + $capBal + $savBal;

                // Update installment
                $ins->addtional_charge_balance = $addBal;
                $ins->panalty_balance          = $penBal;
                $ins->interest_balance         = $intBal;
                $ins->capital_balance          = $capBal;
                $ins->saving_balance           = $savBal;
                $ins->total_balance            = $newTotal;

                // ✅ reduce paid_total by restored amount
                $restored = $newTotal - $beforeTotal; // positive
                $ins->paid_total = max(0, (float)($ins->paid_total ?? 0) - (float)$restored);

                // status back to pending if total > 0
                $ins->status = ($newTotal > 0.00001) ? 'pending' : 'done';

                $ins->save();
            }

            // Optional debug: if any remaining, your "original amount" columns are missing/mismatched
            if ($remPenalty > 0.00001 || $remOther > 0.00001 || $remInterest > 0.00001 || $remCapital > 0.00001 || $remSaving > 0.00001) {
                \Log::warning('Undo not fully distributed (check original columns)', [
                    'payment_id'   => $payment->id,
                    'remPenalty'   => $remPenalty,
                    'remOther'     => $remOther,
                    'remInterest'  => $remInterest,
                    'remCapital'   => $remCapital,
                    'remSaving'    => $remSaving,
                ]);
            }

            // 6) Recalculate loan balances from pending installments
            $sum = Installments::query()
                ->where('customer_loan_id', $loan->id)
                ->where('branch_id', $branchId)
                ->where('status', 'pending')
                ->selectRaw('
                IFNULL(SUM(addtional_charge_balance),0) as add_bal,
                IFNULL(SUM(panalty_balance),0) as pen_bal,
                IFNULL(SUM(interest_balance),0) as int_bal,
                IFNULL(SUM(capital_balance),0) as cap_bal,
                IFNULL(SUM(saving_balance),0) as sav_bal,
                IFNULL(SUM(total_balance),0) as total_bal
            ')
                ->first();

            $loan->additional_charges_balance  = (float) ($sum->add_bal ?? 0);
            $loan->panalty_balance             = (float) ($sum->pen_bal ?? 0);
            $loan->interest_balance            = (float) ($sum->int_bal ?? 0);
            $loan->capital_balance             = (float) ($sum->cap_bal ?? 0);
            $loan->collectable_savings_balance = (float) ($sum->sav_bal ?? 0);
            $loan->total_loan_balance          = (float) ($sum->total_bal ?? 0);

            // reverse total paid amount
            $loan->total_paid_amount = max(0, (float)($loan->total_paid_amount ?? 0) - $totalApplied);

            // if it was done -> make active again
            if (($loan->loan_status ?? '') === 'done') {
                $loan->loan_status = 'active';
            }

            $loan->save();

            // 7) Update original payment as reversed (ONLY what you asked)
            $reason = trim((string)($request->reason ?? ''));
            $payment->payment_processed_status = 'reversed';
            $payment->payment_reversal_status  = 'reversed';
            $payment->repayment_option         = $reason ? ('reversed-reason - ' . $reason) : 'reversed';
            $payment->save();

            // 8) Create loan log row with negative values
            $undoLog = new LoanLogs();
            $undoLog->customer_loan_id   = $loan->id;
            $undoLog->date_time          = $now;
            $undoLog->type               = 'Payment Undo';
            $undoLog->type_id            = $payment->id;
            $undoLog->description        = 'Payment undo: #' . $payment->id . ($reason ? (' - ' . $reason) : '');
            $undoLog->amount             = round(-1 * $totalApplied, 2);

            $undoLog->paid_other_charges = round(-1 * $paidOther, 2);
            $undoLog->paid_panalty       = round(-1 * $paidPenalty, 2);
            $undoLog->paid_interest      = round(-1 * $paidInterest, 2);
            $undoLog->paid_capital       = round(-1 * $paidCapital, 2);
            $undoLog->paid_saving        = round(-1 * $paidSaving, 2);
            $undoLog->paid_recovery      = 0;

            $undoLog->other_charge_balance   = (float) ($sum->add_bal ?? 0);
            $undoLog->penalty_balance        = (float) ($sum->pen_bal ?? 0);
            $undoLog->interest_balance       = (float) ($sum->int_bal ?? 0);
            $undoLog->capital_balance        = (float) ($sum->cap_bal ?? 0);
            $undoLog->pending_saving_balance = (float) ($sum->sav_bal ?? 0);
            $undoLog->total_pending_balance  = (float) ($sum->total_bal ?? 0);

            $undoLog->save();

            // ============================================================
// ✅ IF THIS PAYMENT INCLUDED SAVING -> DEDUCT FROM SAVING ACCOUNT + LOG
// ============================================================
            if ($paidSaving > 0.00001) {

                $savingAcc = \App\Models\CustomerSavingAccount::query()
                    ->where('customer_id', (int)($loan->customer_id ?? 0))
                    ->where('account_status', 'active')
                    ->lockForUpdate()
                    ->first();

                if (!$savingAcc) {
                    throw new \Exception("Saving account not found or inactive (cannot undo saving deposit).");
                }

                $currentBal = (float)($savingAcc->balance ?? 0);

                // If you allow negative saving balance, remove this check.
                if ($currentBal + 0.00001 < $paidSaving) {
                    throw new \Exception("Insufficient saving balance to undo. Current: {$currentBal}, Undo: {$paidSaving}");
                }

                $newBal = $currentBal - (float)$paidSaving;

                $savingAcc->balance = $newBal;
                $savingAcc->save();

                \App\Models\SavingAccountLog::create([
                    'customer_saving_account_id' => $savingAcc->id,
                    'date_time'   => $now,
                    'type'        => 'withdraw',                 // keep same style
                    'type_id'     => (string)$payment->id,       // link to payment id
                    'description' => "Saving undo via Loan Payment Undo (Receipt #{$payment->id})",
                    'credit'      => 0,
                    'debit'       => round((float)$paidSaving, 2),
                    'balance'     => round((float)$newBal, 2),
                    'created_by'  => $userId ?: null,
                ]);
            }

            // 9) Customer log
            CustomerLog::log(
                $loan->customer_id,
                'payment_undo',
                $payment->id,
                'Customer payment reversed (' . $payment->payment_type . ') - ' . number_format($totalApplied, 2)
            );

            // 10) Call Account Center Double Entries Undo
            // ✅ rule: if value == 0 => no need "-" (so only multiply when > 0)
            $neg = fn($x) => ((float)$x > 0 ? -1 * (float)$x : 0.0);

            $desc = "Loan payment undo ({$payment->payment_type}) - Receipt #{$payment->id}";
            postLoanPaymentUndoDoubleEntries(
                branchId: $branchId,
                loanId: (int)$loan->id,
                customerId: (int)$loan->customer_id,
                amount: (float)$neg($totalApplied),
                penalty: (float)$neg($paidPenalty),
                interest: (float)$neg($paidInterest),
                capital: (float)$neg($paidCapital),
                saving: (float)$neg($paidSaving),
                additional: (float)$neg($paidOther),
                bankAccountId: $bankAccountId ?: 0,
                description: $desc,
            );

            $loanFresh = $loan->fresh(['customer']);
            $accCenterCustomerId = (int)($loanFresh->customer->acc_center_cus_id ?? 0);

            $undoAmount = (float)($totalApplied ?? 0);
            $vars = $this->buildPaymentUndoSmsVars($loanFresh, $payment, $undoAmount);

            DB::afterCommit(function () use ($branchId, $accCenterCustomerId, $vars, $payment, $loanFresh) {

                if ($accCenterCustomerId <= 0) {
                    \Log::warning('Undo SMS skipped: acc_center_cus_id missing', [
                        'loan_id'     => (int)($loanFresh->id ?? 0),
                        'customer_id' => (int)($loanFresh->customer_id ?? 0),
                        'payment_id'  => (int)($payment->id ?? 0),
                    ]);
                    return;
                }

                sendTemplateSms(
                    branchId: $branchId,
                    customerId: $accCenterCustomerId,
                    templateName: 'Payment Reverse SMS',
                    smsType: 'loan_payment_undo',
                    vars: $vars,
                    meta: [
                        'event'      => 'loan_payment_undo',
                        'payment_id' => (int)$payment->id,
                        'loan_id'    => (int)$loanFresh->id,
                    ]
                );
            });
            return response()->json([
                'success'    => true,
                'message'    => 'Payment reversed successfully',
                'payment_id' => $payment->id,
            ]);
        });
    }


    public function bulkIndex()
    {
        $branch_id = session('branch_id');
        Log::info($branch_id);
        $routes = Route::where('branch_id', $branch_id)->get();
        $centers = Center::whereIn('route_id', $routes->pluck('id'))->get();
        $groups = Group::whereIn('center_id', $centers->pluck('id'))->get();
        $customers = Customer::where('branch_id', $branch_id)->get();
        $active_loans = CustomerLoan::where('branch_id', $branch_id)
            ->where('loan_status', 'active')
            ->select('loan_no')
            ->distinct()
            ->get();

        // Officers from API (same as your index)
        $officers = [];
        try {
            $token = session('auth_token');
            $request = Http::timeout(5);
            $baseUrl = env('ACCOUNT_CENTER_BACKEND_URL');

            if ($token) {
                $request = $request->withHeaders(['Authorization' => 'Bearer ' . $token]);
            }

            $response = $request->get($baseUrl . "/api/microfinance/send-credit-officer-data-by-branch-id/{$branch_id}");
            if ($response->successful()) $officers = $response->json();
        } catch (\Throwable $e) {
        }

        return view('pages.CustomerPayments.BulkRepayment', compact(
            'routes',
            'centers',
            'groups',
            'officers',
            'customers',
            'active_loans'
        ));
    }

    /**
     * Bulk table data (serverSide)
     * - includes Amount input column
     * - status Paid/Pending based on "same date + same loan already paid"
     */
    public function bulkData(Request $request)
    {
        $branch_id   = (int) session('branch_id');
        $payDate     = $request->payment_date ?: date('Y-m-d');
        $today       = $payDate; // your “today due” should follow selected payment date

        // Subquery: payments already done for that date (loan wise)
        $paidSub = CustomerPayments::query()
            ->select('customer_loan_id', DB::raw('MAX(id) as last_payment_id'))
            ->whereDate('date_time', $payDate)
            ->where('payment_processed_status', 'processed')
            ->where('payment_reversal_status', 'none')
            ->groupBy('customer_loan_id');

        $query = CustomerLoan::query()
            ->select([
                'customer_loans.id',
                'customer_loans.loan_no',
                'customer_loans.loan_amount',
                'customer_loans.customer_id',
                'customer_loans.route_id',
                'customer_loans.center_id',
                'customer_loans.groups_id',
                'customer_loans.branch_id',
                'customer_loans.loan_status',
                DB::raw('ps.last_payment_id as paid_payment_id')
            ])
            ->leftJoinSub($paidSub, 'ps', function ($j) {
                $j->on('ps.customer_loan_id', '=', 'customer_loans.id');
            })
            ->with(['customer:id,customer_code,full_name,first_name,last_name'])
            ->withSum(['installments as today_due' => function ($q) use ($today, $branch_id) {
                $q->where('branch_id', $branch_id)
                    ->where('status', 'pending')
                    ->whereDate('collection_date', $today);
            }], 'total_balance')
            ->withSum(['installments as total_due' => function ($q) use ($branch_id) {
                $q->where('branch_id', $branch_id)
                    ->where('status', 'pending');
            }], 'total_balance')
            ->where('customer_loans.branch_id', $branch_id)
            ->where('customer_loans.loan_status', 'active');

        // filters (same as your single)
        if ($request->route_id)    $query->where('customer_loans.route_id', $request->route_id);
        if ($request->center_id)   $query->where('customer_loans.center_id', $request->center_id);
        if ($request->group_id)    $query->where('customer_loans.groups_id', $request->group_id);
        if ($request->customer_id) $query->where('customer_loans.customer_id', $request->customer_id);
        if ($request->loan_no)     $query->where('customer_loans.loan_no', 'like', '%' . $request->loan_no . '%');

        // officer filter (same expensive pattern)
        if ($request->officer_id) {
            $query->whereHas('route.routeHasOfficers', function ($q) use ($request) {
                $q->where('officer_id', $request->officer_id);
            });
        }

        // status filter
        // - "today" => only loans that have today_due > 0
        if ($request->status_filter === 'today') {
            $query->havingRaw('COALESCE(today_due,0) > 0');
        }

        // - "paid" / "pending" optional if you want
        if ($request->paid_filter === 'paid') {
            $query->whereNotNull('paid_payment_id');
        }
        if ($request->paid_filter === 'pending') {
            $query->whereNull('paid_payment_id');
        }

        return DataTables::of($query)
            ->addColumn('member_no', fn($row) => $row->customer->customer_code ?? '-')
            ->addColumn('member_name', function ($row) {
                return $row->customer
                    ? ($row->customer->full_name ?? trim(($row->customer->first_name ?? '') . ' ' . ($row->customer->last_name ?? '')))
                    : '-';
            })
            ->addColumn('inst_amt', fn($row) => (float)($row->installment_amount ?? 0))
            ->editColumn('today_due', fn($row) => (float)($row->today_due ?? 0))
            ->editColumn('total_due', fn($row) => (float)($row->total_due ?? 0))

            ->addColumn('amount', function ($row) {
                $loanId = $row->id;

                // ✅ send raw values as attributes for JS
                $todayDue = (float)($row->today_due ?? 0);
                $totalDue = (float)($row->total_due ?? 0);
                $instAmt  = (float)($row->installment_amount ?? 0);

                return '<input type="number" step="0.01"
                class="form-control form-control-sm text-end bulk-amount"
                data-loan-id="' . $loanId . '"
                data-today-due="' . $todayDue . '"
                data-total-due="' . $totalDue . '"
                data-inst-amt="' . $instAmt . '"
                value="0.00" />';
            })

            ->addColumn('status', function ($row) {
                $isPaid = !empty($row->paid_payment_id);
                return $isPaid
                    ? '<span class="badge bg-success px-3 py-2">Paid</span>'
                    : '<span class="badge bg-warning text-dark px-3 py-2">Pending</span>';
            })

            ->rawColumns(['amount', 'status'])
            ->make(true);
    }

    /**
     * Bulk store:
     * request:
     * - payment_date
     * - payment_method (optional, default Cash)
     * - items: [{customer_loan_id, paid_amount}]
     */
    public function bulkStore(Request $request)
    {
        $branchId = (int) session('branch_id');
        $userId   = (int) (session('user_id') ?? 0);
        $now      = Carbon::now();

        $v = Validator::make($request->all(), [
            'payment_date'   => 'required|date',
            'payment_method' => 'nullable|in:Cash,Bank Transfer,Bank Deposit,Cheque',
            'items'          => 'required|array|min:1',
            'items.*.customer_loan_id' => 'required|integer',
            'items.*.paid_amount'      => 'required|numeric|min:0.01',
        ]);

        if ($v->fails()) {
            return response()->json([
                'success' => false,
                'message' => $v->errors()->first(),
                'errors'  => $v->errors()
            ], 422);
        }

        $payDate   = Carbon::parse($request->payment_date)->toDateString();
        $payMethod = $request->payment_method ?: 'Cash';

        $items = collect($request->items)
            ->map(fn($x) => [
                'customer_loan_id' => (int)($x['customer_loan_id'] ?? 0),
                'paid_amount'      => (float)($x['paid_amount'] ?? 0),
            ])
            ->filter(fn($x) => $x['customer_loan_id'] > 0 && $x['paid_amount'] > 0)
            ->values();

        if ($items->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No valid payments found.'], 422);
        }

        $results = [
            'success_count' => 0,
            'fail_count'    => 0,
            'failed'        => [],
            'done'          => [],
        ];

        foreach ($items as $it) {
            try {
                $r = $this->processLoanPaymentCore(
                    loanId: $it['customer_loan_id'],
                    branchId: $branchId,
                    userId: $userId,
                    payDate: $payDate,
                    payMethod: $payMethod,
                    paidAmount: $it['paid_amount'],
                    now: $now,
                    repaymentOption: 'bulk payments', // ✅ identify as bulk
                    companyBankId: 0,
                    slipPath: null,
                    cheque: []
                );

                if (!empty($r['success'])) {
                    $results['success_count']++;
                    $results['done'][] = [
                        'loan_id' => $it['customer_loan_id'],
                        'payment_id' => $r['payment_id'] ?? null,
                        'paid' => $r['paid_total'] ?? 0,
                    ];
                } else {
                    $results['fail_count']++;
                    $results['failed'][] = [
                        'loan_id' => $it['customer_loan_id'],
                        'message' => $r['message'] ?? 'Failed',
                    ];
                }
            } catch (\Throwable $e) {
                $results['fail_count']++;
                $results['failed'][] = [
                    'loan_id' => $it['customer_loan_id'],
                    'message' => $e->getMessage(),
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Bulk payment completed. Success: {$results['success_count']}, Failed: {$results['fail_count']}",
            'result'  => $results
        ]);
    }

    /**
     * ✅ Core payment processor used by bulk.
     * This is basically your store() logic, parameterized.
     * - Includes duplicate protection: if same loan has processed payment on same date => block
     */
    private function processLoanPaymentCore(
        int $loanId,
        int $branchId,
        int $userId,
        string $payDate,
        string $payMethod,
        float $paidAmount,
        Carbon $now,
        string $repaymentOption = 'individual payments',
        int $companyBankId = 0,
        ?string $slipPath = null,
        array $cheque = []
    ): array {

        return DB::transaction(function () use (
            $loanId,
            $branchId,
            $userId,
            $payDate,
            $payMethod,
            $paidAmount,
            $now,
            $repaymentOption,
            $companyBankId,
            $slipPath,
            $cheque
        ) {


            // lock loan
            $loan = CustomerLoan::query()
                ->where('id', $loanId)
                ->where('branch_id', $branchId)
                ->where('loan_status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$loan) return ['success' => false, 'message' => 'Loan not found or inactive'];

            // interest method check (same as you)
            $interestMethod = strtolower(trim((string)$loan->interest_method));
            if (!in_array($interestMethod, ['flat_rate', 'flat rate', 'flat'], true)) {
                return ['success' => false, 'message' => "Unsupported interest method: {$loan->interest_method}"];
            }

            // collected account
            $collectedAccount = 'cash';
            if (in_array($payMethod, ['Bank Transfer', 'Bank Deposit'], true)) $collectedAccount = 'bank';
            if ($payMethod === 'Cheque') $collectedAccount = 'cheque';

            // lock pending installments
            $installments = Installments::query()
                ->where('customer_loan_id', $loan->id)
                ->where('branch_id', $branchId)
                ->where('status', 'pending')
                ->orderBy('due_date')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($installments->isEmpty()) {
                return ['success' => false, 'message' => 'No pending installments to pay'];
            }

            // allocation totals
            $paidOther = $paidPenalty = $paidInterest = $paidCapital = $paidSaving = 0.0;
            $remaining = $paidAmount;

            $deduct = function (&$remaining, &$balance): float {
                $pay = min($remaining, $balance);
                $remaining -= $pay;
                $balance   -= $pay;
                return $pay;
            };

            foreach ($installments as $ins) {
                if ($remaining <= 0) break;

                $addBal = (float) ($ins->addtional_charge_balance ?? 0);
                $penBal = (float) ($ins->panalty_balance ?? 0);
                $intBal = (float) ($ins->interest_balance ?? 0);
                $capBal = (float) ($ins->capital_balance ?? 0);
                $savBal = (float) ($ins->saving_balance ?? 0);

                $beforeTotal = $addBal + $penBal + $intBal + $capBal + $savBal;

                // ✅ order
                $x = $deduct($remaining, $penBal);
                $paidPenalty  += $x;
                $x = $deduct($remaining, $addBal);
                $paidOther    += $x;
                $x = $deduct($remaining, $intBal);
                $paidInterest += $x;
                $x = $deduct($remaining, $capBal);
                $paidCapital  += $x;
                $x = $deduct($remaining, $savBal);
                $paidSaving   += $x;

                $newTotal = $addBal + $penBal + $intBal + $capBal + $savBal;
                $paidThis = $beforeTotal - $newTotal;

                $ins->addtional_charge_balance = $addBal;
                $ins->panalty_balance          = $penBal;
                $ins->interest_balance         = $intBal;
                $ins->capital_balance          = $capBal;
                $ins->saving_balance           = $savBal;
                $ins->total_balance            = $newTotal;

                $ins->paid_total = (float) ($ins->paid_total ?? 0) + (float) $paidThis;
                $ins->status     = ($newTotal <= 0.00001) ? 'done' : 'pending';
                $ins->save();
            }

            $applied = $paidAmount - $remaining;
            if ($applied <= 0) return ['success' => false, 'message' => 'Payment not applied'];

            // recalc loan balances
            $sum = Installments::query()
                ->where('customer_loan_id', $loan->id)
                ->where('branch_id', $branchId)
                ->where('status', 'pending')
                ->selectRaw('
                IFNULL(SUM(addtional_charge_balance),0) as add_bal,
                IFNULL(SUM(panalty_balance),0) as pen_bal,
                IFNULL(SUM(interest_balance),0) as int_bal,
                IFNULL(SUM(capital_balance),0) as cap_bal,
                IFNULL(SUM(saving_balance),0) as sav_bal,
                IFNULL(SUM(total_balance),0) as total_bal
            ')
                ->first();

            $loan->additional_charges_balance  = (float) ($sum->add_bal ?? 0);
            $loan->panalty_balance             = (float) ($sum->pen_bal ?? 0);
            $loan->interest_balance            = (float) ($sum->int_bal ?? 0);
            $loan->capital_balance             = (float) ($sum->cap_bal ?? 0);
            $loan->collectable_savings_balance = (float) ($sum->sav_bal ?? 0);
            $loan->total_loan_balance          = (float) ($sum->total_bal ?? 0);
            $loan->total_paid_amount           = (float) ($loan->total_paid_amount ?? 0) + $applied;

            if ($loan->total_loan_balance <= 0.00001) {
                $loan->total_loan_balance = 0;
                $loan->loan_status = 'done';
            }
            $loan->save();

            if ($loan->loan_status === 'done') {
                Installments::query()
                    ->where('customer_loan_id', $loan->id)
                    ->where('branch_id', $branchId)
                    ->where('status', 'pending')
                    ->update(['status' => 'done', 'total_balance' => 0]);
            }

            // payable
            $payable = (float) Installments::query()
                ->where('customer_loan_id', $loan->id)
                ->where('branch_id', $branchId)
                ->where('status', 'pending')
                ->whereDate('due_date', '<=', $payDate)
                ->sum('total_balance');

            if ($payable <= 0) $payable = (float) ($loan->installment_amount ?? 0);

            $paidStatusType = 'normal payment';
            if ($applied + 0.00001 < $payable) $paidStatusType = 'under paid';
            if ($applied - 0.00001 > $payable) $paidStatusType = 'over paid';

            // create payment row
            $payment = new CustomerPayments();
            $payment->date_time        = $now;
            $payment->repayment_option = $repaymentOption; // ✅ bulk payments
            $payment->payment_type     = $payMethod;
            $payment->collected_account = $collectedAccount;

            // (bulk default is cash, but kept compatible)
            if ($payMethod === 'Cheque') {
                $payment->cheque_no                 = $cheque['cheque_no'] ?? null;
                $payment->name_on_the_cheque        = $cheque['name_on_cheque'] ?? null;
                $payment->cheque_date               = !empty($cheque['cheque_date']) ? Carbon::parse($cheque['cheque_date']) : null;
                $payment->cheque_type               = $cheque['cheque_type'] ?? null;
                $payment->cheque_receipt_image_path = $slipPath;
                $payment->company_bank_id           = (int)($companyBankId ?: 0);
            }

            if (in_array($payMethod, ['Bank Transfer', 'Bank Deposit'], true)) {
                $payment->image_filepath = $slipPath;
                $payment->company_bank_id = (int)($companyBankId ?: 0);
            }

            $payment->payble_installment_amount = round($payable, 2);

            $payment->paid_other_charges = round($paidOther, 2);
            $payment->paid_panalty       = round($paidPenalty, 2);
            $payment->paid_interest      = round($paidInterest, 2);
            $payment->paid_capital       = round($paidCapital, 2);

            $payment->paid_for_loan      = round($paidInterest + $paidCapital, 2);
            $payment->paid_for_saving    = round($paidSaving, 2);
            $payment->total_paid_amount  = round($applied, 2);

            $payment->total_othercharges_balance_after = (float) ($sum->add_bal ?? 0);
            $payment->total_panalty_after              = (float) ($sum->pen_bal ?? 0);
            $payment->total_interest_balance_after     = (float) ($sum->int_bal ?? 0);
            $payment->total_capital_balance_after      = (float) ($sum->cap_bal ?? 0);
            $payment->total_pending_balance_after      = (float) ($sum->total_bal ?? 0);

            $payment->paid_status_type         = $paidStatusType;
            $payment->payment_processed_status = 'processed';
            $payment->payment_reversal_status  = 'none';

            $payment->center_id = (int) ($loan->center_id ?? 0);
            $payment->route_id  = (int) ($loan->route_id ?? 0);
            $payment->company_user_id  = $userId;
            $payment->customer_loan_id = $loan->id;

            $payment->normal_paid_amount = ($paidStatusType === 'normal payment') ? round($applied, 2) : 0;
            $payment->over_paid_amount   = ($paidStatusType === 'over paid') ? round(max(0, $applied - $payable), 2) : 0;

            $payment->save();

            // double entries call (same as you)
            $bankAccountId = '0';
            if (in_array($payMethod, ['Bank Transfer', 'Bank Deposit'], true)) $bankAccountId = (int)$companyBankId;

            $desc = "Loan payment ({$payMethod}) - Receipt #{$payment->id}";

            postLoanPaymentDoubleEntries(
                branchId: $branchId,
                loanId: (int)$loan->id,
                customerId: (int)$loan->customer_id,
                amount: (float)$applied,
                penalty: (float)$paidPenalty,
                interest: (float)$paidInterest,
                capital: (float)$paidCapital,
                saving: (float)$paidSaving,
                additional: (float)$paidOther,
                bankAccountId: $bankAccountId,
                description: $desc,
            );

            // loan log
            $log = new LoanLogs();
            $log->customer_loan_id     = $loan->id;
            $log->date_time            = $now;
            $log->type                 = 'Customer Payment';
            $log->type_id              = $payment->id;
            $log->description          = ($repaymentOption === 'bulk payments') ? 'Bulk repayment payment' : 'Single repayment payment';
            $log->amount               = round($applied, 2);

            $log->paid_other_charges   = round($paidOther, 2);
            $log->paid_panalty         = round($paidPenalty, 2);
            $log->paid_interest        = round($paidInterest, 2);
            $log->paid_capital         = round($paidCapital, 2);
            $log->paid_saving          = round($paidSaving, 2);
            $log->paid_recovery        = 0;

            $log->other_charge_balance   = (float) ($sum->add_bal ?? 0);
            $log->penalty_balance        = (float) ($sum->pen_bal ?? 0);
            $log->interest_balance       = (float) ($sum->int_bal ?? 0);
            $log->capital_balance        = (float) ($sum->cap_bal ?? 0);
            $log->pending_saving_balance = (float) ($sum->sav_bal ?? 0);
            $log->total_pending_balance  = (float) ($sum->total_bal ?? 0);
            $log->save();

            CustomerLog::log(
                $loan->customer_id,
                'payment',
                $payment->id,
                'Customer bulk payment processed (' . $payMethod . ') - ' . number_format($applied, 2)
            );


            $loanFresh = $loan->fresh(['customer']);
            $accCenterCustomerId = (int)($loanFresh->customer->acc_center_cus_id ?? 0);

            $vars = $this->buildLoanPaymentSmsVars($loanFresh, $payment);

            DB::afterCommit(function () use ($branchId, $accCenterCustomerId, $vars, $payment, $loanFresh) {

                if ($accCenterCustomerId <= 0) {
                    \Log::warning('Bulk SMS skipped: acc_center_cus_id missing', [
                        'loan_id'     => (int)($loanFresh->id ?? 0),
                        'customer_id' => (int)($loanFresh->customer_id ?? 0),
                        'payment_id'  => (int)($payment->id ?? 0),
                    ]);
                    return;
                }

                sendTemplateSms(
                    branchId: $branchId,
                    customerId: $accCenterCustomerId,
                    templateName: 'Loan Payment SMS',
                    smsType: 'loan_payment_bulk',
                    vars: $vars,
                    meta: [
                        'event'      => 'loan_payment_bulk',
                        'payment_id' => (int)$payment->id,
                        'loan_id'    => (int)$loanFresh->id,
                    ]
                );
            });

            return [
                'success' => true,
                'payment_id' => $payment->id,
                'paid_total' => round($applied, 2),
                'breakdown' => [
                    'other'    => round($paidOther, 2),
                    'penalty'  => round($paidPenalty, 2),
                    'interest' => round($paidInterest, 2),
                    'capital'  => round($paidCapital, 2),
                    'saving'   => round($paidSaving, 2),
                    'total'    => round($applied, 2),
                ]
            ];
        });
    }






    private function buildLoanPaymentSmsVars(\App\Models\CustomerLoan $loan, \App\Models\CustomerPayments $payment): array
    {
        $cus = $loan->customer;

        $memberNo   = $cus->customer_code ?? $cus->cus_number ?? '';
        $memberName = $cus->name_with_initials
            ?? $cus->full_name
            ?? trim(($cus->first_name ?? '') . ' ' . ($cus->last_name ?? ''));

        // payment date/time
        $payDate = $payment->date_time ? date('Y-m-d', strtotime($payment->date_time)) : date('Y-m-d');

        // Optional: arrears after payment (if you have in loan table)
        $arrearsAfter = $loan->arrears_amount ?? $loan->arrears_balance ?? 0;

        return [
            'Member_No' => $memberNo,
            'Member_Name' => $memberName,
            'Loan_No' => $loan->loan_no ?? $loan->Loan_No ?? '',
            'Payment_Date' => $payDate,
            'Paid_Amount' => number_format((float)$payment->total_paid_amount, 2, '.', ''),
            'Balance_Amount' => number_format((float)$loan->total_loan_balance, 2, '.', ''),
            'Arrears_After_Payment' => number_format((float)$arrearsAfter, 2, '.', ''),
        ];
    }


    private function buildPaymentUndoSmsVars(\App\Models\CustomerLoan $loan, \App\Models\CustomerPayments $payment, float $undoAmount): array
    {
        $cus = $loan->customer;

        $memberNo   = $cus->customer_code ?? $cus->cus_number ?? '';
        $memberName = $cus->name_with_initials
            ?? $cus->full_name
            ?? trim(($cus->first_name ?? '') . ' ' . ($cus->last_name ?? ''));

        $payDate = $payment->date_time ? date('Y-m-d', strtotime($payment->date_time)) : date('Y-m-d');

        return [
            'Member_No' => $memberNo,
            'Member_Name' => $memberName,
            'Loan_No' => $loan->loan_no ?? $loan->Loan_No ?? '',
            'Payment_Date' => $payDate,
            'Undo_Amount' => number_format((float)$undoAmount, 2, '.', ''),
            'Balance_Amount' => number_format((float)$loan->total_loan_balance, 2, '.', ''),
        ];
    }











}
