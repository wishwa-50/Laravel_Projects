<div class="leftside-menu">
    <!-- Mobile Profile Header -->
    <div class="d-lg-none p-3 border-bottom mb-2 bg-light rounded-4 mx-2 mt-2 shadow-sm">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ ($companyItem && $companyItem->Logo) ? asset('storage/' . $companyItem->Logo) : asset('assets/images/users/avatar-1.jpg') }}" class="rounded-circle border border-2 border-white shadow-sm" style="width: 48px; height: 48px; object-fit: cover;">
                <div>
                    <h6 class="mb-0 fw-bold text-dark">{{ user_data('full_name') }}</h6>
                    <span class="text-muted" style="font-size: 11px;">Admin User</span>
                </div>
            </div>
            <button type="button" class="btn btn-light rounded-circle p-2 shadow-sm border-0 close-mobile-menu" style="width: 36px; height: 36px;">
                <i class="ri-close-line fs-5"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Branch Switcher -->
    <div class="d-lg-none px-3 mb-3">
        @if (session('branch_access') === 1)
        <div class="bg-indigo-50 p-2 rounded-3 border border-indigo-100">
            <div class="d-flex align-items-center gap-2 mb-1">
                <i class="ri-building-2-fill text-primary"></i>
                <span class="small fw-bold text-primary">Active Branch</span>
            </div>
            <select class="form-select form-select-sm border-0 bg-transparent fw-medium p-0 focus-none mobile-branch-select" style="font-size: 13px;">
                @if(isset($branch))
                @foreach ($branch as $item)
                <option value="{{ $item['idBranch'] }}" {{ session('branch_id') == $item['idBranch'] ? 'selected' : '' }}>
                    {{ $item['Name'] }}
                </option>
                @endforeach
                @endif
            </select>
        </div>
        @else
        <div class="bg-light p-2 rounded-3 border border-gray-200">
            <span class="small fw-bold text-muted d-block mb-1">Current Branch</span>
            <div class="d-flex align-items-center gap-2 text-dark fw-medium" style="font-size: 13px;">
                <i class="ri-building-2-line"></i>
                {{ session('branch_name') }}
            </div>
        </div>
        @endif
    </div>

    <!-- Brand Logo (Desktop) -->
    <div class="logo-box mb-4 d-none d-lg-flex justify-content-center">
        <a href="/" class="logo-link d-flex align-items-center gap-3 text-decoration-none px-3">
            @if ($logo)
            <img src="{{ $logo }}" class="logo-img shadow-sm rounded-circle" alt="Logo" style="height: 42px; width: 42px;">
            @else
            <img src="https://accountcenter.asipiya.com/asipiya.svg" class="logo-img" alt="Logo" style="height: 42px; width: 42px;">
            @endif
            <div class="d-flex flex-column justify-content-center logo-text-section">
                <span class="fw-bolder text-dark tracking-tight lh-1 text-truncate" style="font-family: 'Outfit', sans-serif; font-size: 1.1rem; max-width: 180px;">
                    {{ user_data()['company']['Company_Name'] ?? 'Asipiya' }}
                </span>
                <span class="text-muted small fw-medium" style="font-size: 0.75rem;">Leasing Center</span>
            </div>
        </a>
    </div>

    <!-- Sidebar -left -->
    <div class="h-100" id="leftside-menu-container">
        <!--- Sidemenu -->
        <ul class="side-nav">
            @php $isHeadOffice = session('head_branch') == session('branch_id'); @endphp

            @if (!$isHeadOffice)
            <li class="side-nav-item mt-2">
                <a href="/" class="side-nav-link {{ Request::is('/') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span> Dashboard </span>
                </a>
            </li>
<!-- 
            @hasPrivilege('CREATE_ROUTE')
            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#sidebarFieldOps" aria-expanded="false" aria-controls="sidebarFieldOps" class="side-nav-link {{ Request::is('field-structure*', 'field-ops-admin*') ? 'active' : '' }}">
                    <i class="bi bi-geo-alt"></i>
                    <span> Field Operations </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('field-structure*', 'field-ops-admin*') ? 'show' : '' }}" id="sidebarFieldOps" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">
                        <li class="mt-2"><a href="{{ route('field-ops-admin.index') }}" class="{{ Request::routeIs('field-ops-admin.index') ? 'active' : '' }}">Field Structure</a></li>
                        <li class="mt-2"><a href="{{ route('field-structure.history') }}" class="{{ Request::routeIs('field-structure.history') ? 'active' : '' }}">Field Structure History</a></li>
                        <li class="mt-2"><a href="{{ route('field-ops-admin.all-schedules') }}" class="{{ Request::routeIs('field-ops-admin.all-schedules') ? 'active' : '' }}">All Schedules</a></li>
                    </ul>
                </div>
            </li>
            @endhasPrivilege -->

            @hasPrivilege('VIEW_PRODUCT')
            <li class="side-nav-item mt-2">
                <div class="collapse {{ Request::is('product*', 'viewproduct*') ? 'show' : '' }}" id="sidebarLoanProducts" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">
                        @hasPrivilege('ADD_PRODUCT')
                        <li class="mt-2"><a href="{{ route('product.create') }}" class="{{ Request::is('product*') ? 'active' : '' }}">Create Product</a></li>
                        @endhasPrivilege
                        <li class="mt-2"><a href="{{ route('product.index') }}" class="{{ Request::is('viewproduct*') ? 'active' : '' }}">Product List</a></li>
                    </ul>
                </div>
            </li>
            @endhasPrivilege

            @hasPrivilege('VIEW_CUSTOMER')
            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#sidebarCustomerMgmt" aria-expanded="false" aria-controls="sidebarCustomerMgmt" class="side-nav-link {{ Request::is('customers*', 'kyc*', 'showblacklistcustomers*', 'blacklist-management*', 'showcustomerssaving*', 'showcustomersrecovery*', 'insurance*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span> Customer Management </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('customers*', 'kyc*', 'showblacklistcustomers*', 'blacklist-management*', 'showcustomerssaving*', 'showcustomersrecovery*', 'insurance*') ? 'show' : '' }}" id="sidebarCustomerMgmt" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">
                        @hasPrivilege('ADD_CUSTOMER')
                        <li class="mt-2"><a href="{{ route('customers.create') }}" class="{{ Request::routeIs('customers.create') ? 'active' : '' }}">Add Customer</a></li>
                        <li class="mt-2"><a href="{{ route('customer-drafts.index') }}" class="{{ Request::routeIs('customer-drafts.index') ? 'active' : '' }}">Customer Draft</a></li>
                        @endhasPrivilege
                        <li class="mt-2"><a href="{{ route('customers.index') }}" class="{{ Request::routeIs('customers.index') ? 'active' : '' }}">Customer List</a></li>
                        @hasPrivilege('VIEW_BLACKLIST_CUSTOMER')
                        <li class="mt-2"><a href="{{ route('customers.blacklist_management') }}" class="{{ Request::is('blacklist-management*') ? 'active' : '' }}">Blacklist Management</a></li>
                        @endhasPrivilege
                        @hasPrivilege('CUSTOMER_SAVING_ACC')
                        <li class="mt-2">
                            <a href="{{ route('saving_accounts.index') }}"
                                class="{{ Request::is('saving-accounts*') ? 'active' : '' }}">
                                Savings Accounts
                            </a>
                        </li>

                        <li class="mt-2"><a href="/showcustomersrecovery" class="{{ Request::is('showcustomersrecovery*') ? 'active' : '' }}">Recovery Accounts</a></li>
                        @endhasPrivilege
                        @hasPrivilege('INSURANCE')
                        <li class="mt-2"><a href="/insurance" class="{{ Request::is('insurance*') ? 'active' : '' }}">Insurance Management</a></li>
                        @endhasPrivilege
                    </ul>
                </div>
            </li>
            @endhasPrivilege

            @hasPrivilege('PENDING_LOAN')
            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#leasingPartners" aria-expanded="false" aria-controls="leasingPartners" class="side-nav-link {{ Request::is('customer-loans*', 'pending_approval*', 'loan_disbursement*') ? 'active' : '' }}">
                    <i class="bi bi-node-plus"></i>
                    <span> Leasing Partners </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('suppliers*', 'valuation-companies*', 'for-insurance-lease-companies*', 'vehicle-yards*', 'seizers*', 'auction-companies*') ? 'show' : '' }}" id="leasingPartners" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">
                        @hasPrivilege('CREATE_LOAN')
                        <li class="mt-2">
                            <a href="{{ route('suppliers.create') }}" class="{{ Request::routeIs('suppliers.*') ? 'active' : '' }}">
                                Suppliers
                            </a>
                        </li>
                        @endhasPrivilege

                        @hasPrivilege('CREATE_LOAN')
                        <li class="mt-2"><a href="{{ route('seizers.create') }}" class="{{ Request::routeIs('seizers.create') ? 'active' : '' }}">Seizers</a></li>
                        @endhasPrivilege
                        
                

                        @hasPrivilege('CREATE_LOAN')
                        <li class="mt-2"><a href="{{ route('introducers.create') }}" class="{{ Request::routeIs('introducers.create') ? 'active' : '' }}">Introducers/Brokers</a></li>
                        @endhasPrivilege

                        @hasPrivilege('CREATE_LOAN')
                        <li class="mt-2">
                            <a href="{{ route('valuation-companies.create') }}" class="{{ Request::routeIs('valuation-companies.*') ? 'active' : '' }}">
                                Valuation Companies
                            </a>
                        </li>                        
                        @endhasPrivilege

                          @hasPrivilege('CREATE_LOAN')
                        <li class="mt-2">
                            <a href="{{ route('for-insurance-lease-companies.create') }}" class="{{ Request::routeIs('for-insurance-lease-companies.*') ? 'active' : '' }}">
                                Insurance Companies
                            </a>
                        </li>                        
                        @endhasPrivilege

                        @hasPrivilege('CREATE_LOAN')
                        <li class="mt-2"><a href="{{ route('auction-companies.create') }}" class="{{ Request::routeIs('auction-companies.create') ? 'active' : '' }}">Auction Companies</a></li>
                        @endhasPrivilege
                        

                        @hasPrivilege('CREATE_LOAN')
                        <li class="mt-2"><a href="{{ route('vehicle-yards.create') }}" class="{{ Request::routeIs('vehicle-yards.create') ? 'active' : '' }}">Vehicle Yards</a></li>
                        @endhasPrivilege

                        
                    </ul>
                </div>
            </li>
            @endhasPrivilege

            @hasPrivilege('PENDING_LOAN')
            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#newLeasingProcess" aria-expanded="false" aria-controls="newLeasingProcess" class="side-nav-link {{ Request::is('customer-loans*', 'pending_approval*', 'loan_disbursement*') ? 'active' : '' }}">
                    <i class="bi bi-file-plus"></i>
                    <span> New Leasing Process </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('customer-loans*', 'pending_approval*', 'loan_disbursement*') ? 'show' : '' }}" id="newLeasingProcess" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">
                        @hasPrivilege('CREATE_LOAN')
                        <li class="mt-2"><a href="{{ route('finance-leases.create') }}" class="{{ Request::routeIs('finance-leases.create') ? 'active' : '' }}">New Leasing Application</a></li>
                        @endhasPrivilege
                        <li class="mt-2"><a href="{{ route('finance-leases.drafts') }}" class="{{ Request::is('finance-leases/drafts*') ? 'active' : '' }}">Draft Leasing Application</a></li>

                        <li class="mt-2"><a href="{{ route('finance-lease.pending') }}" class="{{ Request::is('finance-lease.pending') ? 'active' : '' }}">Leasing Approval Queue</a></li>
                        @hasPrivilege('LOAN_DISBURSEMENT')
                        <li class="mt-2"><a href="{{ route('loan-disbursement.index') }}" class="{{ Request::is('loan-disbursement*') ? 'active' : '' }}">Leasing Disbursement</a></li>
                        @endhasPrivilege
                    </ul>
                </div>
            </li>
            @endhasPrivilege

            @hasPrivilege('CURRENT_LOANS')
            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#sidebarLoanMgmt" aria-expanded="false" aria-controls="sidebarLoanMgmt" class="side-nav-link {{ Request::is('payment_step_1*', 'loan_reschedule*', 'view-loan-fulldetails*') || Request::routeIs('loan.active-loans') ? 'active' : '' }}">
                    <i class="bi bi-currency-dollar"></i>
                    <span> Leasing Management </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('payment_step_1*', 'loan_reschedule*', 'view-loan-fulldetails*') || Request::routeIs('loan.active-loans') ? 'show' : '' }}" id="sidebarLoanMgmt" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">

                        <li class="mt-2"><a href="{{ route('finance-lease.active-loans') }}" class="{{ Request::routeIs('finance-lease.active-loans') ? 'active' : '' }}">Active Leases</a></li>

                        <li class="mt-2"><a href="#" class="">Write-Off Management</a></li>
                        @hasPrivilege('LOAN_RESCHEDULE')
                        <li class="mt-2"><a href="/loan_reschedule" class="{{ Request::is('loan_reschedule*') ? 'active' : '' }}">Lease Reschedule</a></li>
                        @endhasPrivilege
                        @hasPrivilege('FULL_LOAN_DETAIL')
                        <li class="mt-2"><a href="{{ route('loan.index') }}" class="{{ Request::routeIs('loan.index') ? 'active' : '' }}">Leases List</a></li>
                        @endhasPrivilege
                    </ul>
                </div>
            </li>
            @endhasPrivilege

            @hasPrivilege('VIEW_PAYMENT')
            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#sidebarCollections" aria-expanded="false" aria-controls="sidebarCollections" class="side-nav-link {{ Request::is('payment*', 'bulk_repayment*', 'loan_settlement*', 'viewpayment*') && !Request::is('payment_step_1*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span> Collections and Payments </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('payment*', 'bulk_repayment*', 'loan_settlement*', 'viewpayment*', 'customer-payments*') && !Request::is('payment_step_1*') ? 'show' : '' }}" id="sidebarCollections" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">
                        @hasPrivilege('ADD_REPAYMENT')
                        <li class="mt-2"><a href="{{ route('customer-payments.index') }}" class="{{ Request::routeIs('customer-payments.index') ? 'active' : '' }}">Single Repayment</a></li>
                        @endhasPrivilege
                        @hasPrivilege('BULK_REPAYMENT')
                        <li class="mt-2">
                            <a href="{{ route('customer-bulk-payments.index') }}"
                                class="{{ Request::routeIs('customer-bulk-payments.*') ? 'active' : '' }}">
                                Bulk Repayment
                            </a>
                        </li>
                        @endhasPrivilege
                        @hasPrivilege('LOAN_SETTLEMENT')
                        <li class="mt-2"><a href="/loan_settlement" class="{{ Request::is('loan_settlement*') ? 'active' : '' }}">Manual Loan Settlement</a></li>
                        @endhasPrivilege
                        <li class="mt-2">
                            <a href="/viewpayment" class="{{ Request::is('viewpayment*') ? 'active' : '' }}">
                                Repayment History
                            </a>
                        </li>

                    </ul>
                </div>
            </li>
            @endhasPrivilege

            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#sidebarApprovals" aria-expanded="false" aria-controls="sidebarApprovals" class="side-nav-link {{ Request::is('universal-approvals*', 'pending_approval*', 'approved_history*') ? 'active' : '' }}">
                    <i class="bi bi-check2-all"></i>
                    <span> Approvals & Workflow </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('universal-approvals*', 'pending_approval*', 'approved_history*') ? 'show' : '' }}" id="sidebarApprovals" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">
                        <li class="mt-2"><a href="{{ route('universal-approval.pending') }}" class="{{ Request::is('universal-approvals/pending*') ? 'active' : '' }}">Pending Approvals</a></li>
                        <li class="mt-2"><a href="{{ route('universal-approval.history') }}" class="{{ Request::is('universal-approvals/history*') ? 'active' : '' }}">Approval History</a></li>
                    </ul>
                </div>
            </li>

            @hasPrivilege('MAIN_REPORTS_DASHBOARD')
            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#sidebarReports" aria-expanded="{{ Request::is('portfolio_performance*', 'loan-report*', 'daily_repayment_sheet*', 'par*', 'report/*') ? 'true' : 'false' }}" aria-controls="sidebarReports" class="side-nav-link {{ Request::is('portfolio_performance*', 'loan-report*', 'daily_repayment_sheet*', 'par*', 'report/*') ? 'active' : '' }}">
                    <i class="bi bi-pie-chart"></i>
                    <span> Reports & Analytics </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('portfolio_performance*', 'loan-report*', 'daily_repayment_sheet*', 'par*', 'report/*') ? 'show' : '' }}" id="sidebarReports" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level" id="reportsAccordion1">
                        {{-- Main Reports --}}
                        <li class="side-nav-item mt-2">
                            <a data-bs-toggle="collapse" href="#minibarMainReports" aria-expanded="{{ Request::is('report/portfolio_performance*', 'report/disbursement-analysis-report*', 'report/repayment-analysis-report*', 'report/field-unit-risk-and-performance*') ? 'true' : 'false' }}" class="side-nav-link {{ Request::is('report/portfolio_performance*', 'report/disbursement-analysis-report*', 'report/repayment-analysis-report*', 'report/field-unit-risk-and-performance*') ? 'active' : '' }}">
                                <span> Main Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse {{ Request::is('report/portfolio_performance*', 'report/disbursement-analysis-report*', 'report/repayment-analysis-report*', 'report/field-unit-risk-and-performance*') ? 'show' : '' }}" id="minibarMainReports" data-bs-parent="#reportsAccordion1">
                                <ul class="side-nav-third-level">
                                    <li class="{{ Request::is('report/portfolio_performance*') ? 'menuitem-active' : '' }} mt-2"><a href="/report/portfolio_performance" class="{{ Request::is('report/portfolio_performance*') ? 'active' : '' }}">Loan Portfolio Overview</a></li>
                                    @hasPrivilege('LOAN_DISBURSEMENT_PERFORMANCE')
                                    <li class="{{ Request::is('report/disbursement-analysis-report*') ? 'menuitem-active' : '' }} mt-2"><a href="/report/disbursement-analysis-report" class="{{ Request::is('report/disbursement-analysis-report*') ? 'active' : '' }}">Disbursement Analysis</a></li>
                                    @endhasPrivilege
                                    <li class="{{ Request::is('report/repayment-analysis-report*') ? 'menuitem-active' : '' }} mt-2"><a href="/report/repayment-analysis-report" class="{{ Request::is('report/repayment-analysis-report*') ? 'active' : '' }}">Repayment Analysis</a></li>
                                    @hasPrivilege('PREDICTION_REPORT')
                                    <li class="{{ Request::is('report/field-unit-risk-and-performance*') ? 'menuitem-active' : '' }} mt-2"><a href="/report/field-unit-risk-and-performance" class="{{ Request::is('report/field-unit-risk-and-performance*') ? 'active' : '' }}">Field Unit Risk and Performance</a></li>
                                    @endhasPrivilege
                                    <!-- <li class="mt-2"><a href="#">Field Unit Performance</a></li>
                                    <li class="mt-2"><a href="#">Field Unit Loan Dashboard</a></li>
                                    <li class="mt-2"><a href="#">Field Unit Payment Dashboard</a></li>
                                    <li class="mt-2"><a href="#">Field Unit Arrears Dashboard</a></li>
                                    <li class="mt-2"><a href="#">Field Unit Portfolio Dashboard</a></li> -->
                                    <li class="mt-2"><a href="#">Product Performance Dashboard</a></li>
                                </ul>
                            </div>
                        </li>

                        {{-- Payment Reports --}}
                        @hasPrivilege('PAYMENT_DETAIL_REPORT')
                        <li class="side-nav-item mt-2">
                            <a data-bs-toggle="collapse" href="#minibarPaymentReports" aria-expanded="false" class="side-nav-link">
                                <span> Payment Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="minibarPaymentReports" data-bs-parent="#reportsAccordion1">
                                <ul class="side-nav-third-level">
                                    @hasPrivilege('DAILY_COLLECTION_SHEET')
                                    <li class="mt-2"><a href="/daily_repayment_sheet">Monthly Collection Sheet</a></li>
                                    <li class="mt-2"><a href="/daily_repayment_sheet_lasantha">Daily Collection Sheet</a></li>
                                    @endhasPrivilege
                                    <li class="mt-2"><a href="#">Repayment History</a></li>
                                    @hasPrivilege('COLLECTOR_WISE_COLLECTION')
                                    <li class="mt-2"><a href="/collection">Collector-wise Collection</a></li>
                                    @endhasPrivilege
                                </ul>
                            </div>
                        </li>
                        @endhasPrivilege

                        {{-- Arrears Reports --}}
                        <li class="side-nav-item mt-2">
                            <a data-bs-toggle="collapse" href="#minibarArrearsReports" aria-expanded="false" class="side-nav-link">
                                <span> Arrears Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="minibarArrearsReports" data-bs-parent="#reportsAccordion1">
                                <ul class="side-nav-third-level">
                                    @hasPrivilege('PAR_WEEKLY')
                                    <li class="mt-2"><a href="/par_weekly">PAR - Weekly</a></li>
                                    @endhasPrivilege
                                    @hasPrivilege('PAR_MONTHLY')
                                    <li class="mt-2"><a href="/par">PAR - Monthly</a></li>
                                    @endhasPrivilege
                                    <li class="mt-2"><a href="/arrears">Loan in Arrears</a></li>
                                    <li class="mt-2"><a href="#">Arrears Aging Report</a></li>
                                </ul>
                            </div>
                        </li>

                        {{-- Sub Reports --}}
                        <li class="side-nav-item mt-2">
                            <a data-bs-toggle="collapse" href="#minibarSubReports" aria-expanded="false" class="side-nav-link">
                                <span> Sub Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="minibarSubReports" data-bs-parent="#reportsAccordion1">
                                <ul class="side-nav-third-level">
                                    <li class="mt-2"><a href="/report/penalty-deduction">Loan Additional Chargers</a></li>
                                    <li class="mt-2"><a href="#">Saving Balance Report</a></li>
                                    <li class="mt-2"><a href="#">Recovery Account Balance Report</a></li>
                                    @hasPrivilege('FULL_LOAN_DETAIL')
                                    <li class="mt-2"><a href="/AllLoanDetailReport">Loan Detail Report</a></li>
                                    @endhasPrivilege
                                    @hasPrivilege('LOAN_SUMMARY')
                                    <li class="mt-2"><a href="/loansummaryreport">Loan Summary Report</a></li>
                                    @endhasPrivilege
                                    @hasPrivilege('SMS_HISTORY')
                                    <li class="mt-2"><a href="#">SMS Log Report</a></li>
                                    @endhasPrivilege
                                </ul>
                            </div>
                        </li>

                        {{-- Customer Reports --}}
                        <li class="side-nav-item mt-2">
                            <a data-bs-toggle="collapse" href="#minibarCustomerReports" aria-expanded="false" class="side-nav-link">
                                <span> Customer Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="minibarCustomerReports" data-bs-parent="#reportsAccordion1">
                                <ul class="side-nav-third-level">
                                    <li class="mt-2"><a href="#">Customer Master report</a></li>
                                    <li class="mt-2"><a href="#">Blacklist History</a></li>
                                    <li class="mt-2"><a href="#">Customer Repayment Rating</a></li>
                                </ul>
                            </div>
                        </li>

                        {{-- User Reports --}}
                        <li class="side-nav-item mt-2">
                            <a data-bs-toggle="collapse" href="#minibarUserReports" aria-expanded="{{ Request::is('report/activity-logs*') ? 'true' : 'false' }}" class="side-nav-link {{ Request::is('report/activity-logs*') ? 'active' : '' }}">
                                <span> User Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse {{ Request::is('report/activity-logs*') ? 'show' : '' }}" id="minibarUserReports" data-bs-parent="#reportsAccordion1">
                                <ul class="side-nav-third-level">
                                    <li class="{{ Request::is('report/activity-logs*') ? 'menuitem-active' : '' }} mt-2"><a href="{{ route('activity-logs.index') }}" class="{{ Request::is('report/activity-logs*') ? 'active' : '' }}">User Activity Logs</a></li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </li>
            @endhasPrivilege

            @else
            {{-- Head Office Menu (Default fallback or specific logic) --}}

            <li class="side-nav-item mt-2">
                <a href="/" class="side-nav-link {{ Request::is('/') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span> Dashboard </span>
                </a>
            </li>

            @hasPrivilege('VIEW_PRODUCT')
            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#sidebarLoanProducts" aria-expanded="false" aria-controls="sidebarLoanProducts" class="side-nav-link {{ Request::is('product*', 'viewproduct*') ? 'active' : '' }}">
                    <i class="bi bi-box"></i>
                    <span> Leasing Products </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('product*', 'viewproduct*') ? 'show' : '' }}" id="sidebarLoanProducts" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">
                        @hasPrivilege('ADD_PRODUCT')
                        <li class="mt-2"><a href="{{ route('product.create') }}" class="{{ Request::is('product*') ? 'active' : '' }}">Create Product</a></li>
                        @endhasPrivilege
                        <li class="mt-2"><a href="{{ route('product.index') }}" class="{{ Request::is('viewproduct*') ? 'active' : '' }}">Product List</a></li>
                    </ul>
                </div>
            </li>
            @endhasPrivilege

            <li class="side-nav-item mt-2">
                <a href="{{ route('holiday-skip.index') }}" class="side-nav-link {{ Request::routeIs('holiday-skip.index') ? 'active' : '' }}"> <i class="bi bi-calendar2-minus "></i>
                    <span> Holiday & Due Skip </span></a>
            </li>

            @hasPrivilege('VIEW_CUSTOMER')
            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#sidebarCustomerMgmt" aria-expanded="false" aria-controls="sidebarCustomerMgmt" class="side-nav-link {{ Request::is('customers*', 'kyc*', 'showblacklistcustomers*', 'blacklist-management*', 'showcustomerssaving*', 'showcustomersrecovery*', 'insurance*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span> Customer Management </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('customers*', 'kyc*', 'showblacklistcustomers*', 'blacklist-management*', 'showcustomerssaving*', 'showcustomersrecovery*', 'insurance*') ? 'show' : '' }}" id="sidebarCustomerMgmt" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">
                        <li class="mt-2"><a href="{{ route('customers.index') }}" class="{{ Request::routeIs('customers.index') ? 'active' : '' }}">Customer List</a></li>
                        @hasPrivilege('VIEW_BLACKLIST_CUSTOMER')
                        <li class="mt-2"><a href="{{ route('customers.blacklist_management') }}" class="{{ Request::is('blacklist-management*') ? 'active' : '' }}">Blacklist Management</a></li>
                        @endhasPrivilege
                        @hasPrivilege('INSURANCE')
                        <li class="mt-2"><a href="/insurance" class="{{ Request::is('insurance*') ? 'active' : '' }}">Insurance Management</a></li>
                        @endhasPrivilege
                    </ul>
                </div>
            </li>
            @endhasPrivilege

            @hasPrivilege('PENDING_LOAN')
            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#sidebarNewLoan" aria-expanded="false" aria-controls="sidebarNewLoan" class="side-nav-link {{ Request::is('customer-loans*', 'pending_approval*', 'loan_disbursement*') ? 'active' : '' }}">
                    <i class="bi bi-file-ruled"></i>
                    <span> New Leasing Process </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('customer-loans*', 'pending_approval*', 'loan_disbursement*') ? 'show' : '' }}" id="sidebarNewLoan" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">
                        <li class="mt-2"><a href="{{ route('finance-lease.pending') }}" class="{{ Request::is('finance-lease.pending') ? 'active' : '' }}">Loan Approval Queue</a></li>
                        @hasPrivilege('LOAN_DISBURSEMENT')
                        <li class="mt-2"><a href="{{ route('loan-disbursement.index') }}" class="{{ Request::is('loan-disbursement*') ? 'active' : '' }}">Loan Disbursement</a></li>
                        @endhasPrivilege
                    </ul>
                </div>
            </li>
            @endhasPrivilege

            @hasPrivilege('CURRENT_LOANS')
            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#sidebarLoanMgmt" aria-expanded="false" aria-controls="sidebarLoanMgmt" class="side-nav-link {{ Request::is('payment_step_1*', 'loan_reschedule*', 'view-loan-fulldetails*') || Request::routeIs('loan.active-loans') ? 'active' : '' }}">
                    <i class="bi bi-currency-dollar"></i>
                    <span> Leasing Management </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('payment_step_1*', 'loan_reschedule*', 'view-loan-fulldetails*') || Request::routeIs('loan.active-loans') ? 'show' : '' }}" id="sidebarLoanMgmt" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">
                        <li class="mt-2"><a href="{{ route('finance-lease.active-loans') }}" class="{{ Request::routeIs('finance-lease.active-loans') ? 'active' : '' }}">Active Leases</a></li>
                        @hasPrivilege('FULL_LOAN_DETAIL')
                        <li class="mt-2"><a href="{{ route('loan.index') }}" class="{{ Request::routeIs('loan.index') ? 'active' : '' }}">Leases List</a></li>
                        @endhasPrivilege
                    </ul>
                </div>
            </li>
            @endhasPrivilege

            @hasPrivilege('VIEW_PAYMENT')
            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#sidebarCollections" aria-expanded="false" aria-controls="sidebarCollections" class="side-nav-link {{ Request::is('payment*', 'bulk_repayment*', 'loan_settlement*', 'viewpayment*') && !Request::is('payment_step_1*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span> Collections and Payments </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('payment*', 'bulk_repayment*', 'loan_settlement*', 'viewpayment*', 'customer-payments*') && !Request::is('payment_step_1*') ? 'show' : '' }}" id="sidebarCollections" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">
                        <li class="mt-2">
                            <a href="/viewpayment" class="{{ Request::is('viewpayment*') ? 'active' : '' }}">
                                Repayment History
                            </a>
                        </li>

                    </ul>
                </div>
            </li>
            @endhasPrivilege

            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#sidebarApprovals" aria-expanded="false" aria-controls="sidebarApprovals" class="side-nav-link {{ Request::is('universal-approvals*', 'pending_approval*', 'approved_history*') ? 'active' : '' }}">
                    <i class="bi bi-check2-all"></i>
                    <span> Approvals & Workflow </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('universal-approvals*', 'pending_approval*', 'approved_history*') ? 'show' : '' }}" id="sidebarApprovals" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level">
                        <li class="mt-2"><a href="{{ route('universal-approval.pending') }}" class="{{ Request::is('universal-approvals/pending*') ? 'active' : '' }}">Pending Approvals</a></li>
                        <li class="mt-2"><a href="{{ route('universal-approval.history') }}" class="{{ Request::is('universal-approvals/history*') ? 'active' : '' }}">Approval History</a></li>
                    </ul>
                </div>
            </li>

            @hasPrivilege('MAIN_REPORTS_DASHBOARD')
            <li class="side-nav-item mt-2">
                <a data-bs-toggle="collapse" href="#sidebarReports" aria-expanded="{{ Request::is('portfolio_performance*', 'loan-report*', 'daily_repayment_sheet*', 'par*', 'report/*') ? 'true' : 'false' }}" aria-controls="sidebarReports" class="side-nav-link {{ Request::is('portfolio_performance*', 'loan-report*', 'daily_repayment_sheet*', 'par*', 'report/*') ? 'active' : '' }}">
                    <i class="bi bi-pie-chart"></i>
                    <span> Reports & Analytics </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ Request::is('portfolio_performance*', 'loan-report*', 'daily_repayment_sheet*', 'par*', 'report/*') ? 'show' : '' }}" id="sidebarReports" data-bs-parent="#leftside-menu-container">
                    <ul class="side-nav-second-level" id="reportsAccordion2">
                        {{-- Main Reports --}}
                        <li class="side-nav-item mt-2">
                            <a data-bs-toggle="collapse" href="#minibarMainReports" aria-expanded="{{ Request::is('report/portfolio_performance*', 'report/disbursement-analysis-report*', 'report/repayment-analysis-report*', 'report/field-unit-risk-and-performance*') ? 'true' : 'false' }}" class="side-nav-link {{ Request::is('report/portfolio_performance*', 'report/disbursement-analysis-report*', 'report/repayment-analysis-report*', 'report/field-unit-risk-and-performance*') ? 'active' : '' }}">
                                <span> Main Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse {{ Request::is('report/portfolio_performance*', 'report/disbursement-analysis-report*', 'report/repayment-analysis-report*', 'report/field-unit-risk-and-performance*') ? 'show' : '' }}" id="minibarMainReports" data-bs-parent="#reportsAccordion2">
                                <ul class="side-nav-third-level">
                                    <li class="{{ Request::is('report/portfolio_performance*') ? 'menuitem-active' : '' }} mt-2"><a href="/report/portfolio_performance" class="{{ Request::is('report/portfolio_performance*') ? 'active' : '' }}">Loan Portfolio Overview</a></li>
                                    @hasPrivilege('LOAN_DISBURSEMENT_PERFORMANCE')
                                    <li class="{{ Request::is('report/disbursement-analysis-report*') ? 'menuitem-active' : '' }} mt-2"><a href="/report/disbursement-analysis-report" class="{{ Request::is('report/disbursement-analysis-report*') ? 'active' : '' }}">Disbursement Analysis</a></li>
                                    @endhasPrivilege
                                    <li class="{{ Request::is('report/repayment-analysis-report*') ? 'menuitem-active' : '' }} mt-2"><a href="/report/repayment-analysis-report" class="{{ Request::is('report/repayment-analysis-report*') ? 'active' : '' }}">Repayment Analysis</a></li>
                                    @hasPrivilege('PREDICTION_REPORT')
                                    <li class="{{ Request::is('report/field-unit-risk-and-performance*') ? 'menuitem-active' : '' }} mt-2"><a href="/report/field-unit-risk-and-performance" class="{{ Request::is('report/field-unit-risk-and-performance*') ? 'active' : '' }}">Field Unit Risk and Performance</a></li>
                                    @endhasPrivilege
                                    <!-- <li class="mt-2"><a href="#">Field Unit Performance</a></li>
                                    <li class="mt-2"><a href="#">Field Unit Loan Dashboard</a></li>
                                    <li class="mt-2"><a href="#">Field Unit Payment Dashboard</a></li>
                                    <li class="mt-2"><a href="#">Field Unit Arrears Dashboard</a></li>
                                    <li class="mt-2"><a href="#">Field Unit Portfolio Dashboard</a></li> -->
                                    <li class="mt-2"><a href="#">Product Performance Dashboard</a></li>
                                </ul>
                            </div>
                        </li>

                        {{-- Payment Reports --}}
                        @hasPrivilege('PAYMENT_DETAIL_REPORT')
                        <li class="side-nav-item mt-2">
                            <a data-bs-toggle="collapse" href="#minibarPaymentReports" aria-expanded="false" class="side-nav-link">
                                <span> Payment Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="minibarPaymentReports" data-bs-parent="#reportsAccordion2">
                                <ul class="side-nav-third-level">
                                    @hasPrivilege('DAILY_COLLECTION_SHEET')
                                    <li class="mt-2"><a href="/daily_repayment_sheet">Monthly Collection Sheet</a></li>
                                    <li class="mt-2"><a href="/daily_repayment_sheet_lasantha">Daily Collection Sheet</a></li>
                                    @endhasPrivilege
                                    <li class="mt-2"><a href="#">Repayment History</a></li>
                                    @hasPrivilege('COLLECTOR_WISE_COLLECTION')
                                    <li class="mt-2"><a href="/collection">Collector-wise Collection</a></li>
                                    @endhasPrivilege
                                </ul>
                            </div>
                        </li>
                        @endhasPrivilege

                        {{-- Arrears Reports --}}
                        <li class="side-nav-item mt-2">
                            <a data-bs-toggle="collapse" href="#minibarArrearsReports" aria-expanded="false" class="side-nav-link">
                                <span> Arrears Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="minibarArrearsReports" data-bs-parent="#reportsAccordion2">
                                <ul class="side-nav-third-level">
                                    @hasPrivilege('PAR_WEEKLY')
                                    <li class="mt-2"><a href="/par_weekly">PAR - Weekly</a></li>
                                    @endhasPrivilege
                                    @hasPrivilege('PAR_MONTHLY')
                                    <li class="mt-2"><a href="/par">PAR - Monthly</a></li>
                                    @endhasPrivilege
                                    <li class="mt-2"><a href="/arrears">Loan in Arrears</a></li>
                                    <li class="mt-2"><a href="#">Arrears Aging Report</a></li>
                                </ul>
                            </div>
                        </li>

                        {{-- Sub Reports --}}
                        <li class="side-nav-item mt-2">
                            <a data-bs-toggle="collapse" href="#minibarSubReports" aria-expanded="false" class="side-nav-link">
                                <span> Sub Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="minibarSubReports" data-bs-parent="#reportsAccordion2">
                                <ul class="side-nav-third-level">
                                    <li class="mt-2"><a href="/report/penalty-deduction">Loan Additional Chargers</a></li>
                                    <li class="mt-2"><a href="#">Saving Balance Report</a></li>
                                    <li class="mt-2"><a href="#">Recovery Account Balance Report</a></li>
                                    @hasPrivilege('FULL_LOAN_DETAIL')
                                    <li class="mt-2"><a href="/AllLoanDetailReport">Loan Detail Report</a></li>
                                    @endhasPrivilege
                                    @hasPrivilege('LOAN_SUMMARY')
                                    <li class="mt-2"><a href="/loansummaryreport">Loan Summary Report</a></li>
                                    @endhasPrivilege
                                    @hasPrivilege('SMS_HISTORY')
                                    <li class="mt-2"><a href="#">SMS Log Report</a></li>
                                    @endhasPrivilege
                                </ul>
                            </div>
                        </li>

                        {{-- Customer Reports --}}
                        <li class="side-nav-item mt-2">
                            <a data-bs-toggle="collapse" href="#minibarCustomerReports" aria-expanded="false" class="side-nav-link">
                                <span> Customer Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="minibarCustomerReports" data-bs-parent="#reportsAccordion2">
                                <ul class="side-nav-third-level">
                                    <li class="mt-2"><a href="#">Customer Master report</a></li>
                                    <li class="mt-2"><a href="#">Blacklist History</a></li>
                                    <li class="mt-2"><a href="#">Customer Repayment Rating</a></li>
                                </ul>
                            </div>
                        </li>

                        {{-- User Reports (Head Office) --}}
                        <li class="side-nav-item mt-2">
                            <a data-bs-toggle="collapse" href="#minibarUserReportsBranch" aria-expanded="{{ Request::is('report/activity-logs*') ? 'true' : 'false' }}" class="side-nav-link {{ Request::is('report/activity-logs*') ? 'active' : '' }}">
                                <span> User Reports </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse {{ Request::is('report/activity-logs*') ? 'show' : '' }}" id="minibarUserReportsBranch" data-bs-parent="#reportsAccordion2">
                                <ul class="side-nav-third-level">
                                    <li class="{{ Request::is('report/activity-logs*') ? 'menuitem-active' : '' }} mt-2"><a href="{{ route('activity-logs.index') }}" class="{{ Request::is('report/activity-logs*') ? 'active' : '' }}">User Activity Logs</a></li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </li>
            @endhasPrivilege

            @endif
        </ul>
        <div class="clearfix"></div>
    </div>

    <!-- Sidebar Footer (Pinned to Bottom) -->
    <div class="sidebar-footer border-top w-100 p-2">
        <ul class="side-nav w-100">
            <li class="side-nav-item">
                <a href="{{ env('ACCOUNT_CENTER_URL', 'https://accountcenter.asipiya.com') }}/systems" class="side-nav-link">
                    <i class="bi bi-bank icon-pulse"></i>
                    <span> Account Center </span>
                </a>
            </li>

            <li class="side-nav-item mt-1">
                <a href="/logout" class="side-nav-link text-danger">
                    <i class="bi bi-box-arrow-right icon-shake text-danger"></i>
                    <span> Logout </span>
                </a>
            </li>
        </ul>
    </div>
</div>