<!-- ========== App Menu ========== -->
@php
$currentRouteName = request()
->route()
->getName();
$routeParts = explode('.', $currentRouteName);

$controllerName = '';
if(count($routeParts) == 1)
$controllerName = $routeParts[0];
elseif(count($routeParts) == 2)
$controllerName = $routeParts[1];
elseif(count($routeParts) == 3)
$controllerName = $routeParts[1];
else
$controllerName = $routeParts[2];
//$controllerName = (count($routeParts) == 2)?$routeParts[0]:$routeParts[2]:$routeParts[1];

// ****admin section start********
$AdminSectionArray = ['auction_company','vehicle_valuation_companies','seizers','cheque_book_register','pawning_category','bank',
'pawning_kts','article_condition','gold_prices','today_gold_prices','pawning_types','product','designations',
'relationships','education','business_sub_categories','business_categories','title','province','district',
'cities','villages','branches','loan_charges_types','loan_period','pawning_sub_category','bank_branch','bank_accounts',
'vehicle_type','vehicle_make','vehicle_model','insurance_companies','holiday_calendar','cheque_reactive','common','vehicle_yards',
'loan','finance','cheque_reactive','pawning','leasing',
'allocate_amount_for_charges','user_roles','users','micro_day_end_process','sector','loan_approval_limit','gs','bl_day_end','pl_day_end','le_day_end'];

$AdminCommonSectionArray = ['province','district','cities','villages','branches','title','relationships',
'education','business_sub_categories','business_categories','designations','user_roles','users','sector','gs'];
$AdminLoanSectionArray = ['loan_charges_types','allocate_amount_for_charges','loan_period','holiday_calendar','loan_approval_limit'];
$AdminFinanceSectionArray = ['bank','bank_branch','bank_accounts','cheque_book_register','cheque_reactive'];
$AdminPawningSectionArray=['pawning_types','pawning_category','pawning_sub_category','pawning_kts',
'article_condition','gold_prices','today_gold_prices','product'];
$AdminLeasingSectionArray=['vehicle_type','vehicle_make','vehicle_model','insurance_companies','vehicle_yards',
'seizers','vehicle_valuation_companies','auction_company'];
$AdminDayendArray=['micro_day_end_process','bl_day_end','pl_day_end','le_day_end'];
// ****admin section end******

// ****group loan section start********
$groupLoanSectionArray=['products','centers','group_mapping','add_change_cro','routes','loan_details',
'pdc_security','skip_due_date','first_approval','final_approval','loan_transfer',
'settlement_and_rebate','loan_re_schedule','loan_cancel','reminder_letters',
'customer_follow_ups','reminder_letter','guarantor_details','credit_evaluation','attendance_list',
'branch_manager_approval','final_approval','branch_manager_approval','loan_cancellation_approval',
'settlement_and_rebate_approval','default_write_off_approval','loan_re_schedule_approval',
'cancellation_receipt_approval','facility_details','approvals','call_center','view_bm_approve','view_pm_approve','view_rm_approve',
'view_hoo_approve','data_sheet','loan_cancellation','customer_family_details_report','loan_payment_cancel_approval',
'view_loan_active','view_facility_writeoff_approve','installment_report','ladger_card','areas_details','portfolio_details',
'facility_charges_report','customer_family_details','letter_inactive_view','settlement_and_rebate','customer_details_report',
'guarantor_details_report','facility_details_report','write_off','facility_charges_cancel_list'];

$groupLoanProductSectionArray=['products','create'];
$groupLoanFinanceSectionArray = ['data_sheet','view_loan_active'];
$groupLoanApprovalsArray=['approvals','call_center','view_bm_approve','view_pm_approve','view_rm_approve',
'loan_cancellation_approval','view_hoo_approve','loan_cancellation','loan_payment_cancel',
'loan_payment_cancel_approval','view_facility_writeoff_approve','letter_inactive_view','settlement_and_rebate','default_write_off_approval','loan_payment_cancel_approval','facility_charges_cancel_list'];

$groupLoanApplicationArray=['group_mapping','credit_evaluation','loan_details','facility_details','customer_family_details'];
$groupLoanOperationArray=['centers','add_change_cro','skip_due_date','settlement_and_rebate',
'default_write_off','loan_cancel','customer_follow_ups','credit_debit_note','loan_re_schedule','reminder_letters','settlement_and_rebate','write_off'];

$groupLoanDocumentationArray=['re_payment','reminder_letter','attendance_list','credit_debit_note'];
$groupLonReportArray=['customer_family_details_report','guarantor_details_report','facility_details_report','installment_report','ladger_card','areas_details','portfolio_details','facility_charges_report','customer_details_report','guarantor_details_report','facility_details_report'];

$customerArray=['customers'];
// ****group loan section end********

// ****Business loan section start********
$businessLoanSectionArray=['bl_products','business_loan_credit_evaluation','business_loan_guarantor_details','bl_family_details','bl_facility','business_loan_approvals','business_loan_call_center','business_loan_view_bm_approve',
'business_loan_view_rm_approve','business_loan_view_pm_approve','business_loan_view_hoo_approve','business_loan_routes','bl_add_change_fdo','bl_data_sheet','business_loan_view_loan_active',
'bl_ladger_card','bl_customer_report','bl_customer_familiy_details_report','bl_facility_details_report','bl_guarantor_details_report',
'bl_facility_charges_report','bl_installment_report',
'bl_pdc_security','bl_skip_due_date','bl_settlement_and_rebate','bl_rebate_approval','bl_default_write_off_approval','bl_areas_details','bl_portfolio_details','bl_loan_re_shedule'];
$businessProductSectionArray=['bl_products'];
$businessApplicationLoanArray = ['business_loan_credit_evaluation','business_loan_guarantor_details','bl_family_details','bl_facility','bl_pdc_security'];
$businessLoanApprovalsArray=['business_loan_approvals','business_loan_call_center','business_loan_view_bm_approve','business_loan_view_rm_approve',
'business_loan_view_pm_approve','business_loan_view_hoo_approve','bl_rebate_approval','bl_default_write_off_approval'];
$businessLoanOperationArray=['business_loan_routes','bl_add_change_fdo','bl_skip_due_date','bl_settlement_and_rebate','bl_loan_re_shedule'];
$businessLoanFinanceArray=['bl_data_sheet','business_loan_view_loan_active'];
$businessLoanReportArray=['bl_ladger_card','bl_customer_report','bl_customer_familiy_details_report',
'bl_facility_details_report','bl_guarantor_details_report','bl_facility_charges_report','bl_installment_report','bl_areas_details','bl_portfolio_details'];

// ****Business loan section end********

// ****Personal loan section start********
$personalLoanSectionArray=['pl_products','personal_loan_credit_evaluation','personal_loan_guarantor_details','pl_family_details','pl_facility','personal_loan_approvals','personal_loan_call_center','personal_loan_view_bm_approve',
'personal_loan_view_rm_approve','personal_loan_view_pm_approve','personal_loan_view_hoo_approve','personal_loan_routes',
'pl_add_change_fdo','bl_data_sheet','personal_loan_view_loan_active','pl_ladger_card','pl_customer_report','pl_rebate_approval','pl_settlement_and_rebate','pl_data_sheet',
'pl_customer_familiy_details_report','pl_facility_details_report','pl_guarantor_details_report','pl_facility_charges_report','pl_installment_report','pl_skip_due_date','pl_pdc_security','pl_default_write_off_approval','pl_areas_details','pl_portfolio_details','pl_loan_re_shedule'];
$personalProductSectionArray=['pl_products'];
$personalApplicationLoanArray = ['personal_loan_credit_evaluation','personal_loan_guarantor_details','pl_family_details','pl_facility','pl_pdc_security'];
$personalLoanApprovalsArray=['pl_rebate_approval','personal_loan_approvals','personal_loan_call_center','personal_loan_view_bm_approve','personal_loan_view_rm_approve','personal_loan_view_pm_approve','personal_loan_view_hoo_approve','pl_default_write_off_approval'];
$personalLoanOperationArray=['personal_loan_routes','pl_add_change_fdo','pl_skip_due_date','pl_settlement_and_rebate','pl_loan_re_shedule'];
$personalLoanFinanceArray=['pl_data_sheet','personal_loan_view_loan_active'];
$personalLoanReportArray=['pl_ladger_card','pl_customer_report','pl_customer_familiy_details_report',
'pl_facility_details_report','pl_guarantor_details_report','pl_facility_charges_report','pl_installment_report','pl_areas_details','pl_portfolio_details'];

// ****Personal loan section end********

// ****Leasing section Begin********
$leasingArray=['leasing_guarantor_details', 'leasing_customer_family_details', 'leasing_credit_evaluation','leasing_vehicle_details','loan_details',
'pdc_security','leasing_change_fdo','leasing_skip_due_date','leasing_settlement','default_write_off','loan_cancel',
'customer_follow_ups','reminder_letter','loan_cancellation_approval','settlement_and_rebate_approval','default_write_off_approval','reschedule_approval',
'loan_cancellation_receipt','loan_transfer','loan_re_schedule','leasing_supplier_details','leasing_introducer_details','leasing_facility_details',
'leasing_product','leasing_pdc_security','leasing_approvals','leasing_call_center','leasing_view_bm_approve','leasing_view_rm_approve','leasing_view_pm_approve'
,'leasing_data_sheet','leasing_view_loan_active','leasing_cheque_define','leasing_cr_update','leasing_introducer_details','leasing_settlement_rebate_approval',
'leasing_default_write_off_approval','leasing_customer_report','leasing_customer_family_details_report','leasing_guarantor_details_report',
'leasing_facility_details_report','leasing_facility_charges_report','leasing_ledger_card','leasing_installment_report','leasing_areas_details','leasing_portfolio_details','leasing_view_hoo_approve',
'leasing_view_yard_settlement_approve','leasing_view_yard_transfer_approve','leasing_view_yard_auction_approve','yard_process','yard_process'];

$leasingApplicationArray =['leasing_guarantor_details', 'leasing_customer_family_details', 'leasing_credit_evaluation','leasing_vehicle_details','loan_details',
'settlement_and_rebate','default_write_off','loan_cancel', 'customer_follow_ups','reminder_letter','leasing_facility_details','leasing_cheque_define','leasing_cr_update','leasing_introducer_details','leasing_supplier_details','leasing_pdc_security'];

$leasingApprovalsArray = ['leasing_approvals','leasing_call_center','leasing_view_bm_approve','leasing_view_rm_approve','leasing_view_pm_approve','leasing_settlement_rebate_approval','leasing_default_write_off_approval','leasing_view_hoo_approve', 'leasing_view_yard_settlement_approve','leasing_view_yard_transfer_approve','leasing_view_yard_auction_approve'];
$leasingProductSectionArray =['leasing_product'];
$leasingFinanceArray =['leasing_data_sheet','leasing_view_loan_active'];
$loanApprovalArray=['loan_approval','loan_payment_cancel','loan_payment_discount'];
$loanCashOutArray=['loan_cash_out'];
$leasingOperationArray = ['leasing_change_fdo','leasing_skip_due_date','leasing_settlement','yard_process'];
$loanPaymentArray=['loan_payment','loan_part_payment','loan_payment_cancel','loan_payment_discount'];
$leasingReportArray = ['leasing_customer_report','leasing_customer_family_details_report','leasing_guarantor_details_report',
'leasing_facility_details_report','leasing_facility_charges_report','leasing_ledger_card','leasing_installment_report','leasing_areas_details','leasing_portfolio_details'];
// ****Leasing Section End********
//******Pawning section Start****************
$pawningSectionArray =['pawning_product'];
$pawningSectionProductArray = ['pawning_product'];
//******Pawning section End****************
// ****Cashier Section Start********
$CashierSectionArray =['group_loan_charges','re_payment','loan_payment_cancel','default_write_off',
'credit_debit_note','bl_facility_charges','leasing_default_write_off','pl_default_wirte_off','pl_credit_debit_note',
'membership','bl_re_payment','leasing_facility_charges','pl_facility_charges','pl_re_payment','bl_default_wirte_off',
'bl_credit_debit_note','facility_charges_cancel','collection_data_sheet','bl_collection_data_sheet','bulk_index'];
$CashierSectionMicroSectionArray =['group_loan_charges','re_payment','loan_payment_cancel','default_write_off','credit_debit_note','membership',
'facility_charges_cancel','leasing-payments','collection_data_sheet','bulk_index'];
$CashierSectionBusinessSectionArray=['bl_facility_charges','bl_re_payment','bl_default_wirte_off','bl_credit_debit_note','bl_collection_data_sheet'];
$CashierSectionPersonalSectionArray=['pl_facility_charges','pl_re_payment','pl_default_wirte_off','pl_credit_debit_note'];
$CashierSectionLeasingSectionArray=['leasing_facility_charges','leasing_default_write_off','leasing-payments'];
// ****Cashier Section End********
@endphp
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="/" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{asset('build/images/Logo/logo.png')}}" alt="Smart Life" height="40">
            </span>
            <span class="logo-lg">
                <img src="{{asset('build/images/Logo/logo.png')}}" alt="Smart Life" height="75">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="/" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{asset('build/images/Logo/logo.png')}}" alt="Smart Life" height="40">
            </span>
            <span class="logo-lg">
                <img src="{{asset('build/images/Logo/logo.png')}}" alt="Smart Life" height="75">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">

                <li class="menu-title"><span>@lang('translation.menu')</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarDashboards" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="sidebarDashboards">
                        <i class="ri-dashboard-2-line"></i> <span>@lang('translation.dashboards')</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarDashboards">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="/" class="nav-link">@lang('translation.analytics')</a>
                            </li>
                            {{-- <li class="nav-item">--}}
                            {{-- <a href="dashboard-crm" class="nav-link">@lang('translation.crm')</a>--}}
                            {{-- </li>--}}
                            {{-- <li class="nav-item">--}}
                            {{-- <a href="index" class="nav-link">@lang('translation.ecommerce')</a>--}}
                            {{-- </li>--}}
                            {{-- <li class="nav-item">--}}
                            {{-- <a href="dashboard-crypto" class="nav-link">@lang('translation.crypto')</a>--}}
                            {{-- </li>--}}
                            {{-- <li class="nav-item">--}}
                            {{-- <a href="dashboard-projects" class="nav-link">@lang('translation.projects')</a>--}}
                            {{-- </li>--}}
                            {{-- <li class="nav-item">--}}
                            {{-- <a href="dashboard-nft" class="nav-link"> @lang('translation.nft')</a>--}}
                            {{-- </li>--}}
                            {{-- <li class="nav-item">--}}
                            {{-- <a href="dashboard-job" class="nav-link"><span>@lang('translation.job')</span> <span class="badge badge-pill bg-success">@lang('translation.new')</span></a>--}}
                            {{-- </li>--}}
                        </ul>
                    </div>
                </li> <!-- end Dashboard Menu -->

                {{-- Admin Menu--}}
                @can('admin-admin-admin-access')
                <li class="nav-item">
                    <a class="nav-link menu-link {{ in_array($controllerName, $AdminSectionArray) ? 'active' : '' }}"
                        href="#sidebarApps" data-bs-toggle="collapse" role="button" aria-expanded="false"
                        aria-controls="sidebarApps">
                        <i class="ri-settings-2-line"></i> <span>@lang('translation.admin')</span>
                    </a>
                    <div
                        class="collapse menu-dropdown {{ in_array($controllerName, $AdminSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="sidebarApps">
                        <ul class="nav nav-sm flex-column">
                            @can('admin-common-common-access')
                            <li class="nav-item">
                                <a href="#AdminCommonMenu" class="nav-link" data-bs-toggle="collapse"
                                    role="button"
                                    aria-expanded="false" aria-controls="AdminCommonMenu">Common</a>
                                <div
                                    class="collapse menu-dropdown {{ in_array($controllerName, $AdminCommonSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                                    id="AdminCommonMenu">
                                    <ul class="nav nav-sm flex-column">
                                        @canany(['admin-common-province-module', 'admin-common-province-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.common.province.index')}}"
                                                class="nav-link {{ $controllerName == 'province' ? 'active' : '' }}">@lang('translation.province')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-district-module', 'admin-common-district-view'])

                                        <li class="nav-item">
                                            <a href="{{route('admin.common.district.index')}}"
                                                class="nav-link {{ $controllerName == 'district' ? 'active' : '' }}">@lang('translation.district')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-dsd-module', 'admin-common-dsd-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.common.cities.index')}}"
                                                class="nav-link {{ $controllerName == 'cities' ? 'active' : '' }}">DSD</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-gnd-module', 'admin-common-gnd-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.common.gs.index')}}"
                                                class="nav-link {{ $controllerName == 'gs' ? 'active' : '' }}">GND</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-branch-module','admin-common-branch-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.branches.index')}}"
                                                class="nav-link {{ $controllerName == 'branches' ? 'active' : '' }}">@lang('translation.branch')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-village-module','admin-common-village-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.common.villages.index')}}"
                                                class="nav-link {{ $controllerName == 'villages' ? 'active' : '' }}">@lang('translation.village')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-titles-module','admin-common-titles-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.title.index')}}"
                                                class="nav-link {{ $controllerName == 'title' ? 'active' : '' }}">@lang('translation.titles')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-main_sector-module','admin-common-main_sector-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.business_categories.index')}}"
                                                class="nav-link {{ $controllerName == 'business_categories' ? 'active' : '' }}">Main
                                                Sector</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-sub_sector-module','admin-common-sub_sector-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.business_sub_categories.index')}}"
                                                class="nav-link {{ $controllerName == 'business_sub_categories' ? 'active' : '' }}">Sub
                                                Sector</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-sector-module','admin-common-sector-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.sector.index')}}"
                                                class="nav-link {{ $controllerName == 'sector' ? 'active' : '' }}">Sector</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-education-module','admin-common-education-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.education.index')}}"
                                                class="nav-link {{ $controllerName == 'education' ? 'active' : '' }}">@lang('translation.education')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-relationship-module','admin-common-relationship-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.relationships.index')}}"
                                                class="nav-link {{ $controllerName == 'relationships' ? 'active' : '' }}">@lang('translation.relationships')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-designation-module','admin-common-designation-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.designations.index')}}"
                                                class="nav-link {{ $controllerName == 'designations' ? 'active' : '' }}">@lang('translation.designations')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-user_roles-module','admin-common-user_roles-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.common.user_roles.index')}}"
                                                class="nav-link {{ $controllerName == 'user_roles' ? 'active' : '' }}">User
                                                Roles</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-common-user-module','admin-common-user-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.users.index')}}"
                                                class="nav-link {{ $controllerName == 'users' ? 'active' : '' }}">@lang('translation.users')</a>
                                        </li>
                                        @endcanany
                                    </ul>
                                </div>
                            </li>
                            @endcan
                            @can('admin-loan-loan-access')
                            <li class="nav-item">
                                <a href="#LoanMenu" class="nav-link" data-bs-toggle="collapse" role="button"
                                    aria-expanded="false" aria-controls="LoanMenu">Loan</a>
                                <div
                                    class="collapse menu-dropdown {{ in_array($controllerName, $AdminLoanSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                                    id="LoanMenu">
                                    <ul class="nav nav-sm flex-column">
                                        @canany(['admin-loan-charges_types-module', 'admin-loan-charges_types-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.loan_charges_types.index')}}"
                                                class="nav-link {{ $controllerName == 'loan_charges_types' ? 'active' : '' }}">@lang('translation.loan_charges_types')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-loan-period-module', 'admin-loan-period-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.loan_period.index')}}"
                                                class="nav-link {{ $controllerName == 'loan_period' ? 'active' : '' }}">@lang('translation.loan_period')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-loan-approval_limitation-module', 'admin-loan-approval_limitation-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.loan_approval_limit.index')}}"
                                                class="nav-link {{ $controllerName == 'loan_approval_limit' ? 'active' : '' }}">Approval
                                                Limitation</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-loan-holiday_calender-module', 'admin-loan-holiday_calender-view'])
                                        <li class="nav-item">
                                            <a href="{{route('admin.holiday_calendar.index')}}"
                                                class="nav-link {{ $controllerName == 'holiday_calendar' ? 'active' : '' }}">@lang('translation.holiday_calendar')</a>
                                        </li>
                                        @endcanany
                                    </ul>
                                </div>
                            </li>
                            @endcan
                            @can('admin-finance-finance-access')
                            <li class="nav-item">
                                <a href="#bankMenu" class="nav-link" data-bs-toggle="collapse" role="button"
                                    aria-expanded="false" aria-controls="bankMenu">Finance
                                </a>
                                <div
                                    class="collapse menu-dropdown {{ in_array($controllerName,$AdminFinanceSectionArray ) ? 'mega-dropdown-menu show' : '' }}"
                                    id="bankMenu">
                                    <ul class="nav nav-sm flex-column">
                                        @canany(['admin-finance-bank-module','admin-finance-bank-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/bank')}}"
                                                class="nav-link {{ $controllerName == 'bank' ? 'active' : '' }}">@lang('translation.bank')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-finance-bank_branch-module','admin-finance-bank_branch-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/bank_branch')}}"
                                                class="nav-link {{ $controllerName == 'bank_branch' ? 'active' : '' }}">@lang('translation.bank_branch')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-finance-bank_account-module','admin-finance-bank_account-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/bank_accounts')}}"
                                                class="nav-link {{ $controllerName == 'bank_accounts' ? 'active' : '' }}">@lang('translation.bank_accounts')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-finance-cheque_book_register-module','admin-finance-cheque_book_register-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/cheque_book_register')}}"
                                                class="nav-link {{ $controllerName == 'cheque_book_register' ? 'active' : '' }}">@lang('translation.cheque_book_register')</a>
                                        </li>
                                        @endcanany
                                        @can('admin-cheque_reactive-cheque_reactive-access')
                                        <li class="nav-item">
                                            <a href="{{url('admin/cheque_reactive')}}"
                                                class="nav-link {{ $controllerName == 'cheque_reactive' ? 'active' : '' }}">Cheque
                                                Re-Active</a>
                                        </li>
                                        @endcan
                                    </ul>
                                </div>
                            </li>
                            @endcan

                            @can('admin-pawning-pawning-access')
                            <li class="nav-item">
                                <a href="#pawning" class="nav-link" data-bs-toggle="collapse" role="button"
                                    aria-expanded="false" aria-controls="pawning">@lang('translation.pawning')
                                </a>
                                <div
                                    class="collapse menu-dropdown  {{ in_array($controllerName,$AdminPawningSectionArray ) ? 'mega-dropdown-menu show' : '' }}"
                                    id="pawning">
                                    <ul class="nav nav-sm flex-column">
                                        @canany(['admin-pawning-pawning_type-module','admin-pawning-pawning_type-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/pawning_types')}}"
                                                class="nav-link {{ $controllerName == 'pawning_types' ? 'active' : '' }}">@lang('translation.pawning_types')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-pawning-pawning_category-module','admin-pawning-pawning_category-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/pawning_category')}}"
                                                class="nav-link {{ $controllerName == 'pawning_category' ? 'active' : '' }}">@lang('translation.pawning_category')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-pawning-pawning_sub_category-module','admin-pawning-pawning_sub_category-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/pawning_sub_category')}}"
                                                class="nav-link {{ $controllerName == 'pawning_sub_category' ? 'active' : '' }}">@lang('translation.pawning_sub_category')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-pawning-pawning_kts-module','admin-pawning-pawning_kts-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/pawning_kts')}}"
                                                class="nav-link {{ $controllerName == 'pawning_kts' ? 'active' : '' }}">@lang('translation.pawning_kts')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-pawning-article_condition-module','admin-pawning-article_condition-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/article_condition')}}"
                                                class="nav-link {{ $controllerName == 'article_condition' ? 'active' : '' }}">@lang('translation.article_condition')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-pawning-gold_prices-module','admin-pawning-gold_prices-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/gold_prices')}}"
                                                class="nav-link {{ $controllerName == 'gold_prices' ? 'active' : '' }}">@lang('translation.gold_prices')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-pawning-today_gold_price-module','admin-pawning-today_gold_price-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/today_gold_prices')}}"
                                                class="nav-link {{ $controllerName == 'today_gold_prices' ? 'active' : '' }}">@lang('translation.today_gold_price')</a>
                                        </li>
                                        @endcanany
                                    </ul>
                                </div>
                            </li>
                            @endcan
                            @can('admin-leasing-leasing-access')
                            <li class="nav-item">
                                <a href="#vehicleMenu" class="nav-link" data-bs-toggle="collapse" role="button"
                                    aria-expanded="false"
                                    aria-controls="vehicleMenu">@lang('translation.leasing')
                                </a>
                                <div
                                    class="collapse menu-dropdown  {{ in_array($controllerName,$AdminLeasingSectionArray ) ? 'mega-dropdown-menu show' : '' }}"
                                    id="vehicleMenu">
                                    <ul class="nav nav-sm flex-column">
                                        @canany(['admin-leasing-vehicle_type-module','admin-leasing-vehicle_type-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/vehicle_type')}}"
                                                class="nav-link {{ $controllerName == 'vehicle_type' ? 'active' : '' }}">@lang('translation.vehicle_type')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-leasing-vehicle_make-module','admin-leasing-vehicle_make-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/vehicle_make')}}"
                                                class="nav-link {{ $controllerName == 'vehicle_make' ? 'active' : '' }}">@lang('translation.vehicle_make')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-leasing-vehicle_model-module','admin-leasing-vehicle_model-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/vehicle_model')}}"
                                                class="nav-link {{ $controllerName == 'vehicle_model' ? 'active' : '' }}">@lang('translation.vehicle_model')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-leasing-insurance_company-module','admin-leasing-insurance_company-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/insurance_companies')}}"
                                                class="nav-link {{ $controllerName == 'insurance_companies' ? 'active' : '' }}">@lang('translation.insurance_company')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-leasing-seizers-module','admin-leasing-seizers-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/seizers')}}"
                                                class="nav-link {{ $controllerName == 'seizers' ? 'active' : '' }}">@lang('translation.seizers')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-leasing-vehicle_valuation_company-module','admin-leasing-vehicle_valuation_company-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/vehicle_valuation_companies')}}"
                                                class="nav-link {{ $controllerName == 'vehicle_valuation_companies' ? 'active' : '' }}">@lang('translation.vehicle_valuation_companies')</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-leasing-vehicle_yards-module','admin-leasing-vehicle_yards-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/vehicle_yards')}}"
                                                class="nav-link {{ $controllerName == 'vehicle_yards' ? 'active' : '' }}">Vehicle
                                                Yards</a>
                                        </li>
                                        @endcanany
                                        @canany(['admin-leasing-auction_company-module','admin-leasing-auction_company-view'])
                                        <li class="nav-item">
                                            <a href="{{url('admin/auction_company')}}"
                                                class="nav-link {{ $controllerName == 'auction_company' ? 'active' : '' }}">Auction
                                                Companies</a>
                                        </li>
                                        @endcanany
                                    </ul>
                                </div>
                            </li>
                            @endcan
                            @can('admin-end_day-end_day-access')
                            <li class="nav-item">
                                <a href="#dayEndMenu" class="nav-link" data-bs-toggle="collapse" role="button"
                                    aria-expanded="false" aria-controls="dayEndMenu">Day End</a>
                                <div
                                    class="collapse menu-dropdown  {{ in_array($controllerName,$AdminDayendArray ) ? 'mega-dropdown-menu show' : '' }}"
                                    id="dayEndMenu">
                                    <ul class="nav nav-sm flex-column">
                                        @canany(['admin-end_day-micro_loan_day_end-module','admin-end_day-micro_loan_day_end-view'])
                                        <li class="nav-item">
                                            <a href="{{route('group_loan.micro_day_end_process.index')}}"
                                                class="nav-link menu-link {{ request()->routeIs('group_loan.micro_day_end_process.index') ? 'active' : '' }}">Micro
                                                Loan </a>
                                        </li>
                                        @endcanany
                                        <li class="nav-item">
                                            <a href="{{route('business_loan.bl_day_end.index')}}"
                                                class="nav-link menu-link {{ request()->routeIs('business_loan.bl_day_end.index') ? 'active' : '' }}">Businsess
                                                Loan </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{route('personal_loan.pl_day_end.index')}}"
                                                class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_day_end.index') ? 'active' : '' }}">Personal
                                                Loan </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{route('leasing.le_day_end.index')}}"
                                                class="nav-link menu-link {{ request()->routeIs('leasing.le_day_end.index') ? 'active' : '' }}">Leasing</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            @endcan
                        </ul>
                    </div>
                </li>
                @endcan
                {{-- End of Admin Menu--}}

                {{-- Customer Menu--}}
                @can('customer-customer-customer_all-access')
                {{-- @can('customer-customer-customer-access')--}}
                <li class="nav-item">
                    <a class="nav-link menu-link {{ in_array($controllerName, $customerArray) ? 'active' : '' }}"
                        href="#sidebarCustomer" data-bs-toggle="collapse" role="button" aria-expanded="false"
                        aria-controls="sidebarCustomer">
                        <i class="ri-account-circle-line"></i> <span>@lang('translation.customers')</span>
                    </a>
                    <div
                        class="collapse menu-dropdown {{ in_array($controllerName,$customerArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="sidebarCustomer">
                        <ul class="nav nav-sm flex-column">
                            @canany(['customer-customer-customer-module', 'customer-customer-customer-view'])
                            <li class="nav-item">
                                <a href="{{ route('customer.customers.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('customer.customers.index') ? 'active' : '' }}">@lang('translation.customers')</a>
                            </li>
                            @endcanany
                            @canany(['customer-customer-customer-full_details-view'])
                            <li class="nav-item">
                                <a href="{{ route('customer.all_product_details.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('customer.all_product_details.index') ? 'active' : '' }}">Full
                                    Details</a>
                            </li>
                            @endcanany
                        </ul>
                    </div>
                </li>
                @endcan
                {{-- End of Customer Menu--}}

                {{-- Group Laon Menu--}}
                @can('micro_loan-micro_loan-micro_loan-access')
                <li class="nav-item">
                    <a class="nav-link menu-link {{ in_array($controllerName, $groupLoanSectionArray) ? 'active' : '' }}"
                        href="#sidebarGroupLoan" data-bs-toggle="collapse" role="button" aria-expanded="false"
                        aria-controls="sidebarGroupLoan">
                        <i class="ri-creative-commons-nc-line"></i> <span>Micro Loan</span>
                    </a>
                    <div
                        class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="sidebarGroupLoan">
                        <ul class="nav nav-sm flex-column">
                            @can('micro_loan-product-product_all-access')
                            <li class="nav-item">
                                <a href="#groupLoanProduct" class="nav-link" data-bs-toggle="collapse"
                                    role="button"
                                    aria-expanded="false" aria-controls="groupLoanProduct">Products</a>
                                <div
                                    class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanProductSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                                    id="groupLoanProduct">
                                    <ul class="nav nav-sm flex-column">
                                        @canany(['micro_loan-product-product-module','micro_loan-product-product-view'])
                                        <li class="nav-item">
                                            <a href="{{ route('group_loan.products.index') }}"
                                                class="nav-link menu-link {{ request()->routeIs('group_loan.products.index') ? 'active' : '' }}">Products</a>
                                        </li>
                                        @endcanany
                                        {{-- <li class="nav-item">
                                                    <a href="{{ route('group_loan.products.create') }}"
                                        class="nav-link menu-link {{ request()->routeIs('group_loan.products.create') ? 'active' : '' }}">Create</a>
                            </li> --}}
                        </ul>
                    </div>
                </li>
                @endcan
                @can('micro_loan-application-application-access')
                <li class="nav-item">
                    <a href="#groupLoanApplication" class="nav-link" data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false" aria-controls="groupLoanApplication">Application</a>
                    <div
                        class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanApplicationArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="groupLoanApplication">
                        <ul class="nav nav-sm flex-column">
                            @canany(['micro_loan-application-customer_family_detail-module','micro_loan-application-customer_family_detail-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.customer_family_details.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.customer_family_details.index') ? 'active' : '' }}">Customer
                                    Family Details</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-application-credit_evaluation-module','micro_loan-application-credit_evaluation-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.credit_evaluation.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.credit_evaluation.index') ? 'active' : '' }}">Credit
                                    Evaluation</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-application-facility-module','micro_loan-application-facility-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.facility_details.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.facility_details.index') ? 'active' : '' }}">Facility</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-application-group_mapping-module','micro_loan-application-group_mapping-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.group_mapping.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.group_mapping.index') ? 'active' : '' }}">Group
                                    Mapping</a>
                            </li>
                            @endcanany
                        </ul>
                    </div>
                </li>
                @endcan
                @can('micro_loan-operation-operation-access')
                <li class="nav-item">
                    <a href="#groupLoanOperation" class="nav-link" data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false" aria-controls="groupLoanOperation">Operation</a>
                    <div
                        class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanOperationArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="groupLoanOperation">
                        <ul class="nav nav-sm flex-column">
                            @canany(['micro_loan-operation-centers-module','micro_loan-operation-centers-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.centers.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.centers.index') ? 'active' : '' }}">Centers</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-operation-add_change_fdo-module','micro_loan-operation-add_change_fdo-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.add_change_cro.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.add_change_cro.index') ? 'active' : '' }}">Add/Change
                                    FDO</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-operation-skip_due_date-module','micro_loan-operation-skip_due_date-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.skip_due_date.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.skip_due_date.index') ? 'active' : '' }}">@lang('translation.skip_due_date')</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-operation-settlement_and_rebate-module','micro_loan-operation-settlement_and_rebate-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.settlement_and_rebate.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.settlement_and_rebate.index') ? 'active' : '' }}">Settlement
                                    & Rebate</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('group_loan.reminder_letters.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.reminder_letters.index') ? 'active' : '' }}">Reminder
                                    Letters</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-operation-write_off-module','micro_loan-operation-write_off-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.write_off.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.write_off.index') ? 'active' : '' }}">Write
                                    Off</a>
                            </li>
                            @endcanany
                        </ul>
                    </div>
                </li>
                @endcan
                @can('micro_loan-document-document-access')
                <li class="nav-item">
                    <a href="#groupLoanDocuments" class="nav-link" data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false" aria-controls="groupLoanDocuments">Documents</a>
                    <div
                        class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanDocumentationArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="groupLoanDocuments">
                        <ul class="nav nav-sm flex-column">

                        </ul>
                    </div>
                </li>
                @endcan
                @can('micro_loan-finance-finance-access')
                <li class="nav-item">
                    <a href="#groupLoanFinance" class="nav-link" data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false" aria-controls="groupLoanDocuments">Finance</a>
                    <div
                        class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanFinanceSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="groupLoanFinance">
                        <ul class="nav nav-sm flex-column">
                            @canany(['micro_loan-finance-data_sheet-module','micro_loan-finance-data_sheet-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.data_sheet.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.data_sheet.index') ? 'active' : '' }}">Credit
                                    Approval</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-finance-activate_facility-module','micro_loan-finance-activate_facility-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.view_loan_active') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.view_loan_active') ? 'active' : '' }}">Activate
                                    Facility</a>
                            </li>
                            @endcanany
                        </ul>
                    </div>
                </li>
                @endcan
                @can('micro_loan-approval-approval-access')
                <li class="nav-item">
                    <a href="#groupLoanApprovals" class="nav-link" data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false" aria-controls="groupLoanApprovals">Approvals</a>
                    <div
                        class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanApprovalsArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="groupLoanApprovals">
                        <ul class="nav nav-sm flex-column">
                            @canany(['micro_loan-approval-verification-module','micro_loan-approval-verification-view'])
                            <li class="nav-item">
                                <a href="{{route('group_loan.approvals.index')}}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.approvals.index') ? 'active' : '' }}">Verification</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-approval-call_center_approval-module','micro_loan-approval-call_center_approval-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.call_center') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.call_center') ? 'active' : '' }}">Call
                                    Center Approval</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-approval-bm_approval-module','micro_loan-approval-bm_approval-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.view_bm_approve') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.view_bm_approve') ? 'active' : '' }}">BM
                                    Approval</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-approval-rm_approval-module','micro_loan-approval-rm_approval-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.view_rm_approve') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.view_rm_approve') ? 'active' : '' }}">RM
                                    Approval</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-approval-pm_approval-module','micro_loan-approval-pm_approval-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.view_pm_approve') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.view_pm_approve') ? 'active' : '' }}">PM
                                    Approval</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-approval-hoo_approval-module','micro_loan-approval-hoo_approval-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.view_hoo_approve') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.view_hoo_approve') ? 'active' : '' }}">HOO
                                    Approval</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-approval-loan_cancellation-module','micro_loan-approval-loan_cancellation-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.facility_cancel.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.facility_cancel.index') ? 'active' : '' }}">Facility
                                    Cancellation</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-approval-loan_cancellation-module','micro_loan-approval-loan_cancellation-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.facility_charges_cancel_list') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.facility_charges_cancel_list') ? 'active' : '' }}">Charges
                                    Cancel Approval</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-approval-settlement_and_rebate-module','micro_loan-approval-settlement_and_rebate-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.settlement_and_rebate.rebate_approval') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.settlement_and_rebate.rebate_approval') ? 'active' : '' }}">Settlement
                                    & Rebate</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-approval-write_off_approval-module','micro_loan-approval-write_off_approval-view'])
                            <li class="nav-item">
                                <a href="{{route('group_loan.view_facility_writeoff_approve')}}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.view_facility_writeoff_approve') ? 'active' : '' }}">
                                    Write Off Approval</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-approval-default_write_off-module','micro_loan-approval-default_write_off-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.default_write_off_approval') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.default_write_off_approval') ? 'active' : '' }}">Default
                                    Write Off</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-approval-payment_cancel_approval-module','micro_loan-approval-payment_cancel_approval-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.loan_payment_cancel_approval') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.loan_payment_cancel_approval') ? 'active' : '' }}">Payment
                                    Cancel Approval</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-approval-loan_inactive-module','micro_loan-approval-loan_inactive-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.letter_inactive_view') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.letter_inactive_view') ? 'active' : '' }}">Loan
                                    Inactive</a>
                            </li>
                            @endcanany
                        </ul>
                    </div>
                </li>
                @endcan
                @can('micro_loan-report-report-access')
                <li class="nav-item">
                    <a href="#groupLoanReportsMenu" class="nav-link" data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false" aria-controls="groupLoanReportsMenu">Reports</a>
                    <div
                        class="collapse menu-dropdown {{ in_array($controllerName,$groupLonReportArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="groupLoanReportsMenu">
                        <ul class="nav nav-sm flex-column">
                            @canany(['micro_loan-report-customer_detail-module','micro_loan-report-customer_detail-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.customer_details_report') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.customer_details_report') ? 'active' : '' }}">Customer
                                    Detail</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-report-family_detail-module','micro_loan-report-family_detail-view'])
                            <li class="nav-item"><a
                                    href="{{route('group_loan.customer_family_details_report')}}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.customer_family_details_report') ? 'active' : '' }}">Family
                                    Details</a></li>
                            @endcanany
                            @canany(['micro_loan-report-guarantor_detail-module','micro_loan-report-guarantor_detail-view'])
                            <li class="nav-item"><a
                                    href="{{route('group_loan.guarantor_details_report')}}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.guarantor_details_report') ? 'active' : '' }}">Group
                                    Mapping Report</a></li>
                            @endcanany
                            @canany(['micro_loan-report-loan_detail-module','micro_loan-report-loan_detail-view'])
                            <li class="nav-item"><a
                                    href="{{route('group_loan.facility_details_report')}}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.facility_details_report') ? 'active' : '' }}">Facility
                                    Details</a></li>
                            @endcanany
                            @canany(['micro_loan-report-facility_charge-module','micro_loan-report-facility_charge-view'])
                            <li class="nav-item"><a
                                    href="{{route('group_loan.facility_charges_report')}}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.facility_charges_report') ? 'active' : '' }}">Facility
                                    Charges</a></li>
                            @endcanany
                            @canany(['micro_loan-report-ledger_card-module','micro_loan-report-ledger_card-view'])
                            <li class="nav-item"><a href="{{route('group_loan.ladger_card')}}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.ladger_card') ? 'active' : '' }}">Ledger
                                    Card</a></li>
                            @endcanany
                            @canany(['micro_loan-report-installment-module','micro_loan-report-installment-view'])
                            <li class="nav-item"><a
                                    href="{{route('group_loan.installment_report')}}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.installment_report') ? 'active' : '' }}">Installment</a>
                            </li>
                            @endcanany
                            @canany(['micro_loan-report-area_detail-module','micro_loan-report-area_detail-view'])
                            <li class="nav-item"><a href="{{route('group_loan.areas_details')}}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.areas_details') ? 'active' : '' }}">Areas
                                    Details</a></li>
                            @endcanany
                            @canany(['micro_loan-report-portfolio_detail-module','micro_loan-report-portfolio_detail-view'])
                            <li class="nav-item"><a
                                    href="{{route('group_loan.portfolio_details')}}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.portfolio_details') ? 'active' : '' }}">Portfolio
                                    Details</a></li>
                            @endcanany
                        </ul>
                    </div>
                </li>
                @endcan
            </ul>
        </div>
        </li>
        @endcan
        {{-- End of Group Laon Menu--}}

        {{-- Business Laon Menu--}}
        @can('business_loan-business_loan-business_loan-access')
        <li class="nav-item">
            <a class="nav-link menu-link {{ in_array($controllerName, $businessLoanSectionArray) ? 'active' : '' }}"
                href="#sidebarBusinessLoan" data-bs-toggle="collapse" role="button" aria-expanded="false"
                aria-controls="sidebarBusinessLoan">
                <i class="ri-bar-chart-2-line"></i> <span>@lang('translation.businessLoan')</span>
            </a>
            <div
                class="collapse menu-dropdown {{ in_array($controllerName,$businessLoanSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                id="sidebarBusinessLoan">
                <ul class="nav nav-sm flex-column">
                    @canany(['business_loan-product-product-module','business_loan-product-product-view'])
                    <li class="nav-item">
                        <a href="#businessLoanProductSection" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="businessLoanProductSection">Products</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName,$businessProductSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                            id='businessLoanProductSection'>
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_products.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_products.index') ? 'active' : '' }}">Products</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @endcanany
                    @canany(['business_loan-application-application_all-access'])
                    <li class="nav-item">
                        <a href="#businessLoanApplication" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="businessLoanApplication">Application</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName,$businessApplicationLoanArray) ? 'mega-dropdown-menu show' : '' }}"
                            id='businessLoanApplication'>
                            <ul class="nav nav-sm flex-column">
                                @canany(['business_loan-application-customer_family_detail-module','business_loan-application-customer_family_detail-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_family_details.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_family_details.index') ? 'active' : '' }}">Family
                                        Details</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-application-credit_evaluation-module','business_loan-application-credit_evaluation-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.business_loan_credit_evaluation.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_credit_evaluation.index') ? 'active' : '' }}">@lang('translation.credit_evaluation')</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-application-business_loan_guarantor-module','business_loan-application-business_loan_guarantor-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.business_loan_guarantor_details.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_guarantor_details.index') ? 'active' : '' }}">Guarantors</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-application-business_loan_pdc_security-module','business_loan-application-business_loan_pdc_security-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_pdc_security.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_pdc_security.index') ? 'active' : '' }}">PDC
                                        Security</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-application-business_loan_facility-module','business_loan-application-business_loan_facility-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_facility.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_facility.index') ? 'active' : '' }}">Facility</a>
                                </li>
                                @endcanany
                            </ul>
                        </div>
                    </li>
                    @endcanany
                    @can('business_loan-operation-operation-access')
                    <li class="nav-item">
                        <a href="#businessLoanOperation" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="businessLoanOperation">Operation</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName,$businessLoanOperationArray) ? 'mega-dropdown-menu show' : '' }}"
                            id='businessLoanOperation'>
                            <ul class="nav nav-sm flex-column">
                                @canany(['business_loan-operation-routes-module', 'business_loan-operation-routes-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.business_loan_routes.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_routes.index') ? 'active' : '' }}">Route</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-operation-add_change_fdo-module', 'business_loan-operation-add_change_fdo-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_add_change_fdo.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_add_change_fdo.index') ? 'active' : '' }}">Add/Change
                                        FDO</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-operation-skip_due_date-module', 'business_loan-operation-skip_due_date-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_skip_due_date.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_skip_due_date.index') ? 'active' : '' }}">Skip
                                        Due Date</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-operation-settlement_and_rebate-module', 'business_loan-operation-settlement_and_rebate-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_settlement_and_rebate.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_settlement_and_rebate.index') ? 'active' : '' }}">Settlement
                                        & Rebate</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-operation-reschedule-module', 'business_loan-operation-reschedule-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_loan_re_shedule.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_loan_re_shedule.index') ? 'active' : '' }}">Reschedule</a>
                                </li>
                                @endcanany
                            </ul>
                        </div>
                    </li>
                    @endcan
                    @can('business_loan-approval-approval-access')
                    <li class="nav-item">
                        <a href="#businessLoanApprovals" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="businessLoanApprovals">Approvals</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName,$businessLoanApprovalsArray) ? 'mega-dropdown-menu show' : '' }}"
                            id="businessLoanApprovals">
                            <ul class="nav nav-sm flex-column">
                                @canany(['business_loan-approval-verification-view'])
                                <li class="nav-item">
                                    <a href="{{route('business_loan.business_loan_approvals.index')}}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_approvals.index') ? 'active' : '' }}">Verification</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-approval-call_center_approval-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.business_loan_call_center') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_call_center') ? 'active' : '' }}">Call
                                        Center Approval</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-approval-bm_approval-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.business_loan_view_bm_approve') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_view_bm_approve') ? 'active' : '' }}">BM
                                        Approval</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-approval-rm_approval-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.business_loan_view_rm_approve') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_view_rm_approve') ? 'active' : '' }}">RM
                                        Approval</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-approval-pm_approval-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.business_loan_view_pm_approve') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_view_pm_approve') ? 'active' : '' }}">PM
                                        Approval</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-approval-hoo_approval-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.business_loan_view_hoo_approve') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_view_hoo_approve') ? 'active' : '' }}">HOO
                                        Approval</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-approval-settlement_and_rebate-approve'])
                                <li class="nav-item">
                                    <a href="{{ route('bl_settlement_and_rebate.bl_rebate_approval') }}"
                                        class="nav-link menu-link {{ request()->routeIs('bl_settlement_and_rebate.bl_rebate_approval') ? 'active' : '' }}">Settlement
                                        & Rebate</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-approval-default_write_off-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_default_write_off_approval') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_default_write_off_approval') ? 'active' : '' }}">Default
                                        Write-off</a>
                                </li>
                                @endcanany
                            </ul>
                        </div>
                    </li>
                    @endcan
                    @can('business_loan-finance-finance-access')
                    <li class="nav-item">
                        <a href="#businessLoanFinance" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="businessLoanFinance">Finance</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName,$businessLoanFinanceArray) ? 'mega-dropdown-menu show' : '' }}"
                            id="businessLoanFinance">
                            <ul class="nav nav-sm flex-column">
                                @canany(['business_loan-finance-data_sheet-module','business_loan-finance-data_sheet-view'])
                                <li class="nav-item">
                                    <a href="{{route('business_loan.bl_data_sheet.index')}}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_data_sheet.index') ? 'active' : '' }}">Credit
                                        Approval</a>
                                </li>
                                @endcanany
                                @canany(['business_loan-finance-activate_facility-module','business_loan-finance-activate_facility-view'])
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.business_loan_view_loan_active') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_view_loan_active') ? 'active' : '' }}">Activate
                                        Facility</a>
                                </li>
                                @endcanany
                            </ul>
                        </div>
                    </li>
                    @endcan
                    @can('business_loan-report-report-access')
                    <li class="nav-item">
                        <a href="#businessLoanReports" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="businessLoanReports">Reports</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName,$businessLoanReportArray) ? 'show' : '' }}"
                            id="businessLoanReports">
                            <ul class="nav nav-sm flex-column">
                                @can('business_loan-report-customer_detail-view')
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_customer_report') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_customer_report') ? 'active' : '' }}">Customers</a>
                                </li>
                                @endcan
                                @can('business_loan-report-family_detail-view')
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_customer_familiy_details_report') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_customer_familiy_details_report') ? 'active' : '' }}">Customers
                                        Family Details</a>
                                </li>
                                @endcan

                                @can('business_loan-report-guarantor_detail-view')
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_guarantor_details_report') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_guarantor_details_report') ? 'active' : '' }}">Guarantor
                                        Details</a>
                                </li>
                                @endcan
                                @can('business_loan-report-loan_detail-view')
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_facility_details_report') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_facility_details_report') ? 'active' : '' }}">Facility
                                        Details</a>
                                </li>
                                @endcan
                                @can('business_loan-report-facility_charge-view')
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_facility_charges_report') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_facility_charges_report') ? 'active' : '' }}">Facility
                                        Charges</a>
                                </li>
                                @endcan
                                @can('business_loan-report-ledger_card-view')
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_ladger_card') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_ladger_card') ? 'active' : '' }}">Ledger
                                        Card</a>
                                </li>
                                @endcan
                                @can('business_loan-report-installment-view')
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_installment_report') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_installment_report') ? 'active' : '' }}">Installment
                                        Report</a>
                                </li>
                                @endcan
                                @can('business_loan-report-area_detail-view')
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_areas_details') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_areas_details') ? 'active' : '' }}">Areas
                                        Report</a>
                                </li>
                                @endcan
                                @can('business_loan-report-portfolio_detail-view')
                                <li class="nav-item">
                                    <a href="{{ route('business_loan.bl_portfolio_details') }}"
                                        class="nav-link menu-link {{ request()->routeIs('business_loan.bl_portfolio_details') ? 'active' : '' }}">Portfolio
                                        Report</a>
                                </li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                    @endcan
                </ul>
            </div>
        </li>
        @endcan
        {{-- End of Business Laon Menu--}}

        {{-- Personal Laon Menu--}}
        @can('personal_loan-personal_loan-personal_loan-access')
        <li class="nav-item">
            <a class="nav-link menu-link {{ in_array($controllerName, $personalLoanSectionArray) ? 'active' : '' }}"
                href="#sidebarPersonalLoan" data-bs-toggle="collapse" role="button" aria-expanded="false"
                aria-controls="sidebarPersonalLoan">
                <i class="ri-user-settings-line"></i> <span>Personal Loan</span>
            </a>
            <div
                class="collapse menu-dropdown {{ in_array($controllerName,$personalLoanSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                id="sidebarPersonalLoan">
                <ul class="nav nav-sm flex-column">
                    <li class="nav-item">
                        <a href="#personalLoanProductSection" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="personalLoanProductSection">Products</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName,$personalProductSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                            id='personalLoanProductSection'>
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.pl_products.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_products.index') ? 'active' : '' }}">Products</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="#personalLoanApplication" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="personalLoanApplication">Application</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName,$personalApplicationLoanArray) ? 'mega-dropdown-menu show' : '' }}"
                            id='personalLoanApplication'>
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.pl_family_details.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_family_details.index') ? 'active' : '' }}">Family
                                        Details</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.personal_loan_credit_evaluation.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.personal_loan_credit_evaluation.index') ? 'active' : '' }}">@lang('translation.credit_evaluation')</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.personal_loan_guarantor_details.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.personal_loan_guarantor_details.index') ? 'active' : '' }}">Guarantors</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.pl_pdc_security.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_pdc_security.index') ? 'active' : '' }}">PDC
                                        Security</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.pl_facility.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_facility.index') ? 'active' : '' }}">Facility</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="#personalLoanOperation" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="personalLoanOperation">Operation</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName,$personalLoanOperationArray) ? 'mega-dropdown-menu show' : '' }}"
                            id='personalLoanOperation'>
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.personal_loan_routes.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.personal_loan_routes.index') ? 'active' : '' }}">Route</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.pl_add_change_fdo.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.bl_add_change_fdo.index') ? 'active' : '' }}">Add/Change
                                        FDO</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.pl_skip_due_date.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_skip_due_date.index') ? 'active' : '' }}">Skip
                                        Due Date</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.pl_settlement_and_rebate.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_settlement_and_rebate.index') ? 'active' : '' }}">Settlement
                                        & Rebate</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.pl_loan_re_shedule.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_loan_re_shedule.index') ? 'active' : '' }}">Reschedule</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a href="#personalLoanApprovals" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="personalLoanApprovals">Approvals</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName,$personalLoanApprovalsArray) ? 'mega-dropdown-menu show' : '' }}"
                            id="personalLoanApprovals">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{route('personal_loan.personal_loan_approvals.index')}}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.personal_loan_approvals.index') ? 'active' : '' }}">Verification</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.personal_loan_call_center') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.personal_loan_call_center') ? 'active' : '' }}">Call
                                        Center Approval</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.personal_loan_view_bm_approve') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.personal_loan_view_bm_approve') ? 'active' : '' }}">BM
                                        Approval</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.personal_loan_view_rm_approve') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.personal_loan_view_rm_approve') ? 'active' : '' }}">RM
                                        Approval</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.personal_loan_view_pm_approve') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.personal_loan_view_pm_approve') ? 'active' : '' }}">PM
                                        Approval</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.personal_loan_view_hoo_approve') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.personal_loan_view_hoo_approve') ? 'active' : '' }}">HOO
                                        Approval</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('pl_settlement_and_rebate.pl_rebate_approval') }}"
                                        class="nav-link menu-link {{ request()->routeIs('pl_settlement_and_rebate.pl_rebate_approval') ? 'active' : '' }}">Settlement
                                        & Rebate</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.pl_default_write_off_approval') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_default_write_off_approval') ? 'active' : '' }}">Default
                                        Write-off</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="#personalLoanFinance" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="personalLoanFinance">Finance</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName,$personalLoanFinanceArray) ? 'mega-dropdown-menu show' : '' }}"
                            id="personalLoanFinance">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{route('personal_loan.pl_data_sheet.index')}}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_data_sheet.index') ? 'active' : '' }}">Credit
                                        Approval</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('personal_loan.personal_loan_view_loan_active') }}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.personal_loan_view_loan_active') ? 'active' : '' }}">Activate
                                        Facility</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="#personalLoanReports" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="personalLoanReports">Reports</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName,$personalLoanReportArray) ? 'mega-dropdown-menu show' : '' }}"
                            id="personalLoanReports">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{route('personal_loan.pl_customer_report')}}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_customer_report') ? 'active' : '' }}">Customers</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('personal_loan.pl_customer_familiy_details_report')}}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_customer_familiy_details_report') ? 'active' : '' }}">Customers
                                        Family Details</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('personal_loan.pl_guarantor_details_report')}}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_guarantor_details_report') ? 'active' : '' }}">Guarantor
                                        Details</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('personal_loan.pl_facility_details_report')}}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_facility_details_report') ? 'active' : '' }}">Facility
                                        Details</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('personal_loan.pl_facility_charges_report')}}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_facility_charges_report') ? 'active' : '' }}">Facility
                                        charges</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('personal_loan.pl_ladger_card')}}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_ladger_card') ? 'active' : '' }}">Ledger
                                        Card</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('personal_loan.pl_installment_report')}}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_installment_report') ? 'active' : '' }}">Installment
                                        Report</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('personal_loan.pl_areas_details')}}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_areas_details') ? 'active' : '' }}">Areas
                                        Report</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('personal_loan.pl_portfolio_details')}}"
                                        class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_portfolio_details') ? 'active' : '' }}">Portfolio
                                        Report</a>
                                </li>

                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </li>
        @endcan
        {{-- End of Personal Laon Menu--}}

        {{-- Leasing Menu--}}
        @can('leasing-leasing-leasing-access')
        <li class="nav-item">
            <a class="nav-link menu-link {{ in_array($controllerName, $leasingArray) ? 'active' : '' }}"
                href="#sidebarLeasing" data-bs-toggle="collapse" role="button" aria-expanded="false"
                aria-controls="sidebarLeasing">
                <i class="ri-car-washing-line"></i> <span>Leasing</span>
            </a>
            <div
                class="collapse menu-dropdown {{ in_array($controllerName, $leasingArray) ? 'mega-dropdown-menu show' : '' }}"
                id="sidebarLeasing">
                <ul class="nav nav-sm flex-column">
                    @can('leasing-product-product_all-access')
                    <li class="nav-item">
                        <a href="#leasingProductSection" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="businessLoanProductSection">Products</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName,$leasingProductSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                            id='leasingProductSection'>
                            <ul class="nav nav-sm flex-column">
                                @canany(['leasing-product-product-module','leasing-product-product-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_product.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_product.index') ? 'active' : '' }}">Products</a>
                                </li>
                                @endcanany
                            </ul>
                        </div>
                    </li>
                    @endcan
                    @canany(['leasing-application-application_all-access'])
                    <li class="nav-item">
                        <a href="#leasingApplication" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="leasingApplication">Application</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName, $leasingApplicationArray) ? 'mega-dropdown-menu show' : '' }}"
                            id="leasingApplication">
                            <ul class="nav nav-sm flex-column">
                                @canany(['leasing-application-supplier_details-module', 'leasing-application-supplier_details-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_supplier_details.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_supplier_details.index') ? 'active' : '' }}">Supplier
                                        Details</a>
                                </li>
                                @endcanany
                                @canany(['leasing-application-family_details-module', 'leasing-application-family_details-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_customer_family_details.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_customer_family_details.index') ? 'active' : '' }}">Family
                                        Details</a>
                                </li>
                                @endcanany
                                @canany(['leasing-application-credit_evaluation-module', 'leasing-application-credit_evaluation-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_credit_evaluation.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_credit_evaluation.index') ? 'active' : '' }}">@lang('translation.credit_evaluation')</a>
                                </li>
                                @endcanany
                                @canany(['leasing-application-guarantor_details-module', 'leasing-application-guarantor_details-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_guarantor_details.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_guarantor_details.index') ? 'active' : '' }}">Guarantors</a>
                                </li>
                                @endcanany
                                @canany(['leasing-application-introducer_details-module', 'leasing-application-introducer_details-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_introducer_details.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_introducer_details.index') ? 'active' : '' }}">Introducers</a>
                                </li>
                                @endcanany
                                @canany(['leasing-application-vehicle_details-module', 'leasing-application-vehicle_details-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_vehicle_details.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_vehicle_details.index') ? 'active' : '' }}">Vehicle
                                        Details</a>
                                </li>
                                @endcanany
                                @canany(['leasing-application-facility_details-module', 'leasing-application-facility_details-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_facility_details.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_facility_details.index') ? 'active' : '' }}">Facility
                                        Details</a>
                                </li>
                                @endcanany
                                @canany(['leasing-application-cheque_define-module', 'leasing-application-cheque_define-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_cheque_define.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_cheque_define.index') ? 'active' : '' }}">Cheque
                                        Define</a>
                                </li>
                                @endcanany
                                @canany(['leasing-application-pdc_security-module', 'leasing-application-pdc_security-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_pdc_security.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_pdc_security.index') ? 'active' : '' }}">@lang('translation.pdc_security')</a>
                                </li>
                                @endcanany
                                @canany(['leasing-application-cr_update-module', 'leasing-application-cr_update-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_cr_update.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_cr_update.index') ? 'active' : '' }}">CR
                                        Update</a>
                                </li>
                                @endcanany
                            </ul>
                        </div>
                    </li>
                    @endcanany
                    <li class="nav-item">
                        <a href="#leasingOperation" class="nav-link" data-bs-toggle="collapse"
                            role="button"
                            aria-expanded="false" aria-controls="leasingOperation">Operation</a>
                        <div
                            class="collapse menu-dropdown {{ in_array($controllerName, $leasingOperationArray) ? 'mega-dropdown-menu show' : '' }}"
                            id="leasingOperation">
                            <ul class="nav nav-sm flex-column">
                                @canany(['leasing-operation-change_fdo-module', 'leasing-operation-change_fdo-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_change_fdo.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_change_fdo.index') ? 'active' : '' }}">Change
                                        FDO</a>
                                </li>
                                @endcanany
                                @canany(['leasing-operation-skip_due_date-module', 'leasing-operation-skip_due_date-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_skip_due_date.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_skip_due_date.index') ? 'active' : '' }}">@lang('translation.skip_due_date')</a>
                                </li>
                                @endcanany
                                @canany(['leasing-operation-settlement-module', 'leasing-operation-settlement-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_settlement.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.leasing_settlement.index') ? 'active' : '' }}">@lang('translation.settlement_and_rebate')</a>
                                </li>
                                @endcanany
                                @canany(['leasing-operation-yard_process-module', 'leasing-operation-yard_process-view'])
                                <li class="nav-item">
                                    <a href="{{ route('leasing.yard_process.index') }}"
                                        class="nav-link menu-link {{ request()->routeIs('leasing.yard_process.index') ? 'active' : '' }}">Yard
                                        Process</a>
                                </li>
                                @endcanany
                                {{-- Uncomment and add permissions as needed --}}
                                {{-- @canany(['leasing-operation-reschedule-module', 'leasing-operation-reschedule-view'])
                                                <li class="nav-item">
                                                    <a href="{{ route('leasing.reschedule.index') }}"
                                class="nav-link menu-link {{ request()->routeIs('leasing.reschedule.index') ? 'active' : '' }}">Re-schedule</a>
                    </li>
                    @endcanany
                    @canany(['leasing-operation-loan_cancel-module', 'leasing-operation-loan_cancel-view'])
                    <li class="nav-item">
                        <a href="{{ route('leasing.loan_cancel.index') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.loan_cancel.index') ? 'active' : '' }}">@lang('translation.loan_cancel')</a>
                    </li>
                    @endcanany
                    @canany(['leasing-operation-customer_follow_ups-module', 'leasing-operation-customer_follow_ups-view'])
                    <li class="nav-item">
                        <a href="{{ route('leasing.customer_follow_ups.index') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.customer_follow_ups.index') ? 'active' : '' }}">@lang('translation.customer_follow_ups')</a>
                    </li>
                    @endcanany
                    @canany(['leasing-operation-vehicle_acquisition-module', 'leasing-operation-vehicle_acquisition-view'])
                    <li class="nav-item">
                        <a href="#" class="nav-link menu-link">Vehicle Acquisition</a>
                    </li>
                    @endcanany
                    @canany(['leasing-operation-credit_debit_note-module', 'leasing-operation-credit_debit_note-view'])
                    <li class="nav-item">
                        <a href="{{ route('leasing.credit_debit_note.index') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.credit_debit_note.index') ? 'active' : '' }}">@lang('translation.credit_debit_note')</a>
                    </li>
                    @endcanany --}}
                </ul>
            </div>
        </li>
        @endcan

        {{-- <li class="nav-item">--}}
        {{-- <a href="#leasingDocuments" class="nav-link" data-bs-toggle="collapse" role="button"--}}
        {{-- aria-expanded="false" aria-controls="leasingDocuments">Documents</a>--}}
        {{-- <div class="collapse menu-dropdown" id="leasingDocuments">--}}
        {{-- <ul class="nav nav-sm flex-column">--}}
        {{-- <li class="nav-item">--}}
        {{-- <a href="#" class="nav-link menu-link">Reminder Letters</a>--}}
        {{-- </li>--}}
        {{-- <li class="nav-item">--}}
        {{-- <a href="#" class="nav-link menu-link">Closure Request</a>--}}
        {{-- </li>--}}
        {{-- <li class="nav-item">--}}
        {{-- <a href="#" class="nav-link menu-link">No Objection</a>--}}
        {{-- </li>--}}
        {{-- <li class="nav-item">--}}
        {{-- <a href="#" class="nav-link menu-link">Notice Letter</a>--}}
        {{-- </li>--}}
        {{-- <li class="nav-item">--}}
        {{-- <a href="#" class="nav-link menu-link">PO</a>--}}
        {{-- </li>--}}
        {{-- <li class="nav-item">--}}
        {{-- <a href="#" class="nav-link menu-link">Registration Request</a>--}}
        {{-- </li>--}}
        {{-- </ul>--}}
        {{-- </div>--}}
        {{-- </li>--}}
        @can('leasing-approval-approval-access')
        <li class="nav-item">
            <a href="#leasingApprovals" class="nav-link" data-bs-toggle="collapse"
                role="button"
                aria-expanded="false" aria-controls="leasingApprovals">Approvals</a>
            <div
                class="collapse menu-dropdown {{ in_array($controllerName,$leasingApprovalsArray) ? 'mega-dropdown-menu show' : '' }}"
                id="leasingApprovals">
                <ul class="nav nav-sm flex-column">
                    @canany(['leasing-approval-verification-module','leasing-approval-verification-view'])
                    <li class="nav-item">
                        <a href="{{route('leasing.leasing_approvals.index')}}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_approvals.index') ? 'active' : '' }}">Verification</a>
                    </li>
                    @endcanany
                    @canany(['leasing-approval-call_center_approval-module','leasing-approval-call_center_approval-view'])
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_call_center') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_call_center') ? 'active' : '' }}">Call
                            Center Approval</a>
                    </li>
                    @endcanany
                    @canany(['leasing-approval-bm_approval-module','leasing-approval-bm_approval-view'])
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_view_bm_approve') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_bm_approve') ? 'active' : '' }}">BM
                            Approval</a>
                    </li>
                    @endcanany
                    @canany(['leasing-approval-rm_approval-module','leasing-approval-rm_approval-view'])
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_view_rm_approve') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_rm_approve') ? 'active' : '' }}">RM
                            Approval</a>
                    </li>
                    @endcanany
                    @canany(['leasing-approval-pm_approval-module','leasing-approval-pm_approval-view'])
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_view_pm_approve') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_pm_approve') ? 'active' : '' }}">PM
                            Approval</a>
                    </li>
                    @endcanany
                    @canany(['leasing-approval-hoo_approval-module','leasing-approval-hoo_approval-view'])
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_view_hoo_approve') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_hoo_approve') ? 'active' : '' }}">HOO
                            Approval</a>
                    </li>
                    @endcanany
                    @canany(['leasing-approval-settlement_and_rebate-module','leasing-approval-settlement_and_rebate-view'])
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_settlement_rebate_approval') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_settlement_rebate_approval') ? 'active' : '' }}">Settlement
                            & Rebate</a>
                    </li>
                    @endcanany
                    @canany(['leasing-approval-write_off_approval-module','leasing-approval-write_off_approval-view'])
                    <li class="nav-item">
                        <a href="{{route('leasing.leasing_default_write_off_approval')}}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_default_write_off_approval') ? 'active' : '' }}">
                            Write Off Approval</a>
                    </li>
                    @endcanany
                </ul>
            </div>
        </li>
        @endcan
        @can('leasing-finance-finance-access')
        <li class="nav-item">
            <a href="#leasingFinance" class="nav-link" data-bs-toggle="collapse"
                role="button"
                aria-expanded="false" aria-controls="leasingFinance">Finance</a>
            <div
                class="collapse menu-dropdown {{ in_array($controllerName,$leasingFinanceArray) ? 'mega-dropdown-menu show' : '' }}"
                id="leasingFinance">
                <ul class="nav nav-sm flex-column">
                    @canany(['leasing-finance-data_sheet-module','leasing-finance-data_sheet-view'])
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_data_sheet.index') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_data_sheet.index') ? 'active' : '' }}">Credit
                            Approval</a>
                    </li>
                    @endcanany
                    @canany(['leasing-finance-activate_facility-module','leasing-finance-activate_facility-view'])
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_view_loan_active') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_loan_active') ? 'active' : '' }}">Activate
                            Facility</a>
                    </li>
                    @endcanany
                </ul>
            </div>
        </li>
        @endcan
        @can('leasing-report-report-access')
        <li class="nav-item">
            <a href="#leasingReportsMenu" class="nav-link" data-bs-toggle="collapse"
                role="button" aria-expanded="false" aria-controls="leasingReportsMenu">Reports</a>
            <div
                class="collapse menu-dropdown {{ in_array($controllerName, $leasingReportArray) ? 'mega-dropdown-menu show' : '' }}"
                id="leasingReportsMenu">
                <ul class="nav nav-sm flex-column">
                    @can('leasing-report-customer_detail-view')
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_customer_report') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_customer_report') ? 'active' : '' }}">Customers</a>
                    </li>
                    @endcan
                    @can('leasing-report-family_detail-view')
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_customer_family_details_report') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_customer_family_details_report') ? 'active' : '' }}">Customers
                            Family Details</a>
                    </li>
                    @endcan
                    @can('leasing-report-guarantor_detail-view')
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_guarantor_details_report') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_guarantor_details_report') ? 'active' : '' }}">Guarantor
                            Details</a>
                    </li>
                    @endcan
                    @can('leasing-report-loan_detail-view')
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_facility_details_report') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_facility_details_report') ? 'active' : '' }}">Facility
                            Details</a>
                    </li>
                    @endcan
                    @can('leasing-report-facility_charge-view')
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_facility_charges_report') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_facility_charges_report') ? 'active' : '' }}">Facility
                            Charges</a>
                    </li>
                    @endcan
                    @can('leasing-report-ledger_card-view')
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_ledger_card') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_ledger_card') ? 'active' : '' }}">Ledger
                            Card</a>
                    </li>
                    @endcan
                    @can('leasing-report-installment-view')
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_installment_report') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_installment_report') ? 'active' : '' }}">Installment
                            Report</a>
                    </li>
                    @endcan
                    @can('leasing-report-area_detail-view')
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_areas_details') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_areas_details') ? 'active' : '' }}">Areas
                            Report</a>
                    </li>
                    @endcan
                    @can('leasing-report-portfolio_detail-view')
                    <li class="nav-item">
                        <a href="{{ route('leasing.leasing_portfolio_details') }}"
                            class="nav-link menu-link {{ request()->routeIs('leasing.leasing_portfolio_details') ? 'active' : '' }}">Portfolio
                            Report</a>
                    </li>
                    @endcan
                </ul>
            </div>
        </li>
        </ul>
    </div>
    </li>
    @endcan
    {{-- End of Leasing Menu--}}

    {{-- Pawning Menu--}}
    @can('pawning-pawning-pawning-access')
    <li class="nav-item">
        <a class="nav-link menu-link {{ in_array($controllerName,$pawningSectionArray) ? 'active' : '' }}"
            href="#sidebarpawning" data-bs-toggle="collapse" role="button" aria-expanded="false"
            aria-controls="sidebarpawning">
            <i class="ri-medal-line"></i> <span>@lang('translation.pawning')</span>
        </a>
        <div
            class="collapse menu-dropdown {{ in_array($controllerName, $pawningSectionArray) ? 'mega-dropdown-menu show' : '' }}"
            id="sidebarpawning">

            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="#pawning_product" class="nav-link" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="pawning_product">Product
                    </a>
                    <div
                        class="collapse menu-dropdown  {{ in_array($controllerName,$pawningSectionProductArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="pawning_product">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('pawning.pawning_product.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('pawning.pawning_product.index') ? 'active' : '' }}">Product</a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="#loanMenu" class="nav-link" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="loanMenu">Application
                    </a>
                    <div
                        class="collapse menu-dropdown  {{ in_array($controllerName,$AdminPawningSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="loanMenu">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('pawning.loan.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('pawning.loan.index') ? 'active' : '' }}">@lang('translation.loan')</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.loan.create') }}"
                                    class="nav-link menu-link {{ request()->routeIs('pawning.loan.create') ? 'active' : '' }}">@lang('translation.loan') @lang('translation.create')</a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="#loanaPawningOperation" class="nav-link" data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false" aria-controls="loanaPawningOperation">Operation</a>
                    </a>
                    <div
                        class="collapse menu-dropdown  "
                        id="loanaPawningOperation">
                        <ul class="nav nav-sm flex-column">

                            <li class="nav-item">
                                <a href="{{ route('pawning.loan_cancel.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('pawning.loan_cancel.index') ? 'active' : '' }}">Loan
                                    Cancellation</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.follow_ups') }}"
                                    class="nav-link menu-link {{ request()->routeIs('pawning.follow_ups') ? 'active' : '' }}">Customer
                                    Follow ups
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.enhancement') }}"
                                    class="nav-link menu-link {{ request()->routeIs('pawning.enhancement') ? 'active' : '' }}">Enhancement</a>
                            </li>

                            <li class="nav-item">
                                <a href=""
                                    class="nav-link menu-link ">Credit / Debit</a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="#loanaDocuments" class="nav-link" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="loanaDocuments">Documents</a>
                    </a>
                    <div
                        class="collapse menu-dropdown "
                        id="loanaDocuments">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('pawning.reminder_letters') }}"
                                    class="nav-link menu-link ">Reminder Letters
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.ticket_print') }}"
                                    class="nav-link menu-link ">Ticket Reprint
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.receipt_print') }}"
                                    class="nav-link menu-link ">Receipt
                                    Reprint</a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="#loanapproval" class="nav-link" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="loanapproval">Approval
                    </a>
                    <div
                        class="collapse menu-dropdown  {{ in_array($controllerName,$loanApprovalArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="loanapproval">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('pawning.loan_approval.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('pawning.loan_approval.index') ? 'active' : '' }}">
                                    Approval - (0 - 499,999)</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.loan_approval.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('pawning.loan_approval.index') ? 'active' : '' }}">Approval
                                    - (500,000 > X)</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.loan_cancel.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('pawning.loan_cancel.index') ? 'active' : '' }}">Loan
                                    Cancellation
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.loan_payment_cancel.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('pawning.loan_payment_cancel.index') ? 'active' : '' }}">Cancellation
                                    - Receipt</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.loan_payment_discount.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('pawning.loan_payment_discount.index') ? 'active' : '' }}">Payment
                                    Discount</a>
                            </li>

                        </ul>
                    </div>
                </li>
            </ul>
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="#loanReport" class="nav-link" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="loanReport">Report
                    </a>
                    <div
                        class="collapse menu-dropdown "
                        id="loanReport">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.customerDetails') }}"
                                    class="nav-link menu-link ">Customer List</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.loanDetails') }}"
                                    class="nav-link menu-link ">Facility Details</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.loan_charges') }}"
                                    class="nav-link menu-link ">Facility Charges </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.receiptSummay') }}"
                                    class="nav-link menu-link "> Receipt Summary</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.dailySummay') }}"
                                    class="nav-link menu-link ">Daily Summery </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.monthlySummay') }}"
                                    class="nav-link menu-link ">Monthly Summery </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.fulldetails') }}"
                                    class="nav-link menu-link "> Full Details </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.article_register') }}"
                                    class="nav-link menu-link "> Article Registers</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.redemption_report') }}"
                                    class="nav-link menu-link "> Redemption Details</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.daily_receipt') }}"
                                    class="nav-link menu-link "> Daily Receipt</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.daily_settlement_report') }}"
                                    class="nav-link menu-link ">Daily Settlement Report</a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.receiptCancellation') }}"
                                    class="nav-link menu-link "> Receipt Cancel Details</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.ticketCancellation') }}"
                                    class="nav-link menu-link "> Ticket Cancel Details</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.portfolio_report') }}"
                                    class="nav-link menu-link "> Portfolio Details</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('pawning.reports.follow_ups') }}"
                                    class="nav-link menu-link "> Follow up list</a>
                            </li>

                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </li>
    @endcan
    {{-- End of Pawning Menu--}}

    {{-- Start new  Cashier Menu--}}
    @can('cashier-cashier-cashier-access')
    <li class="nav-item">
        <a class="nav-link menu-link {{ in_array($controllerName, $CashierSectionArray) ? 'active' : '' }}"
            href="#sidebarCashierMenu" data-bs-toggle="collapse" role="button" aria-expanded="false"
            aria-controls="sidebarCashirMenu">
            <i class="ri-currency-line"></i> <span>Cashier</span>
        </a>
        <div
            class="collapse menu-dropdown {{ in_array($controllerName,$CashierSectionArray) ? 'mega-dropdown-menu show' : '' }}"
            id="sidebarCashierMenu">
            <ul class="nav nav-sm flex-column">
                @can('cashier-micro_loan-micro_loan-access')
                <li class="nav-item">
                    <a href="#groupLoanProduct" class="nav-link" data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false" aria-controls="groupLoanProduct">Micro Loan</a>
                    <div
                        class="collapse menu-dropdown {{ in_array($controllerName,$CashierSectionMicroSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="groupLoanProduct">
                        <ul class="nav nav-sm flex-column">
                            @canany(['cashier-micro_loan-membership_fee-module','cashier-micro_loan-membership_fee-view'])
                            <li class="nav-item">
                                <a href="{{ route('customer.membership.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('customer.membership.index') ? 'active' : '' }}">Membership
                                    Fee</a>
                            </li>
                            @endcanany
                            @canany(['cashier-micro_loan-facility_charges-module','cashier-micro_loan-facility_charges-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.group_loan_charges.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.group_loan_charges.index') ? 'active' : '' }}">Facility
                                    Charges</a>
                            </li>
                            @endcanany
                            @canany(['cashier-micro_loan-re_payment-module','cashier-micro_loan-re_payment-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.re_payment.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.re_payment.index') ? 'active' : '' }}">@lang('translation.re_payment')</a>
                            </li>
                            @endcanany
                            @canany(['cashier-micro_loan-re_payment-module','cashier-micro_loan-re_payment-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.bulk_index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.bulk_index') ? 'active' : '' }}">Bulk
                                    Payments</a>
                            </li>
                            @endcanany

                            @canany(['micro_loan-cashier-collection_data-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.collection_data_sheet.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.collection_data_sheet.index') ? 'active' : '' }}">Sync
                                    Collection Data</a>
                            </li>
                            @endcanany
                            @canany(['cashier-micro_loan-payment_cancel-module','cashier-micro_loan-payment_cancel-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.loan_payment_cancel.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.loan_payment_cancel.index') ? 'active' : '' }}">Payment
                                    Cancel</a>
                            </li>
                            @endcanany
                            @canany(['cashier-micro_loan-default_write_off-module','cashier-micro_loan-default_write_off-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.default_write_off.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.default_write_off.index') ? 'active' : '' }}">Default
                                    Write Off</a>
                            </li>
                            @endcanany
                            @canany(['cashier-micro_loan-credit_debit_note-module','cashier-micro_loan-credit_debit_note-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.credit_debit_note.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.credit_debit_note.index') ? 'active' : '' }}">Credit/Debit
                                    Note</a>
                            </li>
                            @endcanany
                            @canany(['cashier-micro_loan-facility_charges_cancel-module','cashier-micro_loan-facility_charges_cancel-view'])
                            <li class="nav-item">
                                <a href="{{ route('group_loan.facility_charges_cancel.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('group_loan.facility_charges_cancel.index') ? 'active' : '' }}">Charges
                                    Cancel</a>
                            </li>
                            @endcanany
                        </ul>
                    </div>
                </li>
                @endcan
            </ul>
            <ul class="nav nav-sm flex-column">
                @can('business_loan-cashier-business_loan-access')
                <li class="nav-item">
                    <a href="#businessLoanCashier" class="nav-link" data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false" aria-controls="businessLoanCashier">Business
                        Loan</a>
                    <div
                        class="collapse menu-dropdown {{ in_array($controllerName,$CashierSectionBusinessSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="businessLoanCashier">
                        <ul class="nav nav-sm flex-column">
                            @can('business_loan-cashier-facility_charges-view')
                            <li class="nav-item">
                                <a href="{{ route('business_loan.bl_facility_charges.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('business_loan.bl_facility_charges.index') ? 'active' : '' }}">Facility
                                    Charges</a>
                            </li>
                            @endcan
                            @can('business_loan-cashier-re_payment-view')
                            <li class="nav-item">
                                <a href="{{ route('business_loan.bl_re_payment.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('business_loan.bl_re_payment.index') ? 'active' : '' }}">Re-Payment</a>
                            </li>
                            @endcan
                            @can('business_loan-cashier-collection_data-view')
                            <li class="nav-item">
                                <a href="{{ route('business_loan.bl_collection_data_sheet.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('business_loan.bl_collection_data_sheet.index') ? 'active' : '' }}">Sync
                                    Collection Data</a>
                            </li>
                            @endcan

                            @can('business_loan-cashier-default_wirte_off-view')
                            <li class="nav-item">
                                <a href="{{ route('business_loan.bl_default_wirte_off.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('business_loan.bl_default_wirte_off.index') ? 'active' : '' }}">Default
                                    Write Off</a>
                            </li>
                            @endcan
                            @can('business_loan-approval-credit_debit-view')
                            <li class="nav-item">
                                <a href="{{ route('business_loan.bl_credit_debit_note.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('business_loan.bl_credit_debit_note.index') ? 'active' : '' }}">Credit/Debit
                                    Note</a>
                            </li>
                            @endcan
                        </ul>
                    </div>
                </li>
                @endcan
            </ul>
            <ul class="nav nav-sm flex-column">
                @can('personal_loan-cashier-personal_loan-access')
                <li class="nav-item">
                    <a href="#personalLoanCashier" class="nav-link" data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false" aria-controls="personalLoanCashier">Personal Loan</a>
                    <div
                        class="collapse menu-dropdown {{ in_array($controllerName,$CashierSectionPersonalSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="personalLoanCashier">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ route('personal_loan.pl_facility_charges.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_facility_charges.index') ? 'active' : '' }}">Facility
                                    Charges</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('personal_loan.pl_re_payment.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_re_payment.index') ? 'active' : '' }}">Re-Payment</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('personal_loan.pl_default_wirte_off.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_default_wirte_off.index') ? 'active' : '' }}">Default
                                    Write Off</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('personal_loan.pl_credit_debit_note.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('personal_loan.pl_credit_debit_note.index') ? 'active' : '' }}">Credit/Debit
                                    Note</a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan
            </ul>
            <ul class="nav nav-sm flex-column">
                @can('leasing-cashier-leasing-access')
                <li class="nav-item">
                    <a href="#leasingCashier" class="nav-link" data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false" aria-controls="leasingCashier">Leasing</a>
                    <div
                        class="collapse menu-dropdown {{ in_array($controllerName,$CashierSectionLeasingSectionArray) ? 'mega-dropdown-menu show' : '' }}"
                        id="leasingCashier">
                        <ul class="nav nav-sm flex-column">
                            @can('leasing-cashier-facility_charges-view')
                            <li class="nav-item">
                                <a href="{{ route('leasing.leasing_facility_charges.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('leasing.leasing_facility_charges.index') ? 'active' : '' }}">Facility
                                    Charges</a>
                            </li>
                            @endcan
                            @can('leasing-cashier-facility_charges-view')
                            <li class="nav-item">
                                <a href="{{ route('leasing.leasing-payments.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('leasing.leasing-payments.index') ? 'active' : '' }}">Re-Payment</a>
                            </li>
                            @endcan
                            @can('leasing-cashier-default_wirte_off-view')
                            <li class="nav-item">
                                <a href="{{ route('leasing.leasing_default_write_off.index') }}"
                                    class="nav-link menu-link {{ request()->routeIs('leasing.leasing_default_write_off.index') ? 'active' : '' }}">Default
                                    Write Off</a>
                            </li>
                            @endcan
                        </ul>
                    </div>
                </li>
                @endcan
            </ul>
        </div>
    </li>
    @endcan
    {{-- End of new Cashier Menu--}}

    </ul>
</div>
<div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay">
</div>
</div>