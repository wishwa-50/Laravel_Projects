<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerLoanRequest;
use App\Http\Requests\UpdateCustomerLoanRequest;
use App\Models\AppSettings;
use App\Models\CustomerLoan;
use App\Models\Route;
use App\Models\Product;
use App\Models\Center;
use App\Models\Customer;
use App\Models\Group;
use App\Models\GroupHasCustomer;
use App\Models\Installments;
use App\Models\LoanDocument;
use App\Models\LoanGuarantor;
use App\Models\LoanLogs;
use App\Models\LoanOtherCharges;
use App\Models\DisbursementChargesCategories;
use App\Services\LoanScheduleService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FinanceLeaseExtendsUniversalController extends UniversalApprovalController
{
    protected $loanScheduleService;
    protected $accountCenterService;

    public function __construct(\App\Services\LoanScheduleService $loanScheduleService, \App\Services\AccountCenterService $accountCenterService)
    {
        parent::__construct($accountCenterService, $loanScheduleService);
    }

    /**
     * Display Loan Approval Queue
     */
    public function pending(Request $request)
    {
        $request->merge(['approval_name' => 'Loan Approval']);

        if ($request->ajax()) {
            return parent::pending($request);
        }

        return view('pages.LoanApproval.pending');
    }

    /**
     * Display a listing of the resource.
     */
    /**
     * Display a listing of the resource.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        if ($request->ajax()) {
            $branch_id = session('branch_id');
            $isHeadOffice = session('head_branch') == $branch_id;

            $query = CustomerLoan::with(['customer', 'route']);

            if ($isHeadOffice && $request->filled('branch_id')) {
                $query->where('customer_loans.branch_id', $request->branch_id);
            } elseif (!$isHeadOffice) {
                $query->where('customer_loans.branch_id', $branch_id);
            }

            // Filter by Route
            if ($request->filled('route_id')) {
                $query->where('customer_loans.route_id', $request->route_id);
            }

            // Filter by Customer
            if ($request->filled('customer_id')) {
                $query->where('customer_loans.customer_id', $request->customer_id);
            }

            // Filter by Status
            if ($request->filled('loan_status')) {
                $query->where('customer_loans.loan_status', $request->loan_status);
            } else {
                $query->whereIn('customer_loans.loan_status', ['ACTIVE', 'SETTLED', 'WRITE_OFF']);
            }

            // Filter by Date Range
            if ($request->filled('date_range')) {
                $dates = explode(' to ', $request->date_range);
                if (count($dates) == 2) {
                    $startDate = trim($dates[0]);
                    $endDate = trim($dates[1]);
                    $query->whereBetween('customer_loans.created_date_time', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                }
            }

            $branches = \Illuminate\Support\Facades\Cache::get('all_branches', []);
            $branchMap = collect($branches)->pluck('Name', 'idBranch')->toArray();

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('loan_no', function ($row) {
                    return '<a href="' . route('loan.old_view_np', $row->id) . '" class="text-primary fw-bold">#' . $row->loan_no . '</a>';
                })
                ->addColumn('customer_name', function ($row) {
                    return ($row->customer->first_name ?? '') . ' ' . ($row->customer->last_name ?? '');
                })
                ->addColumn('route_name', function ($row) {
                    return $row->route->route_name ?? '-';
                })
                ->addColumn('branch_name', function ($row) use ($branchMap) {
                    return $branchMap[$row->branch_id] ?? 'Branch: ' . $row->branch_id;
                })
                ->editColumn('loan_amount', function ($row) {
                    return number_format($row->loan_amount, 2);
                })
                ->editColumn('total_balance', function ($row) {
                    return number_format($row->total_balance, 2);
                })
                ->editColumn('loan_status', function ($row) {
                    $status = strtoupper($row->loan_status);
                    $badgeClass = 'bg-secondary';
                    if ($status == 'ACTIVE') $badgeClass = 'bg-success';
                    elseif ($status == 'SETTLED') $badgeClass = 'bg-info';
                    elseif ($status == 'WRITE_OFF') $badgeClass = 'bg-danger';
                    elseif ($status == 'ARREARS') $badgeClass = 'bg-warning text-dark';

                    return '<span class="badge ' . $badgeClass . '">' . $status . '</span>';
                })
                ->editColumn('created_date_time', function ($row) {
                    return $row->created_date_time ? \Carbon\Carbon::parse($row->created_date_time)->format('Y-m-d') : '-';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="d-flex gap-2 justify-content-center">';
                    $btn .= '<a href="' . route('loan.old_view_np', $row->id) . '" class="btn btn-light btn-action-pill btn-sm border shadow-sm fw-bold px-3"><i class="ri-eye-line me-1"></i> View</a>';

                    // Comment Button
                    $btn .= '<button type="button" class="btn btn-warning btn-action-pill btn-sm shadow-sm fw-bold px-3 btn-comment" data-id="' . $row->id . '" data-loan-no="' . $row->loan_no . '"><i class="ri-chat-3-line me-1"></i> Comment</button>';

                    if (strtoupper($row->loan_status) === 'ACTIVE') {
                        // $btn .= '<button type="button" class="btn btn-primary btn-action-pill btn-sm shadow-sm fw-bold px-3 btn-changes" data-id="' . $row->id . '">Changes</button>';

                        // Charge Button
                        $btn .= '<button type="button" class="btn btn-danger btn-action-pill btn-sm shadow-sm fw-bold px-3 btn-charge" data-id="' . $row->id . '" data-loan-no="' . $row->loan_no . '"><i class="ri-money-dollar-circle-line me-1"></i> Charge</button>';
                    }
                    $btn .= '</div>';
                    return $btn;
                })
                ->filterColumn('customer_name', function ($query, $keyword) {
                    $query->whereHas('customer', function ($q) use ($keyword) {
                        $q->whereRaw("CONCAT(first_name, ' ', last_name) like ?", ["%{$keyword}%"]);
                    });
                })
                ->rawColumns(['loan_no', 'loan_status', 'action'])
                ->make(true);
        }

        $isHeadOffice = session('head_branch') == session('branch_id');
        $branches = \Illuminate\Support\Facades\Cache::get('all_branches', []);
        $branchMap = collect($branches)->pluck('Name', 'idBranch')->toArray();

        if ($isHeadOffice) {
            $routes = Route::all();
        } else {
            $routes = Route::where('branch_id', session('branch_id'))->get();
        }

        $disbursementCharges = DisbursementChargesCategories::all();
        return view('pages.Loans.LoanList', compact('routes', 'disbursementCharges', 'branches', 'isHeadOffice', 'branchMap'));
    }

    /**
     * Display a listing of active loans specifically.
     */
    public function activeLoansIndex(\Illuminate\Http\Request $request)
    {
        // Re-use the data fetching from index, but render the new ActiveLoan view.
        if ($request->ajax()) {
            return $this->index($request);
        }

        $isHeadOffice = session('head_branch') == session('branch_id');
        $branches = \Illuminate\Support\Facades\Cache::get('all_branches', []);
        $branchMap = collect($branches)->pluck('Name', 'idBranch')->toArray();

        $branches = [];
        if ($isHeadOffice) {
            $branches = \Illuminate\Support\Facades\Cache::get('all_branches', []);
            $routes = Route::all();
        } else {
            $routes = Route::where('branch_id', session('branch_id'))->get();
        }

        return view('pages.Loans.ActiveLoan', compact('routes', 'branches', 'isHeadOffice', 'branchMap'));
    }

    /*----------------------------------------------------------- 
    New controller method for the new view-loan-fulldetails route
    -----------------------------------------------------------*/
    public function viewLoanFullDetails($id)
    {
        $disbursementCharges = \App\Models\DisbursementChargesCategories::all();
        $loan = \App\Models\CustomerLoan::with([
            'customer.route',
            'customer.group_has_customers.group',
            'product',
            'center',
            'group',
            'route',
            'installments',
            'payments',
            'guarantors.customer',
            'otherCharges'
        ])->where('id', $id)->firstOrFail();

        // --- Top Bar Data ---
        $statusColor = 'primary';
        if ($loan->loan_status == 'ACTIVE') {
            $statusColor = 'success';
        } elseif ($loan->loan_status == 'COMPLETED') {
            $statusColor = 'info';
        } elseif ($loan->loan_status == 'ARREARS') {
            $statusColor = 'danger';
        }

        // Calculate repayment rate
        // Change this According to the correct way
        $repaymentRate = '0%';
        if ($loan->total_loan_amount > 0) {
            $repaymentRate = number_format(($loan->total_paid_amount / $loan->total_loan_amount) * 100, 2) . '%';
        }

        $loanHeader = [
            'number' => $loan->loan_no,
            'repayment_rate' => $repaymentRate,
            'status' => $loan->loan_status,
            'status_color' => $statusColor
        ];

        // --- Top Metrics Row ---
        $metricsTop = [
            ['label' => 'Principal Amount', 'value' => number_format($loan->loan_amount, 2)],
            ['label' => 'Interest Amount', 'value' => number_format($loan->interest_amount, 2)],
            ['label' => 'Total Loan Amount', 'value' => number_format($loan->total_loan_amount, 2)],
            ['label' => 'Savings Payable', 'value' => number_format($loan->saving_amount, 2)],
            ['label' => 'Additional Charges Payable', 'value' => number_format($loan->total_additional_charge, 2)],
            ['label' => 'Penalty Payable', 'value' => number_format($loan->total_panalty_amount, 2)],
            ['label' => 'Total Payable', 'value' => number_format($loan->total_loan_amount + $loan->total_panalty_amount + $loan->total_additional_charge + $loan->saving_amount, 2)],
            ['label' => 'Paid Total Amount', 'value' => number_format($loan->total_paid_amount, 2)],
            ['label' => 'Total Outstanding Portfolio', 'value' => number_format($loan->total_balance, 2)],
            ['label' => 'Maturity Date', 'value' => $loan->approval_end_date_time],
        ];

        // --- Bottom Metrics Row ---
        $metricsBottom = [
            ['label' => 'Additional Charge Balance', 'value' => number_format($loan->additional_charges_balance, 2)],
            ['label' => 'Penalty Balance', 'value' => number_format($loan->panalty_balance, 2)],
            ['label' => 'Capital Balance Gross Loan Portfolio (GLP)', 'value' => number_format($loan->capital_balance, 2)],
            ['label' => 'Interest Balance', 'value' => number_format($loan->interest_balance, 2)],
            ['label' => 'Savings Payable Balance', 'value' => number_format($loan->collectable_savings_balance, 2)],
            ['label' => 'Total Balance', 'value' => number_format($loan->total_balance, 2)],
            ['label' => 'Paid Saving Amount', 'value' => '0.00'], // Need to calculate/fetch
            ['label' => 'Balance in Recovery Account', 'value' => '0.00'],
            ['label' => 'Total Arrears', 'value' => number_format($loan->total_balance, 2)],
        ];

        // --- Product Section Data ---
        $prod = $loan->product;
        $product = [
            'product_code' => $loan->product_code,
            'product_name' => $prod ? $prod->product_name : 'N/A',
            'interest_method' => $loan->interest_method,
            'interest_rate' => $loan->interest_rate . '% ' . $loan->interest_period_type,
            'loan_other_charges' => number_format($loan->other_charges_total, 2),
            'loan_period' => $loan->loan_period . ' ' . $loan->loan_period_type,
            'collection_period' => $loan->collection_duration . ' ' . $loan->collection_period_type . ' - ' . $loan->collection_date_type,
            'penalty_method' => $loan->panelty_method,
            'penalty_rate' => $loan->panelty_rate . '%',
            'saving_account' => $loan->saving_acount_status == 1 ? 'Enabled' : 'Disabled',
            'saving_amount' => $loan->saving_amount . ' ' . $loan->saving_amount_type,
            'saving_collection' => $loan->saving_collection_type,
            'saving_interest' => '0% Per month',
            'saving_interest_calc' => 'Per month',
            'recovery_account' => $loan->recovery_account_status == 1 ? 'Enabled' : 'Disabled',
        ];

        // --- Customer Section Data ---
        $cus = $loan->customer;

        $groupName = 'N/A';
        if ($loan->group) {
            $groupName = $loan->group->group_name ?? $loan->group->id;
        } elseif ($cus->group_has_customers->isNotEmpty()) {
            $groupName = $cus->group_has_customers->first()->group->group_name ?? 'N/A';
        }

        $customer = [
            'id' => $cus->acc_center_cus_id,
            'route' => $loan->route ? $loan->route->route_name : 'N/A',
            'center' => $loan->center ? $loan->center->center_name : 'N/A',
            'group' => $groupName,
            'name' => $cus->name_with_initials,
            'nic' => $cus->new_nic ?? $cus->old_nic,
            'contact' => $cus->contact_no,
            'image' => asset('assets/images/users/user-dummy-img.jpg'),
        ];

        // --- Schedule Table Data ---
        $scheduleRows = $loan->installments->map(function ($ins) {
            return [
                'no' => $ins->no,
                'due_date' => $ins->due_date ? $ins->due_date->format('Y-m-d') : '-',
                'collection_date' => $ins->collection_date ? $ins->collection_date->format('Y-m-d') : '-',
                'penalty_date' => $ins->panelty_date ? $ins->panelty_date->format('Y-m-d') : '-', // Note: panelty_date typo from DB
                'capital' => number_format($ins->capital_amount, 2),
                'interest' => number_format($ins->interest_amount, 2),
                'saving' => number_format($ins->saving_amount, 2),
                'add_charges' => number_format($ins->additional_charges_amount, 2),
                'penalty' => number_format($ins->panalty_amount, 2),
                'total_payable' => number_format($ins->total_amount, 2),
                'paid' => number_format($ins->paid_total, 2),
                'add_charge_bal' => number_format($ins->addtional_charge_balance, 2), // Typo in DB
                'penalty_bal' => number_format($ins->panalty_balance, 2),
                'interest_bal' => number_format($ins->interest_balance, 2),
                'capital_bal' => number_format($ins->capital_balance, 2),
                'saving_bal' => number_format($ins->saving_balance, 2),
                'total_bal' => number_format($ins->total_balance, 2),
                'payment_rate' => $ins->ontime_payment_precentage . '%',
                'status' => $ins->status == 1 ? 'Paid' : 'Pending', // Assumption
            ];
        })->toArray();


        /*----------------------------------------------------------- 
        Payment History needs to be modified clearly 
        with the correct table that is used here (Cuurent LoanLogs)
        -----------------------------------------------------------*/

        // --- Payment History Data (via LoanLogs) ---
        $paymentHistory = $loan->payments->map(function ($log) {
            return [
                'date' => $log->date_time,
                'repayment_option' => $log->description,
                'payment_type' => $log->type,
                'paid_loan_amount' => number_format($log->amount, 2),
                'separate_saving' => number_format($log->paid_saving, 2),
                'total_paid' => number_format($log->amount + $log->paid_saving, 2),
                'paid_status' => 'Normal',
                'processed_status' => 'Processed',
                'credit_officer' => '-', // Log doesn't direct link to officer easily without extra join
                'action' => 'Print',

                // Additional fields for detail modal
                'collected_amount' => number_format($log->amount, 2),
                'cheque_no' => '-',
                'name_on_the_cheque' => '-',
                'cheque_date' => '-',
                'cheque_type' => '-',
                'paid_for_saving' => number_format($log->paid_saving, 2),
                'paid_other_charges' => number_format($log->paid_other_charges, 2),
                'paid_panalty' => number_format($log->paid_panalty, 2),
                'paid_interest' => number_format($log->paid_interest, 2),
                'paid_capital' => number_format($log->paid_capital, 2),
                'paid_payble_saving' => number_format($log->collected_saving_balance, 2),
                'paid_recovery' => number_format($log->paid_recovery, 2),
                'arears_paid_amount' => '0.00',
                'normal_paid_amount' => number_format($log->paid_capital + $log->paid_interest, 2),
                'over_paid_amount' => '0.00',
                'payment_reversal_status' => '-',
                'payment_reversal_reason' => '-',
                'created_at' => $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '-',
                'processed_at' => $log->updated_at ? $log->updated_at->format('Y-m-d H:i:s') : '-',
                'payment_reversal_date_time' => '-',
                'cheque_receipt_image_path' => null,
                'image_filepath' => null,
            ];
        });

        // --- Guarantors Data ---
        $guarantors = $loan->guarantors->map(function ($guarantor) {
            $cus = $guarantor->customer;
            return [
                'id' => $cus->acc_center_cus_id,
                'name' => $cus ? $cus->name_with_initials : 'N/A',
                'nic' => $cus ? ($cus->new_nic ?? $cus->old_nic) : '-',
                'contact' => $cus ? $cus->contact_no : '-',
                'ongoing_loans' => '0', // Placeholder
                'repayment_rate' => '0%', // Placeholder
                'image' => asset('assets/images/users/user-dummy-img.jpg'),
                'type' => $guarantor->type
            ];
        })->toArray();

        // --- Officer Details ---
        $officerInfo = [
            'lending_officer' => $loan->lending_officer_id,
            'current_credit_officer' => $loan->recovery_officer_id
        ];

        $officerHistory = [];

        // --- Other Charges ---
        $otherChargesList = $loan->otherCharges->map(function ($oc) {
            return [
                'description'   => $oc->description,
                'deduction_type' => ucwords(str_replace('_', ' ', $oc->deducton_type)),
                'amount'        => number_format($oc->amount, 2),
            ];
        });

        $otherChargesSummary = [
            'Disbursement Other Charges' => number_format($loan->other_charges_on_disburse, 2),
            '1st Installment Other Charges' => number_format($loan->other_charges_on_first_installment, 2),
            'Installment Other Charges' => number_format($loan->other_charges_on_every_installments, 2),
        ];

        $paymentDetailRows = $paymentHistory; // Reusing for now

        return view('pages.Loans.ViewLoanFull', compact(
            'loan',
            'loanHeader',
            'metricsTop',
            'metricsBottom',
            'product',
            'customer',
            'scheduleRows',
            'paymentHistory',
            'guarantors',
            'officerInfo',
            'officerHistory',
            'otherChargesList',
            'otherChargesSummary',
            'paymentDetailRows',
            'disbursementCharges'
        ));
    }

    /*----------------------------------------------------------- 
    Old controller method for view-loan-fulldetails route
    -----------------------------------------------------------*/
    public function loanViewNp(string $id, int $type = 0)
    {
        $loan = \App\Models\CustomerLoan::with([
            'customer.route',
            'customer.group_has_customers.group',
            'customer.savingAccounts',
            'product',
            'productItem',
            'center',
            'group',
            'route',
            'installments',
            'payments',
            'guarantors.customer',
            'otherCharges',
            'customerPayments'
        ])->where('id', $id)->firstOrFail();

        // Ensure external data is loaded for customer and guarantors
        $loan->customer->append('external_data');
        $loan->guarantors->each(function ($g) {
            if ($g->customer) {
                $g->customer->append('external_data');
            }
        });

        // Resolve User Names via API (Always Fetch Individually as requested)
        $resolveUserName = function ($id) {
            if (!$id) return 'N/A';

            $data = $this->accountCenterService->getUserData($id);
            if ($data && isset($data['user']) && is_array($data['user']) && !empty($data['user'])) {
                $user = $data['user'][0];
                return $user['full_name'] ?? $user['name'] ?? 'User ID: ' . $id;
            }

            return 'User ID: ' . $id;
        };

        $loan->created_by_name = $resolveUserName($loan->created_by);
        $loan->updated_by_name = $resolveUserName($loan->updated_by);
        $loan->disbursed_by_name = $resolveUserName($loan->disbursed_user);
        $loan->lending_officer_name = $resolveUserName($loan->lending_officer_id);
        $loan->recovery_officer_name = $resolveUserName($loan->recovery_officer_id);
        $loan->product_name = $loan->product?->product_name;
        $loan->product_item_name = $loan->productItem?->product_item_name;

        // --- Top Bar Data ---
        $statusColor = 'primary';
        if ($loan->loan_status == 'ACTIVE') {
            $statusColor = 'success';
        } elseif ($loan->loan_status == 'COMPLETED') {
            $statusColor = 'info';
        } elseif ($loan->loan_status == 'ARREARS') {
            $statusColor = 'danger';
        }

        $repaymentRate = '0%';
        if ($loan->total_loan_amount > 0) {
            $repaymentRate = number_format(($loan->total_paid_amount / $loan->total_loan_amount) * 100, 2) . '%';
        }

        $loanHeader = [
            'number' => $loan->loan_no,
            'repayment_rate' => $repaymentRate,
            'status' => $loan->loan_status,
            'status_color' => $statusColor
        ];

        // --- Metrics (Stock, Paid, Outstanding, Overdue) ---
        // Simplified for LoanViewClean - matching the 4 cards at top
        $metrics = [
            'stock' => number_format($loan->total_loan_amount, 2),
            'paid' => number_format($loan->total_paid_amount, 2),
            'outstanding' => number_format($loan->total_balance, 2),
            'overdue' => number_format($loan->arrears_amount, 2) // Using calculated arrears_amount
        ];

        // --- Metrics Rows (Top/Bottom) as used in ViewLoanFull if needed ---
        $metricsTop = [
            ['label' => 'Principal Amount', 'value' => number_format($loan->loan_amount, 2)],
            ['label' => 'Interest Amount', 'value' => number_format($loan->interest_amount, 2)],
            ['label' => 'Total Loan Amount', 'value' => number_format($loan->total_loan_amount, 2)],
            ['label' => 'Savings Payable', 'value' => number_format($loan->saving_amount, 2)],
            ['label' => 'Additional Charges Payable', 'value' => number_format($loan->total_additional_charge, 2)],
            ['label' => 'Total Payable', 'value' => number_format($loan->total_loan_amount + $loan->total_panalty_amount + $loan->total_additional_charge + $loan->saving_amount, 2)],
            ['label' => 'Paid Total Amount', 'value' => number_format($loan->total_paid_amount, 2)],
            ['label' => 'Total Outstanding Portfolio', 'value' => number_format($loan->total_balance, 2)],
            ['label' => 'Maturity Date', 'value' => $loan->approval_end_date_time],
        ];

        $metricsBottom = [
            ['label' => 'Additional Charge Balance', 'value' => number_format($loan->additional_charges_balance, 2)],
            ['label' => 'Penalty Balance', 'value' => number_format($loan->panalty_balance, 2)],
            ['label' => 'Capital Balance', 'value' => number_format($loan->capital_balance, 2)],
            ['label' => 'Interest Balance', 'value' => number_format($loan->interest_balance, 2)],
            ['label' => 'Savings Balance', 'value' => number_format($loan->collectable_savings_balance, 2)],
            ['label' => 'Total Balance', 'value' => number_format($loan->total_balance, 2)],
            ['label' => 'Total Arrears', 'value' => number_format($loan->arrears_amount, 2)],
        ];

        // --- Product Section Data ---
        $prod = $loan->product;
        $productData = [
            'product_code' => $loan->product_code,
            'product_name' => $prod ? $prod->product_name : 'N/A',
            'interest_method' => $loan->interest_method,
            'interest_rate' => $loan->interest_rate . '% ' . $loan->interest_period_type,
            'loan_period' => $loan->loan_period . ' ' . $loan->loan_period_type,
            'collection_period' => $loan->collection_duration . ' ' . $loan->collection_period_type,
            'penalty_rate' => $loan->panelty_rate . '%',
            'saving_amount' => $loan->saving_amount . ' ' . $loan->saving_amount_type,
        ];

        // --- Customer Section Data ---
        $cus = $loan->customer;
        $groupName = 'N/A';
        if ($loan->group) {
            $groupName = $loan->group->group_name ?? $loan->group->id;
        } elseif ($cus->group_has_customers->isNotEmpty()) {
            $groupName = $cus->group_has_customers->first()->group->group_name ?? 'N/A';
        }

        $customerData = [
            'id' => $cus->id,
            'acc_center_cus_id' => $cus->acc_center_cus_id,
            'route' => $loan->route ? $loan->route->route_name : 'N/A',
            'center' => $loan->center ? $loan->center->center_name : 'N/A',
            'group' => $groupName,
            'name' => $cus->name_with_initials ?? $cus->full_name,
            'nic' => $cus->new_nic ?? $cus->old_nic,
            'contact' => $cus->contact_no,
            'address' => implode(', ', array_filter([$cus->per_address_line_1, $cus->per_address_line_2, $cus->per_address_line_3])),
            'image' => $cus->external_data['customer'][0]['Customer_Photo'] ?? asset('assets/images/users/user-dummy-img.jpg'),
            'active_loans_count' => $loan->customer->active_loans_count ?? 0,
            'total_savings' => number_format($loan->customer->savingAccounts->sum('balance'), 2),
            'occupations' => $cus->merged_occupations,
            'bank_accounts' => $cus->merged_bank_accounts,
            'external_data' => $cus->external_data
        ];

        // --- Schedule Table Data ---
        $scheduleRows = $loan->installments->map(function ($ins, $index) use ($loan) {
            $totalAmount = (float)($ins->total_amount ?? 0);
            $paidTotal = (float)($ins->paid_total ?? 0);

            return [
                'no' => $ins->no,
                'due_date' => $ins->due_date ? \Carbon\Carbon::parse($ins->due_date)->format('Y-m-d') : '-',
                'penalty_date' => $ins->penalty_date ? \Carbon\Carbon::parse($ins->penalty_date)->format('Y-m-d') : '-',
                'installment_amount' => number_format($ins->installment_amount, 2),
                'capital' => number_format($ins->capital_amount, 2),
                'interest' => number_format($ins->interest_amount, 2),
                'penalty' => number_format($ins->penalty_amount, 2),
                'total_amount' => number_format($totalAmount, 2),
                'paid' => number_format($paidTotal, 2),
                'penalty_balance' => number_format($ins->panalty_balance, 2),
                'interest_balance' => number_format($ins->interest_balance, 2),
                'capital_balance' => number_format($ins->capital_balance, 2),
                'saving_balance' => number_format($ins->saving_balance, 2),
                'total_balance' => number_format($ins->total_balance, 2),
                'collection_date' => $ins->collection_date ? \Carbon\Carbon::parse($ins->collection_date)->format('Y-m-d') : '-',
                'repayment_status' => number_format($loan->repayment_rate, 2) . '%',
                'status' => $ins->status == 1 ? 'PAID' : ($ins->due_date < date('Y-m-d') ? 'OVERDUE' : 'UPCOMING'),
            ];
        })->toArray();

        // --- Loan Summary Table Data (14 Columns) ---
        $loanSummary = [
            'loan_stock' => number_format($loan->loan_amount, 2),
            'loan_portfolio' => number_format($loan->total_loan_amount, 2),
            'paid_loan_amount' => number_format($loan->loan_amount - $loan->capital_balance, 2),
            'paid_saving_amount' => number_format($loan->saving_amount - $loan->collectable_savings_balance, 2),
            'total_paid_amount' => number_format($loan->total_paid_amount, 2),
            'total_paid_penalty' => number_format($loan->total_panalty_amount - $loan->panalty_balance, 2),
            'total_penalty_balance' => number_format($loan->panalty_balance, 2),
            'savings_balance' => number_format($loan->collectable_savings_balance, 2),
            'capital_balance' => number_format($loan->capital_balance, 2),
            'interest_balance' => number_format($loan->interest_balance, 2),
            'extra_charge_balance' => number_format($loan->additional_charges_balance, 2),
            'total_outstanding' => number_format($loan->total_balance, 2),
            'maturity_date' => $loan->maturity_date ? \Carbon\Carbon::parse($loan->maturity_date)->format('Y-m-d') : 'N/A',
            'loan_status' => $loan->loan_status,
            'interest_amount' => number_format($loan->interest_amount, 2),
            'interest_rate' => number_format($loan->interest_rate, 2),
            'panelty_rate' => number_format($loan->panelty_rate, 2),
            'panalty_balance' => number_format($loan->panelty_rate, 2),
            'total_panalty_amount' => number_format($loan->total_panalty_amount, 2),
            'paid_panalty_amount' => number_format($loan->total_panalty_amount - $loan->panalty_balance, 2),
            'additional_charges_rate' => number_format($loan->additional_charges_rate, 2),
            'additional_charges_amount' => number_format($loan->additional_charges_amount, 2),
            'additional_charges_balance' => number_format($loan->additional_charges_balance, 2),
            'additional_charges_paid' => number_format($loan->additional_charges_paid, 2),
            'additional_charges_penalty' => number_format($loan->additional_charges_penalty, 2),
            'additional_charges_penalty_balance' => number_format($loan->additional_charges_penalty_balance, 2),
            'additional_charges_penalty_paid' => number_format($loan->additional_charges_penalty_paid, 2),
            'additional_charges_penalty_paid_balance' => number_format($loan->additional_charges_penalty_paid_balance, 2),
            'additional_charges_penalty_paid_balance' => number_format($loan->additional_charges_penalty_paid_balance, 2),
        ];
        // --- Payment History Data (from customer_payments table) ---
        $paymentHistory = $loan->customerPayments->map(function ($pay) use ($resolveUserName) {
            return [
                'date'              => $pay->date_time,
                'option'            => $pay->repayment_option,
                'type'              => $pay->payment_type,
                'collected_account' => $pay->collected_account,
                'paid_capital'      => number_format($pay->paid_capital, 2),
                'paid_interest'     => number_format($pay->paid_interest, 2),
                'paid_penalty'      => number_format($pay->paid_panalty, 2),
                'paid_saving'       => number_format($pay->paid_for_saving, 2),
                'paid_other'        => number_format($pay->paid_other_charges, 2),
                'total_paid'        => number_format($pay->total_paid_amount, 2),
                'balance_after'     => number_format($pay->total_pending_balance_after, 2),
                'status'            => $pay->payment_processed_status ?? 'Processed',
                'description'       => $pay->repayment_option . ' (' . $pay->payment_type . ')',
                'user'              => $pay->company_user_id,
                'user_name'         => $resolveUserName($pay->company_user_id),
            ];
        });

        // --- Loan Logs (Audit Trail) ---
        $loanLogs = $loan->payments->map(function ($log) {
            return [
                'date_time'         => $log->date_time ? \Carbon\Carbon::parse($log->date_time)->format('Y-m-d H:i') : '-',
                'type'              => $log->type,
                'description'       => $log->description,
                'amount'            => number_format($log->amount, 2),
                'paid_capital'      => number_format($log->paid_capital, 2),
                'paid_interest'     => number_format($log->paid_interest, 2),
                'paid_penalty'      => number_format($log->paid_panalty, 2),
                'paid_saving'       => number_format($log->paid_saving, 2),
                'capital_balance'   => number_format($log->capital_balance, 2),
                'total_balance'     => number_format($log->total_pending_balance, 2),
                'note'              => $log->note ?? '-',
            ];
        });

        // --- Guarantors Data ---
        $guarantors = $loan->guarantors->map(function ($guarantor) {
            $gCus = $guarantor->customer;
            return [
                'id' => $gCus ? $gCus->id : null,
                'acc_center_cus_id' => $gCus ? $gCus->acc_center_cus_id : null,
                'name' => $gCus ? ($gCus->name_with_initials ?? $gCus->full_name) : 'N/A',
                'nic' => $gCus ? ($gCus->new_nic ?? $gCus->old_nic) : '-',
                'contact' => $gCus ? $gCus->contact_no : '-',
                'image' => ($gCus && $gCus->external_data) ? ($gCus->external_data['customer'][0]['Customer_Photo'] ?? asset('assets/images/users/user-dummy-img.jpg')) : asset('assets/images/users/user-dummy-img.jpg'),
                'type' => $guarantor->type
            ];
        })->toArray();

        // --- Other Charges ---
        $otherChargesList = $loan->otherCharges->map(function ($oc) {
            return [
                'description'   => $oc->description,
                'deduction_type' => ucwords(str_replace('_', ' ', $oc->deducton_type)),
                'amount'        => number_format($oc->amount, 2),
            ];
        });

        $disbursementCharges = DisbursementChargesCategories::all();

        // --- Summary Totals ---
        $summary = [
            'capital' => number_format($loan->loan_amount, 2),
            'interest' => number_format($loan->interest_amount, 2),
            'sub_total' => number_format($loan->total_loan_amount, 2),
            'other_charges' => number_format($loan->other_charges_on_every_installments + $loan->other_charges_on_first_installment, 2),
            'saving_amount' => number_format($loan->saving_amount, 2),
            'net_total' => number_format($loan->total_loan_amount + $loan->total_panalty_amount + $loan->total_additional_charge + $loan->saving_amount, 2),
            'installment' => number_format($loan->installment_amount, 2),
            'disbursement_charges' => number_format($loan->other_charges_on_disburse, 2),
            'disbursement_net' => number_format($loan->disburse_amount, 2)
        ];

        return view('pages.Loans.LoanViewClean', compact(
            'id',
            'type',
            'loan',
            'metrics',
            'productData',
            'customerData',
            'scheduleRows',
            'paymentHistory',
            'loanLogs',
            'guarantors',
            'otherChargesList',
            'disbursementCharges',
            'summary',
            'loanSummary'
        ));
    }

    /**
     * Ensure the reshedule table exists with the loan_id column.
     */
    private function ensureResheduleTable()
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('reshedule')) {
                \Illuminate\Support\Facades\Schema::create('reshedule', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('loan_id')->nullable();
                    $table->timestamps();
                });
            } elseif (!\Illuminate\Support\Facades\Schema::hasColumn('reshedule', 'loan_id')) {
                \Illuminate\Support\Facades\Schema::table('reshedule', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->unsignedBigInteger('loan_id')->nullable();
                });
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to ensure reshedule table: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $routes = Route::where('branch_id', session('branch_id'))->get();
        $products = Product::with('product_has_items', 'required_documents', 'additional_charges')->get();
        $centers = Center::whereHas('route', function ($q) {
            $q->where('branch_id', session('branch_id'));
        })->get();

        $customers = Customer::where('branch_id', session('branch_id'))
            // ->with(['savingAccounts' => function ($q) {
            //      $q->where('account_status', 'Active')->select('id', 'customer_id', 'account_no', 'balance');
            // }])
            ->get(['id', 'full_name', 'first_name', 'last_name', 'customer_code', 'new_nic', 'contact_no', 'acc_center_cus_id']);

        $customers->each->append('external_data');

        // Append data for each customer
        $customers->each(function ($c) {
            $c->active_loans_count = CustomerLoan::where('customer_id', $c->id)
                ->where('loan_status', 'active')
                ->count();
            // Append external data for Blade/JSON usage
            $c->append('external_data');
        });
        // dd($customers[0]->active_loans_count);
        $lendingOfficersData = $this->accountCenterService->getSystemUsers();
        $lendingOfficers = collect($lendingOfficersData)->map(function ($u) {
            return (object) [
                'id' => $u['idUser'] ?? null,
                'Full_Name' => $u['full_name'] ?? 'N/A'
            ];
        });


        $creditOfficersData = $this->accountCenterService->getBranchCreditOfficers(session('branch_id'));
        $creditOfficers = collect($creditOfficersData['data'] ?? [])->map(function ($u) {
            return (object) [
                'id' => $u['idUser'] ?? $u['id'] ?? null,
                'Full_Name' => $u['full_name'] ?? $u['Full_Name'] ?? 'N/A'
            ];
        });

        // Fetch collection day statuses from AppSettings
        $appSettings = AppSettings::first();
        $collectionDays = [
            'monday'    => $appSettings->collection_status_monday ?? 0,
            'tuesday'   => $appSettings->collection_status_tuesday ?? 0,
            'wednesday' => $appSettings->collection_status_wednesday ?? 0,
            'thursday'  => $appSettings->collection_status_thursday ?? 0,
            'friday'    => $appSettings->collection_status_friday ?? 0,
            'saturday'  => $appSettings->collection_status_saturday ?? 0,
            'sunday'    => $appSettings->collection_status_sunday ?? 0,
        ];

        $maxInstalmentDays = [
            'daily' => $appSettings->first_installment_max_daily ?? null,
            'weekly' => $appSettings->first_installment_max_weekly ?? null,
            'monthly' => $appSettings->first_installment_max_monthly ?? null,
        ];

        $maximumLoansForCustomer = $appSettings->maximum_loans_for_customer ?? 1;

        // Fetch Banks (Server-Side)
        $banks = [];
        try {
            $lankaPay = new \App\Http\Controllers\LiveLankaPayController();
            $banks = $lankaPay->getBanksList();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to fetch banks map: ' . $e->getMessage());
        }

        return view('pages.CustomerLoans.create', compact('routes', 'products', 'centers', 'customers', 'lendingOfficers', 'creditOfficers', 'collectionDays', 'maxInstalmentDays', 'maximumLoansForCustomer', 'appSettings', 'banks'));
    }



    /**
     * Search customers for loan creation.
     */
    public function searchCustomers(\Illuminate\Http\Request $request)
    {
        $term = $request->term ?? $request->q;
        $isHeadOffice = session('head_branch') == session('branch_id');

        $query = Customer::query();
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        } elseif (!$isHeadOffice) {
            $query->where('branch_id', session('branch_id'));
        }

        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'like', "%{$term}%")
                    ->orWhere('last_name', 'like', "%{$term}%")
                    ->orWhere('customer_code', 'like', "%{$term}%")
                    ->orWhere('new_nic', 'like', "%{$term}%");
            });
        }

        $customers = $query->limit(20)->get(['id', 'first_name', 'last_name', 'customer_code', 'new_nic', 'contact_no', 'acc_center_cus_id']);

        // Add 'name' attribute for frontend compatibility and wrap in 'items'
        $customers->transform(function($customer) {
            $customer->name = $customer->first_name . ' ' . $customer->last_name;
            return $customer;
        });

        return response()->json([
            'items' => $customers,
            'results' => $customers
        ]);
    }

    /**
     * Calculate loan summary based on inputs.
     */
    public function calculateLoanSummary(\Illuminate\Http\Request $request)
    {
        // Inputs
        $loanAmount = (float) $request->input('loan_amount', 0);
        $interestRate = (float) $request->input('interest_rate', 0);
        $loanPeriod = (float) $request->input('loan_period', 0); // Months
        $collectionPeriod = (float) $request->input('collection_period', 1); // Installment Count
        $productId = $request->input('product_id');
        $itemId = $request->input('product_item_id'); // If item-specific logic exists
        $disbursementDeductionMode = $request->input('disbursement_charge_mode', 'deduct_from_disbursement'); // optional

        // 2. Fetch Product & Charges
        $product = Product::with('additional_charges', 'product_has_items')->find($productId);

        // Initialize Charge and Interest Variables
        $totalDisbursementCharges = 0;
        $totalFirstInstCharges = 0;
        $totalInstallmentCharges = 0;
        $totalSavingAmount = 0;


        //  Interest Normalization
        $unitDays = [
            'days' => 1,
            'per_day' => 1,
            'per_days' => 1,
            'weeks' => 7.5,
            'per_week' => 7.5,
            'months' => 30,
            'per_month' => 30,
            'per_months' => 30,
            'year' => 360,
            'per_year' => 360,
        ];

        $loanUnitDays = $unitDays[$product->loan_period_type ?? 'months'] ?? 30;
        $interestUnitDays = $unitDays[$product->interest_period_type ?? 'per_month'] ?? 30;

        $totalInterestRate = $interestRate * ($loanUnitDays / $interestUnitDays);

        $isReducing = ($product->interest_method === 'Reducing Balance' || $product->interest_method === 'reducing_balance');
        if ($isReducing && $collectionPeriod > 0) {
            $periodicRate = ($totalInterestRate * $loanPeriod) / (100 * $collectionPeriod);
            if ($periodicRate > 0) {
                $emi = ($loanAmount * $periodicRate * pow(1 + $periodicRate, $collectionPeriod)) / (pow(1 + $periodicRate, $collectionPeriod) - 1);
            } else {
                $emi = $loanAmount / $collectionPeriod;
            }
            $interestAmount = ($emi * $collectionPeriod) - $loanAmount;
        } else {
            $interestAmount = $loanAmount * ($totalInterestRate / 100) * $loanPeriod;
        }
        if ($product) {
            // A. Additional Charges
            if ($product->additional_charges) {
                foreach ($product->additional_charges as $charge) {
                    $amount = 0;
                    // Calculate Charge Amount
                    if (strtolower($charge->value_type) === 'percentage') {
                        // As per previous logic: Percentage of Loan Amount
                        $amount = $loanAmount * ((float)$charge->value / 100);
                    } else {
                        $amount = (float)$charge->value;
                    }

                    // Categorize by Deduction Type
                    $type = strtolower($charge->deduction_type);
                    if (str_contains($type, 'disbursement')) {
                        $totalDisbursementCharges += $amount;
                    } elseif (str_contains($type, 'first')) {
                        // "As First Installment"
                        // Logic: Usually this is a one-time charge added to the first installment.
                        // We will track it to return only.
                        $totalFirstInstCharges += $amount;
                    } elseif (str_contains($type, 'installment')) {
                        // Logic: "On Every Installment".
                        // Logic: Treated as a total amount to be spread across installments.
                        $totalInstallmentCharges += $amount;
                    }
                }
            }

            // B. Savings
            $savingCollectionType = $product->saving_collection_type;
            if (
                $product->saving_account_status === 'active' &&
                ($savingCollectionType === 'deduct_from_installment' || $savingCollectionType === 'as_first_installment')
            ) {

                // Determine Saving Amount
                $savingVal = (float)$product->saving_amount;

                // Override with Item Level if selected
                if ($itemId) {
                    $item = $product->product_has_items->where('id', $itemId)->first();
                    if ($item) {
                        $savingVal = (float)$item->saving_amount;
                    }
                }

                $isPercentage = ($product->saving_amount_type === 'percentage');
                if ($isPercentage) {
                    $baseSaving = $loanAmount * ($savingVal / 100);
                } else {
                    $baseSaving = $savingVal;
                }

                if ($savingCollectionType === 'as_first_installment') {
                    $totalSavingAmount = round($baseSaving * $collectionPeriod, 2);
                } else {
                    $totalSavingAmount = round($baseSaving * $collectionPeriod, 2);
                }
            }
            // dd($totalSavingAmount);

        }

        // 3. Totals
        $isSetupInstallment = ($savingCollectionType === 'as_first_installment' || $totalFirstInstCharges > 0);
        $totalInstallmentCount = $isSetupInstallment ? ($collectionPeriod + 1) : $collectionPeriod;

        // Total Installment Charges (Recurring over ALL rows)
        $totlalSummeryInstallmentCharges = round($totalInstallmentCharges * $totalInstallmentCount, 2);

        // Saving (Recurring over ALL rows, unless 'as_first_installment' then it's a lump sum on Row 1)
        if ($savingCollectionType === 'as_first_installment') {
            // totalSavingAmount was already calculated as baseSaving * collectionPeriod
            // We use that as the lump sum.
        } else {
            // It's recurring, so we collect it over the new total count
            $totalSavingAmount = round($totalSavingAmount / $collectionPeriod * $totalInstallmentCount, 2);
        }

        // Saving Per Installment (for display)
        $savingPerInst = $totalInstallmentCount > 0 ? round($totalSavingAmount / $totalInstallmentCount, 2) : 0;

        // Base Payables (Capital + Interest)
        $baseTotalPayable = round($loanAmount + $interestAmount, 2);
        // Base Installment (Capital + Interest) spread over collectionPeriod (non-setup rows)
        if ($isReducing && isset($emi)) {
            $baseInstallment = round($emi, 2);
        } else {
            $baseInstallment = $collectionPeriod > 0 ? round($baseTotalPayable / $collectionPeriod, 2) : 0;
        }

        // Grand Totals (Includes EVERYTHING to be paid)
        $grandTotalPayable = round($baseTotalPayable + $totalSavingAmount + $totlalSummeryInstallmentCharges + $totalFirstInstCharges, 2);

        // Net Disbursement
        $netDisbursement = $loanAmount;
        if ($disbursementDeductionMode === 'deduct_from_disbursement') {
            $netDisbursement = round($loanAmount - $totalDisbursementCharges, 2);
        }

        // Final Installment Amount (Main recurring amount)
        // This is what shows in the "Installment" field in summary.
        // It always shows the Capital + Interest + Recurring Charges + Recurring Savings
        $savingPerInstRecurring = ($savingCollectionType === 'as_first_installment') ? 0 : $savingPerInst;
        $finalInstallment = round($baseInstallment + $savingPerInstRecurring + $totalInstallmentCharges, 2);

        return response()->json([
            'capital' => number_format($loanAmount, 2),
            'interest' => number_format($interestAmount, 2),
            'total_payable' => number_format($grandTotalPayable, 2), // Includes charges & savings
            'installment' => number_format($finalInstallment, 2),
            'disbursement_charges' => number_format($totalDisbursementCharges, 2),
            'net_disbursement' => number_format($netDisbursement, 2),
            'installment_charges' => number_format($totalInstallmentCharges, 2), // Per Installment
            'first_inst_charges' => number_format($totalFirstInstCharges, 2),
            'saving_total' => number_format($totalSavingAmount, 2),
            'saving_per_inst' => number_format($savingPerInst, 2),
            // Depicting components if needed by frontend
            'base_payable' => number_format($baseTotalPayable, 2),
            'summery_installment_charges' => number_format($totlalSummeryInstallmentCharges, 2),
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerLoanRequest $request, \App\Services\AccountCenterService $accountCenterService)
    {
        try {

            $validated = $request->validated();

            // 1. Inputs & numeric parsing (Re-calculate critical values to ensure integrity)
            $loanAmount = (float) $validated['loan_amount'];
            $interestRate = (float) $validated['interest_rate'];
            $loanPeriod = (float) $validated['loan_period'];
            $collectionPeriod = (int) $validated['collection_period'];
            $productId = $validated['product_id'];

            $product = Product::with('additional_charges', 'product_has_items')->find($productId);

            // Optimized Interest Normalization
            $unitDays = [
                'days' => 1,
                'per_day' => 1,
                'per_days' => 1,
                'weeks' => 7.5,
                'per_week' => 7.5,
                'months' => 30,
                'per_month' => 30,
                'per_months' => 30,
                'year' => 360,
                'per_year' => 360,
            ];

            $loanUnitDays = $unitDays[$product->loan_period_type ?? 'months'] ?? 30;
            $interestUnitDays = $unitDays[$product->interest_period_type ?? 'per_month'] ?? 30;

            $totalInterestRate = $interestRate * ($loanUnitDays / $interestUnitDays);

            // Basic Interest (Flat Rate)
            $interestAmount = $loanAmount * ($totalInterestRate / 100) * $loanPeriod;
            $totalPayable = $loanAmount + $interestAmount;

            // Savings & Charges
            // NOTE: For brevity, we are calculating totals. Ideally this matches the breakdown in calculateLoanSummary.
            // We need to fetch product item if exists
            $itemId = $validated['product_item_id'] ?? null;
            $item = $itemId ? $product->product_has_items->where('id', $itemId)->first() : null;

            $savingAmountTotal = 0;
            $savingAmountPerInst = 0;

            // Determination of setup installment
            $totalFirstInstCharges = 0;
            if ($product->additional_charges) {
                foreach ($product->additional_charges as $charge) {
                    if (str_contains(strtolower($charge->deduction_type), 'first')) {
                        $totalFirstInstCharges += (strtolower($charge->value_type) === 'percentage')
                            ? round($loanAmount * ((float)$charge->value / 100), 2)
                            : round((float)$charge->value, 2);
                    }
                }
            }
            $isSetupInstallment = ($product->saving_collection_type === 'as_first_installment' || $totalFirstInstCharges > 0);
            $totalInstallmentCount = $isSetupInstallment ? ($collectionPeriod + 1) : $collectionPeriod;

            if ($product->saving_account_status === 'active' && ($product->saving_collection_type === 'deduct_from_installment' || $product->saving_collection_type === 'as_first_installment')) {
                $savingVal = (float)$product->saving_amount;
                if ($item) {
                    $savingVal = (float)$item->saving_amount;
                }

                $isPercentage = ($product->saving_amount_type === 'percentage');
                $baseSaving = $isPercentage ? ($loanAmount * ($savingVal / 100)) : $savingVal;

                if ($product->saving_collection_type === 'as_first_installment') {
                    $savingAmountTotal = $baseSaving * $collectionPeriod; // Lump sum
                    $savingAmountPerInst = 0;
                } else {
                    $savingAmountPerInst = $baseSaving;
                    $savingAmountTotal = $baseSaving * $totalInstallmentCount; // Recurring
                }
            }

            // Installment Charges
            $totalInstallmentCharges = 0;
            $totalDisbursementCharges = 0;
            $totalFirstInstCharges = 0;
            $otherChargesOnEveryInstallments = 0;
            $calculatedCharges = [];

            if ($product->additional_charges) {
                foreach ($product->additional_charges as $charge) {
                    $amount = (strtolower($charge->value_type) === 'percentage')
                        ? round($loanAmount * ((float)$charge->value / 100), 2)
                        : round((float)$charge->value, 2);

                    $type = strtolower($charge->deduction_type);
                    if (str_contains($type, 'disbursement')) {
                        $totalDisbursementCharges += $amount;
                    } elseif (str_contains($type, 'first')) {
                        $totalFirstInstCharges += $amount;
                    } elseif (str_contains($type, 'installment')) {
                        $otherChargesOnEveryInstallments += $amount; // Per Installment Charge
                        $totalInstallmentCharges += $amount;
                    }

                    $calculatedCharges[] = [
                        'description' => $charge->description,
                        'deduction_type' => $charge->deduction_type,
                        'amount' => $amount,
                        'type' => 'when_loan_created'
                    ];
                }
            }

            $totalInstallmentChargesAll = round($totalInstallmentCharges * $totalInstallmentCount, 2);

            $grandTotalPayable = round($totalPayable + $savingAmountTotal + $totalInstallmentChargesAll + $totalFirstInstCharges, 2);
            // Installment amount shown to officers (the recurring part)
            // It represents: (Capital + Interest) / N + Recurring Savings + Recurring Charges
            $baseInstallment = $collectionPeriod > 0 ? ($totalPayable / $collectionPeriod) : 0;
            $savingAmountRecurring = ($product->saving_collection_type === 'as_first_installment') ? 0 : $savingAmountPerInst;
            $installmentAmount = round($baseInstallment + $savingAmountRecurring + $totalInstallmentCharges, 2);

            $totalOtherCharges = round($totalDisbursementCharges + $totalFirstInstCharges + $totalInstallmentChargesAll, 2);

            // Disburse Amount
            $disburseAmount = round($loanAmount - $totalDisbursementCharges, 2);


            $userId = user_data('idUser') ?? null;

            // --- GUARANTOR DATA & DOCUMENTS ---
            $guarantorDocs = [];

            // Handle Guarantor Document Uploads
            if ($request->hasFile('guarantor_documents')) {
                foreach ($request->file('guarantor_documents') as $key => $file) {
                    try {
                        // 1. Upload to Laravel Storage (Public Disk)
                        $path = $file->store('guarantor_documents', 'public');
                        $guarantorDocs[$key] = $path;

                        // 2. Optimize & Convert to Base64 for Approval Payload
                        $base64 = $this->optimizeAndToBase64($file);
                        $guarantorDocs['base64_' . $key] = $base64;
                    } catch (\Exception $e) {
                        // Log error but continue or fail?
                        \Illuminate\Support\Facades\Log::error("Guarantor Doc Upload Failed: " . $e->getMessage());
                    }
                }
            }

            // Handle additional details
            $guarantorDetails = $request->input('guarantor_details', []);

            // --- LOAN DOCUMENTS ---
            $loanDocsPayload = [];
            if ($request->hasFile('loan_documents')) {
                foreach ($request->file('loan_documents') as $key => $file) {
                    try {
                        $path = $file->store('loan_documents', 'public');
                        $loanDocsPayload[$key] = $path;
                        $loanDocsPayload['base64_' . $key] = $this->optimizeAndToBase64($file);
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error("Loan Doc Processing Failed: " . $e->getMessage());
                    }
                }
            }
            foreach (['nic_doc', 'br_doc'] as $key) {
                if ($request->hasFile($key)) {
                    try {
                        $file = $request->file($key);
                        $path = $file->store('loan_documents', 'public');
                        $loanDocsPayload[$key] = $path;
                        $loanDocsPayload['base64_' . $key] = $this->optimizeAndToBase64($file);
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error("Legacy Loan Doc Processing Failed: " . $e->getMessage());
                    }
                }
            }

            // prepare loan data
            $loanData = [
                'loan_no' => $this->generateLoanNumber($request),
                'loan_type' => $validated['loan_type'], // Default or derived
                'created_date_time' => now(), // Populate created time

                'customer_id' => $validated['customer_id'],
                'route_id' => $validated['route_id'],
                'center_id' => $validated['center_id'] ?? null,
                'groups_id' => $validated['group_id'] ?? null,
                'product_id' => $validated['product_id'],
                'product_item_id' => $validated['product_item_id'] ?? null,
                'product_code' => $product->product_code,
                'interest_method' => $product->interest_method,
                'loan_period_type' => $product->loan_period_type,
                'loan_period' => $loanPeriod,
                'interest_period_type' => $product->interest_period_type,
                'interest_period' => $product->interest_period,
                'interest_rate' => $interestRate,
                'collection_period_type' => $product->collection_period_type,
                'collection_duration' => $collectionPeriod,
                'collection_date_type' => $product->collection_date_type,
                'first_collection_date' => $validated['first_collection_date'] ?? null,
                'collection_day' => $validated['collection_day'] ?? null,

                // Penalty Config (Handle potential spelling mismatch in Product model)
                // USER RULE: prioritize item values if present
                'panelty_active_status' => $product->penalty_active_status ?? $product->panelty_active_status,
                'panelty_method' => $item ? ($item->penalty_method ?? $product->penalty_method) : $product->penalty_method,
                'panelty_rate' => $item ? ($item->penalty_percentage ?? $product->penalty_rate) : $product->penalty_rate,
                'panelty_apply_type' => $item ? ($item->penalty_apply_type ?? $product->penalty_apply_type) : $product->penalty_apply_type,
                'panelty_start_after_days' => $item ? ($item->penalty_start_after_days ?? $product->penalty_start_after_days) : $product->penalty_start_after_days,

                // Savings Config
                'saving_acount_status' => $product->saving_account_status ?? $product->saving_acount_status,
                'saving_amount_type' => $product->saving_amount_type,
                'saving_collection_type' => $product->saving_collection_type,
                'saving_amount' => $item ? ($item->saving_amount ?? $product->saving_amount) : $product->saving_amount,
                'saving_amount_on_every_installments' => $savingAmountPerInst,
                'saving_account_monthly_interest' => $item ? ($item->saving_interest_rate ?? $product->saving_account_monthly_interest) : $product->saving_account_monthly_interest,

                // Recovery Account (Missing in previous map)
                'recovery_account_status' => $product->recovery_account_status ?? null,

                // Amounts
                'loan_amount' => $loanAmount,
                'interest_amount' => $interestAmount,
                'total_loan_amount' => $grandTotalPayable,
                'installment_amount' => $installmentAmount,
                'disburse_amount' => $disburseAmount,

                // Charges
                'other_charges_total' => $totalOtherCharges,
                'other_charges_on_disburse' => $totalDisbursementCharges,
                'other_charges_on_first_installment' => $totalFirstInstCharges,
                'other_charges_on_every_installments' => $otherChargesOnEveryInstallments,
                'total_additional_charge' => $totalInstallmentChargesAll,
                'total_panalty_amount' => 0,
                'total_paid_amount' => 0,

                // Balances (Initial)
                'total_loan_balance' => $grandTotalPayable,
                'capital_balance' => $loanAmount,
                'interest_balance' => $interestAmount,
                'panalty_balance' => 0,
                'other_charges_balance' => $totalOtherCharges,
                'additional_charges_balance' => $totalInstallmentChargesAll,
                'collectable_savings_balance' => $savingAmountTotal,
                'total_balance' => $grandTotalPayable,

                'loan_status' => 'pending',

                // Officers
                'lending_officer_id' => $validated['lending_officer_id'] ?? null,
                'recovery_officer_id' => $validated['collecting_officer_id'] ?? $validated['recovery_officer_id'] ?? null,

                'branch_id' => session('branch_id'),
                'created_by' => $userId,
                'updated_by' => $userId,
                'lending_officer_id' => $validated['lending_officer_id'] ?? null,
                'recovery_officer_id' => $validated['collecting_officer_id'] ?? null,
                'bank_account_id' => $validated['bank_account_id'] ?? null,
            ];

            // Guarantor Info (Separate from CustomerLoan attributes)
            $guarantorInfo = [
                'has_guarantor' => !empty($validated['guarantor_id']) || !empty($validated['guarantors']),
                'guarantor_id' => $validated['guarantor_id'] ?? null,
                'guarantor_type' => $validated['guarantor_type'] ?? 'cross_customer',
                'guarantors' => $validated['guarantors'] ?? [],
                'guarantor_documents' => $guarantorDocs,
                'guarantor_details' => $guarantorDetails
            ];


            // --- APPROVAL CHECK ---
            $companyData = user_data('company');
            $companyId = is_array($companyData) ? ($companyData['idCompany'] ?? 0) : 0;
            $approvalName = 'Loan Approval';
            $asipiyaSoftware = 'microfinance';

            $approvalResult = $accountCenterService->checkApprovalProcess($companyId, $approvalName, $asipiyaSoftware);
            $needsApproval = false;

            if (isset($approvalResult['success']) && $approvalResult['success'] && !empty($approvalResult['approvalProcess'])) {
                $needsApproval = true;
            }

            if ($needsApproval) {
                // FLOW 1: APPROVAL REQUIRED
                $loanData['loan_status'] = 'pending';

                // Construct Universal Approval Payload
                $approvalPayload = [
                    'companyId' => (int) $companyId,
                    'branchId' => (int) session('branch_id'),
                    'userId' => (int) $userId,
                    'asipiyaSoftware' => 'microfinance',
                    'approvalName' => $approvalName,
                    'description' => "Loan Creation Request for Loan No: " . ($loanData['loan_no'] ?? '-'),
                    'data' => array_merge($loanData, $guarantorInfo, [
                        'loan_documents' => $loanDocsPayload,
                        'loan_charges' => $calculatedCharges,
                        'companyId' => (int) $companyId,
                        'branchId' => (int) session('branch_id'),
                        'asipiyaSoftware' => "microfinance",
                    ])
                ];

                // Call AC Universal Endpoint
                $response = $accountCenterService->submitApprovalRequest($approvalPayload);

                if (isset($response['success']) && $response['success']) {
                    activity()
                        ->withProperties($approvalPayload)
                        ->log('Loan creation request submitted for approval.');

                    return response()->json([
                        'success' => true,
                        'requiresApproval' => true,
                        'message' => 'Loan creation pending approval.',
                        'data' => $response
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Account Center request failed: ' . ($response['message'] ?? 'Unknown error')
                    ], 500);
                }
            } else {
                // FLOW 2: DIRECT CREATION
                $validated['loan_status'] = 'pending-disburse';

                try {
                    \Illuminate\Support\Facades\DB::beginTransaction();
                    // 1. Create Customer Loan
                    // Use the complex $loanData we prepared above instead of raw $validated
                    $customerLoan = CustomerLoan::create($loanData);

                    // 2. Guarantors (Dynamic Array Support)
                    $guarantors = $validated['guarantors'] ?? [];
                    if (!empty($guarantors)) {
                        foreach ($guarantors as $g) {
                            if (isset($g['customer_id'])) {
                                LoanGuarantor::create([
                                    'customer_loan_id' => $customerLoan->id,
                                    'customer_id' => $g['customer_id'],
                                    'type' => $g['type'] ?? 'separate',
                                ]);
                            }
                        }
                    } elseif (!empty($validated['guarantor_id'])) {
                        // Fallback for old single guarantor
                        LoanGuarantor::create([
                            'customer_loan_id' => $customerLoan->id,
                            'customer_id' => $validated['guarantor_id'],
                            'routs_id' => $validated['routs_id'],
                            'center_id' => $validated['center_id'],
                            'groups_id' => $validated['groups_id'],
                            'type' => $validated['guarantor_type'] ?? 'cross_customer', // Column is 'type' in migration? verify model
                        ]);
                    }

                    // Save Guarantor Documents (General or mapped)
                    if (!empty($guarantorDocs)) {
                        foreach ($guarantorDocs as $docName => $docUrl) {
                            // Avoid base64 keys if present
                            if (str_starts_with($docName, 'base64_')) continue;

                            $prettyName = ucwords(str_replace('_', ' ', (string)$docName));
                            LoanDocument::create([
                                'customer_loan_id' => $customerLoan->id,
                                'name' => "Guarantor: " . $prettyName,
                                'path' => $docUrl,
                            ]);
                        }
                    }

                    // 2.5 Create Loan Other Charges records
                    if (!empty($calculatedCharges)) {
                        foreach ($calculatedCharges as $charge) {
                            LoanOtherCharges::create([
                                'customer_loan_id' => $customerLoan->id,
                                'type' => 'when_loan_created',
                                'description' => $charge['description'],
                                'deducton_type' => $charge['deduction_type'],
                                'amount' => $charge['amount'],
                                'date_time' => now(),
                                'created_by' => $userId,
                            ]);
                        }
                    }

                    // 3. Documents
                    $this->handleLoanDocuments($request, $customerLoan->id);

                    // 4. Installments (Schedule)
                    // We can reuse the logic from generateSchedule, or call it if refactored.
                    // For now, let's call the internal logic by instantiating or extracting.
                    // A quick way is to call the logic we already analyzed.
                    $this->createInstallments($customerLoan, $validated['first_collection_date'], $collectionPeriod, $installmentAmount, $request);

                    // 5. Logs
                    LoanLogs::create([
                        'customer_loan_id' => $customerLoan->id,
                        'date_time' => now(),
                        'type' => 'create',
                        'description' => 'Loan Application Created. Status: ' . $loanData['loan_status'],
                        'amount' => $loanAmount,
                    ]);

                    // Sync calculated fields for performance (arrears/due)
                    $customerLoan->syncCalculatedFields();

                    \Illuminate\Support\Facades\DB::commit();

                    activity()
                        ->performedOn($customerLoan)
                        ->withProperties($validated)
                        ->log('Loan Application Created directly.');

                    // Load documents to return their URLs
                    $customerLoan->load('documents');

                    return response()->json(['success' => true, 'message' => 'Loan created successfully', 'data' => $customerLoan]);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\DB::rollBack();
                    // Log::error($e->getMessage()); // Good practice
                    return response()->json(['success' => false, 'message' => 'Failed to create loan: ' . $e->getMessage()], 500);
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['success' => false, 'message' => 'Failed to create loan: ' . $th->getMessage()], 500);
        }
    }

    private function handleLoanDocuments($request, $loanId)
    {
        // 1. Handle Legacy Fields
        $files = ['nic_doc', 'br_doc'];
        foreach ($files as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $file = $request->file($fileKey);
                $path = $file->store('loan_documents', 'public');
                LoanDocument::create([
                    'customer_loan_id' => $loanId,
                    'name' => ucwords(str_replace('_', ' ', $fileKey)),
                    'path' => $path,
                ]);
            }
        }

        // 2. Handle Dynamic Product Documents
        if ($request->hasFile('loan_documents')) {
            foreach ($request->file('loan_documents') as $docName => $file) {
                if ($file->isValid()) {
                    $path = $file->store('loan_documents', 'public');
                    LoanDocument::create([
                        'customer_loan_id' => $loanId,
                        'name' => $docName,
                        'path' => $path,
                    ]);
                }
            }
        }
    }

    private function createInstallments($loan, $firstDate, $count, $amount, $request)
    {
        $currentDate = \Carbon\Carbon::parse($firstDate);

        $product = Product::with('additional_charges')->find($loan->product_id);
        $pType = strtolower($product->collection_period_type);
        $savingCollectionType = $product->saving_collection_type;

        // 1. Charges logic (Move UP to define $firstInstCharges before use)
        $perInstCharges = 0;
        $firstInstCharges = 0;
        if ($product->additional_charges) {
            foreach ($product->additional_charges as $charge) {
                $deductionType = strtolower($charge->deduction_type);
                $chargeAmount = (strtolower($charge->value_type) === 'percentage')
                    ? ($loan->loan_amount * ((float)$charge->value / 100))
                    : (float)$charge->value;

                if (str_contains($deductionType, 'first') && str_contains($deductionType, 'installment')) {
                    $firstInstCharges += $chargeAmount;
                } elseif (str_contains($deductionType, 'installment')) {
                    $perInstCharges += $chargeAmount;
                }
            }
        }

        // 2. Determine if Row 1 should be a dedicated Setup Row (0 Capital/Interest)
        $isSetupInstallment = ($savingCollectionType === 'as_first_installment' || $firstInstCharges > 0);
        $totalInstallmentCount = $isSetupInstallment ? ($count + 1) : $count;

        // 3. Distribution logic for Capital/Interest (Main main installments = original $count)
        $isReducing = ($product->interest_method === 'Reducing Balance');
        $outstandingBalance = $loan->loan_amount;
        $periodicRate = 0;
        $emi = 0;

        if ($isReducing) {
            $unitDays = [
                'days' => 1,
                'per_day' => 1,
                'per_days' => 1,
                'weeks' => 7.5,
                'per_week' => 7.5,
                'months' => 30,
                'per_month' => 30,
                'per_months' => 30,
                'year' => 360,
                'per_year' => 360,
            ];
            $loanUnitDays = $unitDays[$product->loan_period_type ?? 'months'] ?? 30;
            $interestUnitDays = $unitDays[$product->interest_period_type ?? 'per_month'] ?? 30;
            $totalInterestRate = $loan->interest_rate * ($loanUnitDays / $interestUnitDays);

            if ($count > 0) {
                $periodicRate = ($totalInterestRate * $loan->loan_period) / (100 * $count);
                if ($periodicRate > 0) {
                    $emi = ($loan->loan_amount * $periodicRate * pow(1 + $periodicRate, $count)) / (pow(1 + $periodicRate, $count) - 1);
                } else {
                    $emi = $loan->loan_amount / $count;
                }
            }
        } else {
            $capitalPerMainInst = $loan->loan_amount / $count;
            $interestPerMainInst = $loan->interest_amount / $count;
        }

        // 4. Savings logic
        $savingPerInstallment = 0;
        $totalSavingsForLoan = 0;
        if (
            $product->saving_account_status === 'active' &&
            ($savingCollectionType === 'deduct_from_installment' || $savingCollectionType === 'as_first_installment')
        ) {
            // Re-calculate base saving
            $savingVal = (float)$product->saving_amount;
            $itemId = $loan->product_item_id;
            if ($itemId && $product->product_has_items) {
                $item = $product->product_has_items->where('id', $itemId)->first();
                if ($item) {
                    $savingVal = (float)$item->saving_amount;
                }
            }

            $isPercentage = ($product->saving_amount_type === 'percentage');
            $baseSaving = $isPercentage ? ($loan->loan_amount * ($savingVal / 100)) : $savingVal;

            if ($savingCollectionType === 'as_first_installment') {
                $totalSavingsForLoan = $baseSaving * $count;
                $savingPerInstallment = 0;
            } else {
                $savingPerInstallment = $baseSaving;
            }
        }

        for ($i = 1; $i <= $totalInstallmentCount; $i++) {
            if ($i > 1) {
                switch ($pType) {
                    case 'daily':
                        $currentDate->addDay();
                        break;
                    case 'weekly':
                        $currentDate->addWeek();
                        break;
                    case 'monthly':
                        $currentDate->addMonth();
                        break;
                    default:
                        $currentDate->addWeek();
                }
            }

            // Determine specific amounts for this installment
            $currentSaving = ($i === 1 && $savingCollectionType === 'as_first_installment')
                ? $totalSavingsForLoan
                : $savingPerInstallment;

            $currentCharges = ($i === 1)
                ? ($perInstCharges + $firstInstCharges)
                : $perInstCharges;

            // Resolve Capital & Interest
            if ($isSetupInstallment && $i === 1) {
                $currCap = 0;
                $currInt = 0;
            } else {
                if ($isReducing) {
                    $currInt = $outstandingBalance * $periodicRate;
                    $currCap = $emi - $currInt;

                    // Last installment adjustment
                    if ($i === $totalInstallmentCount) {
                        $currCap = $outstandingBalance;
                    }
                    $outstandingBalance -= $currCap;
                } else {
                    $currCap = $capitalPerMainInst;
                    $currInt = $interestPerMainInst;
                }
            }

            // Calculate Totals for this installment
            $totalAmount = round($currCap + $currInt + $currentSaving + $currentCharges, 2);

            Installments::create([
                'customer_loan_id' => $loan->id,
                'no' => $i,
                'type' => 'Normal',
                'due_date' => $currentDate->copy(),
                'collection_date' => $currentDate->copy(),
                'penalty_date' => $currentDate->copy(),

                // Amount Components
                'capital_amount' => round($currCap, 2),
                'interest_amount' => round($currInt, 2),
                'installment_amount' => round($currCap + $currInt, 2), // Base sum
                'penalty_amount' => 0,
                'saving_amount' => round($currentSaving, 2),
                'additional_charges_amount' => round($currentCharges, 2),
                'total_amount' => $totalAmount,

                // Tracking & Status
                'paid_total' => 0,
                'status' => 'pending',
                'panalty_status' => 'Not-Applied',
                'panalty_mode' => 'System',
                'last_panalty_date' => null,
                'panalty_count' => 0,

                // Initial Balances (Unpaid)
                'capital_balance' => round($currCap, 2),
                'interest_balance' => round($currInt, 2),
                'saving_balance' => round($currentSaving, 2),
                'addtional_charge_balance' => round($currentCharges, 2),
                'panalty_balance' => 0,
                'total_balance' => $totalAmount,

                'branch_id' => $loan->branch_id,
            ]);
        }

        // Update Loan Maturity Date
        $loan->update([
            'maturity_date' => $currentDate->format('Y-m-d'),
            'approval_end_date_time' => $currentDate->format('Y-m-d H:i:s'),
        ]);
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
    public function edit(CustomerLoan $customerLoan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCustomerLoanRequest $request, CustomerLoan $customerLoan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerLoan $customerLoan)
    {
        $userId = user_data('idUser');

        $customerLoan->update([
            'deleted_by' => $userId,
            'updated_by' => $userId,
        ]);

        // Soft delete associated charges
        $customerLoan->otherCharges()->update([
            'deleted_by' => $userId
        ]);
        $customerLoan->otherCharges()->delete();

        $customerLoan->delete();

        return redirect()->back()->with('success', 'Loan deleted successfully.');
    }

    /**
     * Handle Loan Creation Callback from Account Center
     */
    public function createFromApproval(\Illuminate\Http\Request $request)
    {
        \Illuminate\Support\Facades\Log::info('Account Center Create Loan Callback:', $request->all());

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $data = $request->input('data', $request->all());

            // Extract Loan Data
            // Assuming data keys are snake_case as sent in store()
            $loanData = [
                'loan_no' => $data['loan_no'] ?? null,
                'loan_type' => $data['loan_type'] ?? 'individual',
                'created_date_time' => Carbon::now()->toDateTimeString(),

                'customer_id' => $data['customer_id'] ?? null,
                'route_id' => $data['route_id'] ?? null,
                'center_id' => $data['center_id'] ?? null,
                'groups_id' => $data['groups_id'] ?? null,
                'product_id' => $data['product_id'] ?? null,
                'product_item_id' => $data['product_item_id'] ?? null,
                'product_code' => $data['product_code'] ?? null,

                'interest_method' => $data['interest_method'] ?? null,
                'loan_period_type' => $data['loan_period_type'] ?? null,
                'loan_period' => $data['loan_period'] ?? 0,
                'interest_period_type' => $data['interest_period_type'] ?? null,
                'interest_period' => $data['interest_period'] ?? 0,
                'interest_rate' => $data['interest_rate'] ?? 0,
                'collection_period_type' => $data['collection_period_type'] ?? null,
                'collection_duration' => $data['collection_duration'] ?? 0,
                'collection_date_type' => $data['collection_date_type'] ?? null,
                'first_collection_date' => $data['first_collection_date'] ?? null,
                'collection_day' => $data['collection_day'] ?? null,

                // Penalty
                'panelty_active_status' => $data['panelty_active_status'] ?? null,
                'panelty_method' => $data['panelty_method'] ?? null,
                'panelty_rate' => $data['panelty_rate'] ?? 0,
                'panelty_apply_type' => $data['panelty_apply_type'] ?? null,
                'panelty_start_after_days' => $data['panelty_start_after_days'] ?? 0,

                // Savings
                'saving_acount_status' => $data['saving_acount_status'] ?? null,
                'saving_amount_type' => $data['saving_amount_type'] ?? null,
                'saving_collection_type' => $data['saving_collection_type'] ?? null,
                'saving_amount' => $data['saving_amount'] ?? 0,
                'saving_amount_on_every_installments' => $data['saving_amount_on_every_installments'] ?? 0,
                'saving_account_monthly_interest' => $data['saving_account_monthly_interest'] ?? 0,

                'recovery_account_status' => $data['recovery_account_status'] ?? null,

                // Amounts
                'loan_amount' => $data['loan_amount'] ?? 0,
                'interest_amount' => $data['interest_amount'] ?? 0,
                'total_loan_amount' => $data['total_loan_amount'] ?? 0,
                'installment_amount' => $data['installment_amount'] ?? 0,
                'disburse_amount' => $data['disburse_amount'] ?? 0,

                // Charges
                'other_charges_total' => $data['other_charges_total'] ?? 0,
                'other_charges_on_disburse' => $data['other_charges_on_disburse'] ?? 0,
                'other_charges_on_first_installment' => $data['other_charges_on_first_installment'] ?? 0,
                'other_charges_on_every_installments' => $data['other_charges_on_every_installments'] ?? 0,
                'total_additional_charge' => $data['total_additional_charge'] ?? 0,
                'total_panalty_amount' => 0,
                'total_paid_amount' => 0,

                // Balances
                'total_loan_balance' => $data['total_loan_balance'] ?? 0,
                'capital_balance' => $data['capital_balance'] ?? 0,
                'interest_balance' => $data['interest_balance'] ?? 0,
                'panalty_balance' => 0,
                'other_charges_balance' => $data['other_charges_balance'] ?? 0,
                'additional_charges_balance' => $data['additional_charges_balance'] ?? 0,
                'collectable_savings_balance' => $data['collectable_savings_balance'] ?? 0,
                'total_balance' => $data['total_balance'] ?? 0,

                'loan_status' => 'pending-disburse',

                'lending_officer_id' => $data['lending_officer_id'] ?? null,
                'recovery_officer_id' => $data['collecting_officer_id'] ?? $data['recovery_officer_id'] ?? null,

                'branch_id' => $data['branch_id'] ?? $data['branchId'] ?? session('branch_id'),
                'created_by' =>  user_data('idUser'),  // System                                                                                                                                                                                                                                                       
                'updated_by' =>  user_data('idUser'),
            ];

            $customerLoan = CustomerLoan::create($loanData);

            // Create Loan Other Charges records
            $loanCharges = $data['loan_charges'] ?? [];
            if (!empty($loanCharges)) {
                foreach ($loanCharges as $charge) {
                    LoanOtherCharges::create([
                        'customer_loan_id' => $customerLoan->id,
                        'type' => 'when_loan_created',
                        'description' => $charge['description'],
                        'deducton_type' => $charge['deduction_type'] ?? $charge['deducton_type'],
                        'amount' => $charge['amount'],
                        'date_time' => now(),
                        'created_by' => $data['userId'] ?? null,
                    ]);
                }
            } else {
                // Fallback: re-fetch from product
                $product = Product::with('additional_charges')->find($loanData['product_id']);
                if ($product && $product->additional_charges) {
                    foreach ($product->additional_charges as $charge) {
                        $amount = (strtolower($charge->value_type) === 'percentage')
                            ? round((float)$loanData['loan_amount'] * ((float)$charge->value / 100), 2)
                            : round((float)$charge->value, 2);

                        LoanOtherCharges::create([
                            'customer_loan_id' => $customerLoan->id,
                            'type' => 'when_loan_created',
                            'description' => $charge->description,
                            'deducton_type' => $charge->deduction_type,
                            'amount' => $amount,
                            'date_time' => now(),
                            'created_by' => $data['userId'] ?? null,
                        ]);
                    }
                }
            }

            // 2. Guarantors (Dynamic Array Support)
            if (!empty($data['guarantors']) && is_array($data['guarantors'])) {
                foreach ($data['guarantors'] as $g) {
                    if (isset($g['customer_id'])) {
                        LoanGuarantor::create([
                            'customer_loan_id' => $customerLoan->id,
                            'customer_id' => $g['customer_id'],
                            'type' => $g['type'] ?? 'separate',
                            'status' => 'active'
                        ]);
                    }
                }
            } elseif (!empty($data['guarantor_id'])) {
                // Fallback for single guarantor
                LoanGuarantor::create([
                    'customer_loan_id' => $customerLoan->id,
                    'customer_id' => $data['guarantor_id'],
                    'type' => $data['guarantor_type'] ?? 'cross_customer',
                    'status' => 'active'
                ]);
            }

            // Handle Guarantor Documents if present in payload
            if (!empty($data['guarantor_documents']) && is_array($data['guarantor_documents'])) {
                foreach ($data['guarantor_documents'] as $docName => $docUrl) {
                    // Avoid object keys if they are somehow passed, ensure string
                    if (is_string($docUrl)) {
                        $prettyName = ucwords(str_replace('_', ' ', (string)$docName));
                        LoanDocument::create([
                            'customer_loan_id' => $customerLoan->id,
                            'name' => "Guarantor: " . $prettyName,
                            'path' => $docUrl,
                        ]);
                    }
                }
            }

            // 3. Documents
            if (!empty($data['loan_documents']) && is_array($data['loan_documents'])) {
                foreach ($data['loan_documents'] as $docName => $docUrl) {
                    if (is_string($docUrl) && !str_starts_with($docName, 'base64_')) {
                        LoanDocument::create([
                            'customer_loan_id' => $customerLoan->id,
                            'name' => $docName,
                            'path' => $docUrl,
                        ]);
                    }
                }
            }

            // 4. Installments
            // We need 'first_collection_date' and 'collection_period'
            // If passed in data.
            $firstCollectionDate = $data['first_collection_date'] ?? now()->format('Y-m-d'); // Fallback if missing?
            $collectionPeriod = $data['collection_duration'] ?? 0;
            $installmentAmount = $data['installment_amount'] ?? 0;

            // Re-use createInstallments logic if available or replicate simplified version
            // For now calling the method we saw in store() context
            $this->createInstallments($customerLoan, $firstCollectionDate, $collectionPeriod, $installmentAmount, $request);

            // 5. Logs
            LoanLogs::create([
                'customer_loan_id' => $customerLoan->id,
                'date_time' => now(),
                'type' => 'create',
                'description' => 'Loan Application Approved & Created from Account Center.',
                'amount' => $loanData['loan_amount'],
            ]);

            // Sync calculated fields for performance (arrears/due)
            $customerLoan->syncCalculatedFields();

            \Illuminate\Support\Facades\DB::commit();

            activity()
                ->performedOn($customerLoan)
                ->withProperties($data)
                ->log('Loan Application Approved & Created from Account Center.');

            return response()->json(['success' => true, 'message' => 'Loan created successfully from approval', 'id' => $customerLoan->id]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Callback Loan Create Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to create loan: ' . $e->getMessage()], 500);
        }
    }
    /**
     * Generate Loan Schedule (Backend Logic)
     */
    public function generateSchedule(\Illuminate\Http\Request $request)
    {
        try {
            $loanAmount = (float) $request->input('loan_amount', 0);
            $interestRate = (float) $request->input('interest_rate', 0);
            $loanPeriod = (float) $request->input('loan_period', 0); // Month count
            $collectionPeriod = (int) $request->input('collection_period', 0); // Installment count
            $startDateStr = $request->input('first_collection_date');
            $productId = (int) $request->input('product_id');
            $productItemId = $request->input('product_item_id') ? (int) $request->input('product_item_id') : null;

            $schedule = $this->loanScheduleService->generate(
                $loanAmount,
                $interestRate,
                $loanPeriod,
                $collectionPeriod,
                $startDateStr,
                $productId,
                $productItemId
            );

            return response()->json($schedule);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Schedule Generation Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate schedule: ' . $e->getMessage()
            ], 500);
        }
    }


    /**
     * Preview Loan Number based on settings
     */
    public function previewLoanNumber(\Illuminate\Http\Request $request)
    {
        $loanNo = $this->generateLoanNumber($request);
        return response()->json(['success' => true, 'loanCode' => $loanNo]);
    }

    /**
     * Generate Dynamic Loan Number based on AppSettings format.
     * Uses Eloquent models for all token resolution.
     */
    private function generateLoanNumber($requestOrBranchId = null)
    {
        
        $settings = AppSettings::first();
        $formatString = $settings->loan_no_format ?? '';
        $separator = $settings->loan_no_format_separator ?? 'none';
        $autoStart = (int) ($settings->loan_no_format_auto_no ?? 1);

        if ($separator === 'none') {
            $separator = '';
        }

        // Fallback if no format configured
        if (empty($formatString)) {
            $loanMax = CustomerLoan::max('id') + 1;
            return 'LN-' . str_pad($loanMax, 5, '0', STR_PAD_LEFT);
        }

        // --- Resolve request data ---
        $request = $requestOrBranchId instanceof \Illuminate\Http\Request ? $requestOrBranchId : null;
        $branchId = $request ? ($request->input('branch_id') ?? session('branch_id')) : (is_numeric($requestOrBranchId) ? $requestOrBranchId : session('branch_id'));
        $customerId = $request ? $request->input('customer_id') : null;
        $routeId = $request ? $request->input('route_id') : null;
        $centerId = $request ? $request->input('center_id') : null;
        $groupId = $request ? $request->input('group_id') : null;
        $productId = $request ? $request->input('product_id') : null;

        // --- Auto_Id: global loan sequence ---
        $loanMax = CustomerLoan::max('id') + 1;
        $autoId = str_pad($autoStart + $loanMax - 1, 5, '0', STR_PAD_LEFT);

        // --- Branch_No ---
        $branchCode = '00';

        $target_id = session('branch_id');

        // Filter the array to find the matching branch
        $current_branch = array_filter(user_data('branches'), function ($branch) use ($target_id) {
            return $branch['idBranch'] == $target_id;
        });

        // Get the first match (array_filter returns an array of matches)
        $branch = reset($current_branch);
        $branchCode = $branch['Branch_Code'];

        // --- Root_Name (route name) ---
        $routeName = '';
        $route = $routeId ? Route::find($routeId) : null;
        if ($route) {
            $routeName = $route->route_name ?? '';
        }

        // --- Center_No ---
        $centerNo = '';
        $center = $centerId ? Center::find($centerId) : null;
        if ($center) {
            $centerNo = $center->center_code ?? str_pad($center->id, 3, '0', STR_PAD_LEFT);
        }

        // --- Group_No ---
        $groupNo = '';
        $group = $groupId ? Group::find($groupId) : null;
        if ($group) {
            $groupNo = $group->group_code ?? str_pad($group->id, 3, '0', STR_PAD_LEFT);
        }

        // --- Product_Code ---
        $productCode = '';
        $product = $productId ? Product::find($productId) : null;
        if ($product) {
            $productCode = $product->product_code ?? '';
        }

        // --- Customer_No (customer code) ---
        $customerNo = '';
        $customer = $customerId ? Customer::find($customerId) : null;
        if ($customer) {
            $customerNo = $customer->customer_code ?? str_pad($customer->id, 3, '0', STR_PAD_LEFT);
            // Resolve routeId from customer if not provided
            if (!$routeId && $customer->route_id) {
                $routeId = $customer->route_id;
                $route = Route::find($routeId);
                if ($route) {
                    $routeName = $route->route_name ?? '';
                }
            }
        }

        // --- Customer_Loan_Count ---
        $customerLoanCount = 0;
        if ($customerId) {
            $customerLoanCount = CustomerLoan::where('customer_id', $customerId)->count();
        }

        // --- Customer_NIC ---
        $customerNic = '';
        if ($customer) {
            $customerNic = $customer->new_nic ?? $customer->old_nic ?? '';
        }

        // --- Center_Customer_Count ---
        $centerCustomerCount = 0;
        if ($centerId) {
            $centerCustomerCount = GroupHasCustomer::whereHas('group', function ($q) use ($centerId) {
                $q->where('center_id', $centerId);
            })->distinct('customer_id')->count('customer_id');
        }

        // --- RootWise_Count (route-wise loan count) ---
        $routeWiseLoanCount = 0;
        if ($routeId) {
            $routeWiseLoanCount = CustomerLoan::where('route_id', $routeId)->count();
        }

        // --- Monthly_Count ---
        $monthlyCount = CustomerLoan::whereYear('created_date_time', date('Y'))
            ->whereMonth('created_date_time', date('m'))
            ->count();

        // --- Token Map ---
        $tokenMap = [
            'Loan_Pref'              => 'LN',
            'Branch_No'              => $branchCode,
            'Root_Name'              => $routeName,
            'Center_No'              => $centerNo,
            'Center_Customer_Count'  => str_pad($centerCustomerCount + 1, 3, '0', STR_PAD_LEFT),
            'Group_No'               => $groupNo,
            'Product_Code'           => $productCode,
            'Customer_No'            => $customerNo,
            'Customer_Loan_Count'    => str_pad($customerLoanCount + 1, 2, '0', STR_PAD_LEFT),
            'Auto_Id'                => $autoId,
            'RootWise_Count'         => str_pad($routeWiseLoanCount + 1, 3, '0', STR_PAD_LEFT),
            'Customer_NIC'           => $customerNic,
            'Year'                   => date('Y'),
            'Monthly_Count'          => str_pad($monthlyCount + 1, 3, '0', STR_PAD_LEFT),
        ];

        // --- Parse format: split by separator, resolve each token, rejoin ---
        if ($separator !== '' && str_contains($formatString, $separator)) {
            $tokens = explode($separator, $formatString);
        } else {
            $tokens = $formatString !== '' ? [$formatString] : [];
        }

        $lengthsMap = $settings->loan_token_lengths ?? [];

        $resolvedParts = array_map(function ($token) use ($tokenMap, $lengthsMap) {
            $token = trim($token);
            $tokenName = $token;
            $length = isset($lengthsMap[$tokenName]) ? (int)$lengthsMap[$tokenName] : 0;

            $val = $tokenMap[$tokenName] ?? $tokenName;

            if ($length > 0) {
                return str_pad($val, $length, '0', STR_PAD_LEFT);
            }

            return $val;
        }, $tokens);

        $loanNo = implode($separator, $resolvedParts);

        // Fallback if empty
        if (empty($loanNo)) {
            $loanNo = 'LN-' . str_pad(CustomerLoan::max('id') + 1, 5, '0', STR_PAD_LEFT);
        }

        return $loanNo;
    }
    /**
     * Helper to optimize image and convert to Base64
     */
    private function optimizeAndToBase64($file)
    {
        try {
            $path = $file->getRealPath();
            $mime = $file->getMimeType();

            // Create image resource based on mime type
            if ($mime === 'image/jpeg' || $mime === 'image/jpg') {
                $image = imagecreatefromjpeg($path);
            } elseif ($mime === 'image/png') {
                $image = imagecreatefrompng($path);
            } else {
                // If not an image (e.g. PDF), just return base64 of original content
                return base64_encode(file_get_contents($path));
            }

            if (!$image) return base64_encode(file_get_contents($path));

            // Resize if width > 1024
            $width = imagesx($image);
            $height = imagesy($image);
            $maxWidth = 1024;

            if ($width > $maxWidth) {
                $newWidth = $maxWidth;
                $newHeight = intval($height * ($maxWidth / $width));
                $newImage = imagecreatetruecolor($newWidth, $newHeight);

                // Preserve transparency for PNG
                if ($mime === 'image/png') {
                    imagealphablending($newImage, false);
                    imagesavealpha($newImage, true);
                }

                imagecopyresampled($newImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                imagedestroy($image);
                $image = $newImage;
            }

            // Capture output buffer
            ob_start();
            if ($mime === 'image/png') {
                imagepng($image);
            } else {
                imagejpeg($image, null, 75); // 75% Quality
            }
            $data = ob_get_clean();
            imagedestroy($image);

            return base64_encode($data);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning("Image optimization failed: " . $e->getMessage());
            return base64_encode(file_get_contents($file->getRealPath()));
        }
    }


    private function fetchUserData($userId)
    {
        $data = $this->accountCenterService->getUserData($userId);

        if ($data && isset($data['user']) && is_array($data['user']) && !empty($data['user'])) {
            return (object) $data['user'][0];
        }

        return null;
    }
}
