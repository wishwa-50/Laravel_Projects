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
$AdminSectionArray =
['auction_company','vehicle_valuation_companies','seizers','cheque_book_register','pawning_category','bank',
'pawning_kts','article_condition','gold_prices','today_gold_prices','pawning_types','product','designations','departments',
'relationships','education','business_sub_categories','business_categories','title','province','district',
'cities','villages','branches','loan_charges_types','loan_period','pawning_sub_category','bank_branch','bank_accounts',
'vehicle_type','vehicle_make','vehicle_model','insurance_companies','holiday_calendar','cheque_reactive','common','vehicle_yards',
'loan','finance','cheque_reactive','notes','finance_gl_mapping','report_details','pawning','leasing',
'allocate_amount_for_charges','user_roles','users','micro_day_end_process','sector','loan_approval_limit','gs',
'bl_day_end','pl_day_end','le_day_end','loan_trial_calculation','compulsory_interest','activity_log','cashier','assign','top-up'];



$AdminCommonSectionArray = ['province','district','cities','villages','branches','title','relationships',
'education','business_sub_categories','business_categories','designations','departments','user_roles','users','sector','gs','cashier','assign','top-up'];
$AdminLoanSectionArray =['loan_charges_types','allocate_amount_for_charges','loan_period','holiday_calendar','loan_approval_limit','compulsory_interest'];

$AdminFinanceSectionArray = ['bank','bank_branch','bank_accounts','cheque_book_register','cheque_reactive','notes','finance_gl_mapping','report_details'];
$AdminPawningSectionArray=['pawning_types','pawning_category','pawning_sub_category','pawning_kts',
'article_condition','gold_prices','today_gold_prices','product'];
$AdminLeasingSectionArray=['vehicle_type','vehicle_make','vehicle_model','insurance_companies','vehicle_yards',
'seizers','vehicle_valuation_companies','auction_company'];
$AdminDayendArray=['micro_day_end_process','bl_day_end','pl_day_end','le_day_end'];
// ****admin section end******

// ****group loan section start********
$groupLoanSectionArray=['products','centers','group_mapping','add_change_cro','routes','loan_details',
'pdc_security','skip_due_date','first_approval','final_approval','loan_transfer',
'loan_re_schedule','loan_cancel','reminder_letters','print_promisory_note',
'customer_follow_ups','reminder_letter','guarantor_details','credit_evaluation','attendance_list',
'branch_manager_approval','final_approval','branch_manager_approval','loan_cancellation_approval',
'default_write_off_approval','loan_re_schedule_approval',
'cancellation_receipt_approval','facility_details','approvals','call_center','view_bm_approve','view_pm_approve','view_rm_approve',
'view_hoo_approve','data_sheet','loan_cancellation','customer_family_details_report','loan_payment_cancel_approval',
'view_loan_active','view_facility_writeoff_approve','installment_report','ladger_card','areas_details','portfolio_details',
'facility_charges_report','customer_family_details','letter_inactive_view','customer_details_report',
'guarantor_details_report','facility_details_report','write_off','facility_cancel','group_loan_reschedule_approval_view','group_loan_dashboard',
'group_loan_re_schedule','get_membership_fee_report','recovery_breakup_report','due_report','group_loan_cbsl_report','facility_recovery_transaction_approval','facility_refund_transactions_approval','collection_data_rejection_request_list','group_loan_facility_charges_cancel_list','penalty_income_collection','group_loan_par','group_loan_agreement','rebate_approval','settlement_and_rebate','collection_details_report','individual','npl_report','future_due_report','repayment_sheet_report'];
$groupLoanProductSectionArray=['products','create'];
$groupLoanFinanceSectionArray = ['data_sheet','view_loan_active'];
$groupLoanApprovalsArray=['approvals','call_center','view_bm_approve','view_pm_approve','view_rm_approve',
'loan_cancellation_approval','view_hoo_approve','loan_cancellation','loan_payment_cancel',
'loan_payment_cancel_approval','view_facility_writeoff_approve','collection_data_rejection_request_list',
'default_write_off_approval','loan_payment_cancel_approval','facility_cancel','group_loan_reschedule_approval_view','facility_recovery_transaction_approval','facility_refund_transactions_approval','group_loan_facility_charges_cancel_list','settlement_and_rebate'];
$groupLoanApplicationArray=['group_mapping','credit_evaluation','loan_details','facility_details','customer_family_details','individual'];
$groupLoanOperationArray=['centers','add_change_cro','skip_due_date',
'default_write_off','loan_cancel','customer_follow_ups','credit_debit_note','loan_re_schedule','write_off','group_loan_re_schedule','settlement_and_rebate'];

$groupLoanDocumentationArray=['re_payment','reminder_letters','print_promisory_note','attendance_list','credit_debit_note','group_loan_agreement','letter_inactive_view'];
$groupLonReportArray=['customer_family_details_report','guarantor_details_report','facility_details_report','installment_report','ladger_card','areas_details','portfolio_details','facility_charges_report',
'customer_details_report','guarantor_details_report','facility_details_report','get_membership_fee_report','recovery_breakup_report','due_report','group_loan_cbsl_report','penalty_income_collection','group_loan_par','collection_details_report','npl_report','future_due_report','repayment_sheet_report'];
$groupLoanSavingProductectionArray=['saving_product','saving_account'];

$customerArray=['customers','all_product_details','inquiries','get_inquiry_data','inquiry_deails','inquiry_reject'];
// ****group loan section end********

// ****Business loan section start********
$businessLoanSectionArray=['bl_products','business_loan_credit_evaluation','business_loan_guarantor_details','bl_family_details','bl_facility','business_loan_approvals','business_loan_call_center','business_loan_view_bm_approve',
'business_loan_view_rm_approve','business_loan_view_pm_approve','business_loan_view_hoo_approve','business_loan_routes','bl_add_change_fdo','bl_data_sheet','business_loan_view_loan_active',
'bl_ladger_card','bl_customer_report','bl_customer_familiy_details_report','bl_facility_details_report','bl_guarantor_details_report',
'bl_facility_charges_report','bl_installment_report','bl_pdc_security','bl_skip_due_date','bl_settlement_and_rebate','bl_rebate_approval','bl_default_write_off_approval','bl_areas_details',
'bl_portfolio_details','bl_loan_re_shedule','bl_reschedule_approval_view','bl_facility_cancel','business_loan_dashboard','business_loan_recovery_breakup_report',
'business_loan_due_report','business_loan_cbsl_report','bl_penalty_income_collection','bl_par_report','bl_customer_follow_up','business_loan_agreement','bl_collection_data_rejection_request_list','bl_collection_details_report',
'bl_facility_charges_cancel_list','business_loan_letter_inactive_view','business_loan_reminder_letters','bl_write_off','bl_view_facility_writeoff_approve'];
$businessProductSectionArray=['bl_products'];
$businessApplicationLoanArray =
['business_loan_credit_evaluation','business_loan_guarantor_details','bl_family_details','bl_facility','bl_pdc_security'];
$businessLoanApprovalsArray=['business_loan_approvals','business_loan_call_center','business_loan_view_bm_approve','business_loan_view_rm_approve',
'business_loan_view_pm_approve','business_loan_view_hoo_approve','bl_rebate_approval','bl_default_write_off_approval','bl_reschedule_approval_view',
'bl_facility_cancel','bl_loan_payment_cancel_approval','bl_collection_data_rejection_request_list','bl_facility_charges_cancel_list','bl_view_facility_writeoff_approve'];

$businessLoanOperationArray=['business_loan_routes','bl_add_change_fdo','bl_skip_due_date','bl_settlement_and_rebate','bl_loan_re_shedule','bl_customer_follow_up','bl_write_off'];
$businessLoanFinanceArray=['bl_data_sheet','business_loan_view_loan_active'];
$businessLoanReportArray=['bl_ladger_card','bl_customer_report','bl_customer_familiy_details_report',
'bl_facility_details_report','bl_guarantor_details_report','bl_facility_charges_report','bl_installment_report',
'bl_areas_details','bl_portfolio_details','business_loan_recovery_breakup_report','business_loan_due_report',
'business_loan_cbsl_report','bl_penalty_income_collection','bl_par_report','bl_collection_details_report'];

$businessLoanDocumentationArray=['business_loan_agreement','business_loan_letter_inactive_view','business_loan_reminder_letters'];

// ****Business loan section end********

// ****Personal loan section start********
$personalLoanSectionArray=['pl_products','personal_loan_credit_evaluation','personal_loan_guarantor_details','pl_family_details','pl_facility','personal_loan_approvals','personal_loan_call_center','personal_loan_view_bm_approve',
'personal_loan_view_rm_approve','personal_loan_view_pm_approve','personal_loan_view_hoo_approve','personal_loan_routes',
'pl_add_change_fdo','bl_data_sheet','personal_loan_view_loan_active','pl_ladger_card','pl_customer_report','pl_rebate_approval','pl_settlement_and_rebate','pl_data_sheet',
'pl_customer_familiy_details_report','pl_facility_details_report','pl_guarantor_details_report','pl_facility_charges_report','pl_installment_report','pl_skip_due_date','pl_pdc_security','pl_default_write_off_approval',
'pl_areas_details','pl_portfolio_details','pl_loan_re_shedule','pl_reschedule_approval_view','pl_facility_cancel','personal_loan_dashboard',
'pl_payment_cancel_approval','personal_loan_recovery_breakup_report','personal_loan_due_report','personal_loan_cbsl_report',
'pl_penalty_income_collection','pl_customer_follow_up'];
$personalProductSectionArray=['pl_products'];
$personalApplicationLoanArray =
['personal_loan_credit_evaluation','personal_loan_guarantor_details','pl_family_details','pl_facility','pl_pdc_security'];
$personalLoanApprovalsArray=['pl_rebate_approval','personal_loan_approvals','personal_loan_call_center','personal_loan_view_bm_approve','personal_loan_view_rm_approve',
'personal_loan_view_pm_approve','personal_loan_view_hoo_approve','pl_default_write_off_approval','pl_reschedule_approval_view','pl_facility_cancel','pl_payment_cancel_approval'];
$personalLoanOperationArray=['personal_loan_routes','pl_add_change_fdo','pl_skip_due_date','pl_settlement_and_rebate','pl_loan_re_shedule','pl_customer_follow_up'];

$personalLoanFinanceArray=['pl_data_sheet','personal_loan_view_loan_active'];
$personalLoanReportArray=['pl_ladger_card','pl_customer_report','pl_customer_familiy_details_report',
'pl_facility_details_report','pl_guarantor_details_report','pl_facility_charges_report','pl_installment_report',
'pl_areas_details','pl_portfolio_details','personal_loan_recovery_breakup_report','personal_loan_due_report',
'personal_loan_cbsl_report','pl_penalty_income_collection'];
// ****Personal loan section end********

// ****Leasing section Begin********
$leasingArray=['leasing_guarantor_details', 'leasing_customer_family_details',
'leasing_credit_evaluation','leasing_vehicle_details','loan_details',
'pdc_security','leasing_change_fdo','leasing_skip_due_date','leasing_settlement','default_write_off','loan_cancel',
'customer_follow_ups','reminder_letter','loan_cancellation_approval','settlement_and_rebate_approval','default_write_off_approval','reschedule_approval',
'loan_cancellation_receipt','loan_transfer','loan_re_schedule','leasing_supplier_details','leasing_introducer_details','leasing_facility_details',
'leasing_product','leasing_pdc_security','leasing_approvals','leasing_call_center','leasing_view_bm_approve','leasing_view_rm_approve','leasing_view_pm_approve',
'leasing_data_sheet','leasing_view_loan_active','leasing_cheque_define','leasing_cr_update','leasing_introducer_details','leasing_settlement_rebate_approval',
'leasing_default_write_off_approval','leasing_customer_report','leasing_customer_family_details_report','leasing_guarantor_details_report',
'leasing_facility_details_report','leasing_facility_charges_report','leasing_ledger_card','leasing_installment_report','leasing_areas_details','leasing_portfolio_details','leasing_view_hoo_approve',
'leasing_view_yard_settlement_approve','leasing_view_yard_transfer_approve','leasing_view_yard_auction_approve','yard_process','yard_process','leasing_write_off','leasing_view_facility_write-off_approve',
'leasing_loan_payment_cancel_approval','leasing_facility_charges_cancel_list','leasing_facility_cancel','leasing_re_schedule','leasing_reschedule_approval_view','leasing_dashboard',
'leasing_recovery_breakup_report','leasing_due_report','leasing_cbsl_report','leasing_cr_book_print','leasing_penalty_income_collection','leasing_par_report',
'leasing_po_print','leasing_reminder_letters','leasing_letter_inactive_view','leasing_customer_follow_up'];


$leasingApplicationArray =['leasing_guarantor_details', 'leasing_customer_family_details',
'leasing_credit_evaluation','leasing_vehicle_details','loan_details',
'settlement_and_rebate','default_write_off','loan_cancel',
'customer_follow_ups','reminder_letter','leasing_facility_details','leasing_cheque_define','leasing_cr_update','leasing_introducer_details','leasing_supplier_details','leasing_pdc_security'];

$leasingApprovalsArray = ['leasing_approvals','leasing_call_center','leasing_view_bm_approve','leasing_view_rm_approve',
'leasing_view_pm_approve','leasing_settlement_rebate_approval','leasing_default_write_off_approval','leasing_view_hoo_approve',
'leasing_view_yard_settlement_approve','leasing_view_yard_transfer_approve','leasing_view_yard_auction_approve','leasing_view_facility_write-off_approve','leasing_loan_payment_cancel_approval',
'leasing_facility_charges_cancel_list','leasing_facility_cancel','leasing_reschedule_approval_view'];

$leasingProductSectionArray =['leasing_product'];

$leasingFinanceArray =['leasing_data_sheet','leasing_view_loan_active'];


$loanCashOutArray=['loan_cash_out'];

$leasingOperationArray =
['leasing_change_fdo','leasing_skip_due_date','leasing_settlement','yard_process','leasing_write_off','leasing_re_schedule','leasing_letter_inactive_view','leasing_customer_follow_up'];



$loanPaymentArray=['loan_payment','loan_part_payment','loan_payment_cancel','loan_payment_discount'];

$leasingReportArray =
['leasing_customer_report','leasing_customer_family_details_report','leasing_guarantor_details_report',
'leasing_facility_details_report','leasing_facility_charges_report','leasing_ledger_card','leasing_installment_report',
'leasing_areas_details','leasing_portfolio_details','leasing_recovery_breakup_report','leasing_due_report','leasing_cbsl_report','leasing_penalty_income_collection'];

$leasingDocumentArray = ['leasing_cr_book_print','leasing_po_print','leasing_reminder_letters'];

// ****Leasing Section End********

//******Pawning section Start****************
$pawningSectionArray =['pawning_product','pawninig_loans','pawninig_loan_create','loan_approval','pawning_loan_cash_out','wave_off_approvel','ticket_print',
'payment_cancel_approvel','pawning_loan_cancel','pawning_get_loan_cancel_list','pawning_follow_ups','pawning_customer_details','pawning_loan_details','pawning_receipt_summary',
'pawning_daily_summary','pawning_monthly_summary','pawning_fulldetails','pawning_article_register','pawning_receiptCancellation','pawning_ticketCancellation','pawning_portfolio'];
$pawningSectionProductArray = ['pawning_product'];
$pawningSectionApplicationArray = ['pawninig_loans','pawninig_loan_create'];
$pawningSectionApprovalArray = ['loan_approval','wave_off_approvel','payment_cancel_approvel','pawning_loan_cancel'];
$pawningSectionOperationArray = ['pawning_loan_cash_out','pawning_get_loan_cancel_list','pawning_follow_ups'];
$pawningSectionDocumentArray = ['ticket_print'];
$pawningSectionReportArray =['pawning_customer_details','pawning_loan_details','pawning_receipt_summary',
'pawning_daily_summary','pawning_monthly_summary','pawning_fulldetails','pawning_article_register','pawning_receiptCancellation','pawning_ticketCancellation','pawning_portfolio'];
//******Pawning section End****************

//******Finance section Start****************
$financeArray=['main_category','sub_category','category','chart_of_account','credit_debit_note','credit_debit_note_listing','journal_entries','journal_entry_approvals','journal_entries_listing','supplier','petty_cash',
'petty_cash_reimbursement','other_payment',
'supplier_payment','supplier_advance_payment','other_supplier_payment','scheduled_payment','scheduled_payment_list','bank_transfer','payment_voucher','cheque_print','invoice','customer_receipt','other_receipt','bank_reconciliation','payment_return','customer','purchase_order','finance_products','goods_received_note','stock_adjust_in','fixed_asset_main','fixed_asset_sub','fixed_asset','fixed_asset_disposal','goods_transfer_note','goods_return_note'
,'report_supplier_list','report_balance_aging','report_grn_list','report_bank_account_list','report_bank_transfer_list','report_bank_payments','report_cheque_book_details','report_suplier_payments','report_payment_return','report_petty_cash_details'
,'report_other_payment_details','report_gl_list','report_gl_activity_list','report_journal_entry_details','report_cash_flow_statement','report_trial_balance','report_finance_performance','report_finance_position','report_note_to_pl','report_note_to_bs','report_audit_trial','report_fixed_asset_details'
,'report_stock_details'];
$financeJournalEntryArray = ['journal_entries','journal_entry_approvals', 'journal_entry_reversal'];
$financeFixedAssetArray = ['fixed_asset_main','fixed_asset_sub','fixed_asset','fixed_asset_disposal'];
$financePaymentVoucherArray = ['payment_voucher','cheque_print'];
$financeReportArray =
['report_supplier_list','report_balance_aging','report_grn_list','report_bank_account_list','report_bank_transfer_list','report_bank_payments','report_cheque_book_details','report_suplier_payments','report_payment_return','report_petty_cash_details'
,'report_other_payment_details','report_gl_list','report_gl_activity_list','report_journal_entry_details','report_cash_flow_statement','report_trial_balance','report_finance_performance','report_finance_position','report_note_to_pl','report_note_to_bs','report_audit_trial','report_fixed_asset_details'
,'report_stock_details'];
$financePettyCashArray = ['petty_cash','petty_cash_reimbursement'];
//******Finance section End****************

// ****Cashier Section Start********
$CashierSectionArray =['group_loan_charges','re_payment','loan_payment_cancel','default_write_off',
'credit_debit_note','bl_facility_charges','leasing_default_write_off','pl_default_wirte_off','pl_credit_debit_note',
'membership','bl_re_payment','leasing_facility_charges','pl_facility_charges','pl_re_payment','bl_default_wirte_off',
'bl_credit_debit_note','facility_charges_cancel','collection_data_sheet','bl_collection_data_sheet','bulk_index',
'leasing_credit_debit_note','leasing_loan_payment_cancel','leasing_facility_charges_cancel','bl_payment_cancel',
'pl_payment_cancel','cash_registers','cash_in_bank','Cheques_bank','facility_recovery_transactions','facility_refund_transactions',
'cashier_delimitations','insurance_premium','leasing-payments','saving_deposit','saving_withdrawal','saving_recovery',
'bl_facility_charges_cancel','loan_payment','loan_part_payment','pawning_payment_discount','pawning_payment_cancel','group_loan_charges_receipts'];

$CashierSectionMicroSectionArray=['group_loan_charges','re_payment','loan_payment_cancel','default_write_off','credit_debit_note','membership',
'facility_charges_cancel','collection_data_sheet','bulk_index','facility_recovery_transactions','facility_refund_transactions','saving_deposit','saving_withdrawal','saving_recovery','group_loan_charges_receipts'];

$CashierSectionBusinessSectionArray=['bl_facility_charges','bl_re_payment','bl_default_wirte_off','bl_credit_debit_note','bl_collection_data_sheet','bl_payment_cancel','bl_facility_charges_cancel'];
$CashierSectionPersonalSectionArray=['pl_facility_charges','pl_re_payment','pl_default_wirte_off','pl_credit_debit_note','pl_payment_cancel'];
$CashierSectionLeasingSectionArray=['leasing_facility_charges','leasing_default_write_off','leasing-payments','leasing_credit_debit_note','leasing_loan_payment_cancel','leasing_facility_charges_cancel','insurance_premium'];
$CashierSectionPawningSectionArray=['loan_payment','loan_part_payment','pawning_payment_discount','pawning_payment_cancel'];
$CashierSectionCashRegisteSectionArray=['cash_registers'];
$CashierSectionDeliminationArray=['cashier_delimitations'];
$CashierSectionBankArray=['cash_in_bank','Cheques_bank'];
$SavingsSectionArray = ['saving_product','saving_account','saving_accounts_report','saving_account_transactions_report'];

// dd($controllerName);
// ****Cashier Section End********
@endphp
<div class="navbar">
    <div class="app-menu navbar-menu">
        <!-- LOGO -->
        <div class="navbar-brand-box mt-1">
            <!-- Dark Logo-->
            <a href="/" class="logo logo-dark">
                <span class="logo-sm pb-2 ">
                    <img src="{{asset('build/images/Logo/venture-logo-without-name.png')}}" alt="Smart Life" height="55">
                </span>
                <span class="logo-lg">
                    <img src="{{asset('build/images/Logo/venture-logo-with-name.png')}}" alt="Smart Life" height="75">
                </span>
            </a>
            <!-- Light Logo-->
            <a href="/" class="logo logo-light">
                <span class="logo-sm">
                    <img src="{{asset('build/images/Logo/venture-logo-with-name.png')}}" alt="Smart Life" height="75">
                </span>
                <span class="logo-lg">
                    <img src="{{asset('build/images/Logo/venture-logo-with-name.png')}}" alt="Smart Life" height="75">
                </span>
            </a>
            <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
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
                        <a class="nav-link menu-link" href="#sidebarDashboards" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarDashboards">
                            <i class="ri-dashboard-2-line"></i> <span>@lang('translation.dashboards')</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarDashboards">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="/" class="nav-link">@lang('translation.analytics')</a>
                                </li>
                            </ul>
                        </div>
                </li> <!-- end Dashboard Menu -->

                    {{-- Admin Menu--}}
                    @can('admin-admin-admin-access')
                    <li class="nav-item">
                        <a class="nav-link menu-link {{ in_array($controllerName, $AdminSectionArray) ? 'active' : '' }}" href="#sidebarApps" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarApps">
                            <i class="ri-settings-2-line"></i> <span>@lang('translation.admin')</span>
                        </a>
                        <div class="collapse menu-dropdown {{ in_array($controllerName, $AdminSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="sidebarApps">
                            <ul class="nav nav-sm flex-column">
                                @can('admin-common-common-access')
                                <li class="nav-item">
                                    <a href="#AdminCommonMenu" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="AdminCommonMenu">Common</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName, $AdminCommonSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="AdminCommonMenu">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['admin-common-province-module', 'admin-common-province-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.common.province.index')}}" class="nav-link {{ $controllerName == 'province' ? 'active' : '' }}">@lang('translation.province')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-district-module', 'admin-common-district-view'])

                                            <li class="nav-item">
                                                <a href="{{route('admin.common.district.index')}}" class="nav-link {{ $controllerName == 'district' ? 'active' : '' }}">@lang('translation.district')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-dsd-module', 'admin-common-dsd-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.common.cities.index')}}" class="nav-link {{ $controllerName == 'cities' ? 'active' : '' }}">DSD</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-gnd-module', 'admin-common-gnd-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.common.gs.index')}}" class="nav-link {{ $controllerName == 'gs' ? 'active' : '' }}">GND</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-branch-module','admin-common-branch-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.branches.index')}}" class="nav-link {{ $controllerName == 'branches' ? 'active' : '' }}">@lang('translation.branch')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-village-module','admin-common-village-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.common.villages.index')}}" class="nav-link {{ $controllerName == 'villages' ? 'active' : '' }}">@lang('translation.village')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-titles-module','admin-common-titles-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.title.index')}}" class="nav-link {{ $controllerName == 'title' ? 'active' : '' }}">@lang('translation.titles')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-main_sector-module','admin-common-main_sector-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.business_categories.index')}}" class="nav-link {{ $controllerName == 'business_categories' ? 'active' : '' }}">Main
                                                    Sector</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-sub_sector-module','admin-common-sub_sector-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.business_sub_categories.index')}}" class="nav-link {{ $controllerName == 'business_sub_categories' ? 'active' : '' }}">Sub
                                                    Sector</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-sector-module','admin-common-sector-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.sector.index')}}" class="nav-link {{ $controllerName == 'sector' ? 'active' : '' }}">Sector</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-education-module','admin-common-education-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.education.index')}}" class="nav-link {{ $controllerName == 'education' ? 'active' : '' }}">@lang('translation.education')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-relationship-module','admin-common-relationship-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.relationships.index')}}" class="nav-link {{ $controllerName == 'relationships' ? 'active' : '' }}">@lang('translation.relationships')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-designation-module','admin-common-designation-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.designations.index')}}" class="nav-link {{ $controllerName == 'designations' ? 'active' : '' }}">@lang('translation.designations')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-department-module','admin-common-department-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.departments.index')}}" class="nav-link {{ $controllerName == 'departments' ? 'active' : '' }}">@lang('translation.departments')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-user_roles-module','admin-common-user_roles-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.common.user_roles.index')}}" class="nav-link {{ $controllerName == 'user_roles' ? 'active' : '' }}">User
                                                    Roles</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-user-module','admin-common-user-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.users.index')}}" class="nav-link {{ $controllerName == 'users' ? 'active' : '' }}">@lang('translation.users')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-cashiers-module','admin-common-cashiers-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.cashier.index')}}" class="nav-link menu-link {{ request()->routeIs('admin.cashier.index') ? 'active' : '' }}">Cashier</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-common-cashiers-module','admin-common-cashiers-topup'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.cashier.top-up')}}" class="nav-link menu-link {{ request()->routeIs('admin.cashier.top-up') ? 'active' : '' }}">Cashier Top-up</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                @can('admin-loan-loan-access')
                                <li class="nav-item">
                                    <a href="#LoanMenu" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="LoanMenu">Loan</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName, $AdminLoanSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="LoanMenu">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['admin-loan-charges_types-module', 'admin-loan-charges_types-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.loan_charges_types.index')}}" class="nav-link {{ $controllerName == 'loan_charges_types' ? 'active' : '' }}">@lang('translation.loan_charges_types')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-loan-period-module', 'admin-loan-period-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.loan_period.index')}}" class="nav-link {{ $controllerName == 'loan_period' ? 'active' : '' }}">@lang('translation.loan_period')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-loan-approval_limitation-module',
                                            'admin-loan-approval_limitation-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.loan_approval_limit.index')}}" class="nav-link {{ $controllerName == 'loan_approval_limit' ? 'active' : '' }}">Approval
                                                    Limitation</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-loan-holiday_calender-module','admin-loan-holiday_calender-view'])
                                            <li class="nav-item">
                                                <a href="{{route('admin.holiday_calendar.index')}}" class="nav-link {{ $controllerName == 'holiday_calendar' ? 'active' : '' }}">@lang('translation.holiday_calendar')</a>
                                            </li>
                                            @endcanany

                                            @canany(['admin-loan-compulsory_saving_create'])

                                            <li class="nav-item">
                                                <a href="{{route('admin.compulsory_interest.index')}}" class="nav-link {{ $controllerName == 'compulsory_interest' ? 'active' : '' }}">Compulsory Saving Interest</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                @can('admin-finance-finance-access')
                                <li class="nav-item">
                                    <a href="#bankMenu" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="bankMenu">Finance
                                    </a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName,$AdminFinanceSectionArray ) ? 'mega-dropdown-menu show' : '' }}" id="bankMenu">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['admin-finance-bank-module','admin-finance-bank-view'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/bank')}}" class="nav-link {{ $controllerName == 'bank' ? 'active' : '' }}">@lang('translation.bank')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-finance-bank_branch-module','admin-finance-bank_branch-view'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/bank_branch')}}" class="nav-link {{ $controllerName == 'bank_branch' ? 'active' : '' }}">@lang('translation.bank_branch')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-finance-bank_account-module','admin-finance-bank_account-view'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/bank_accounts')}}" class="nav-link {{ $controllerName == 'bank_accounts' ? 'active' : '' }}">@lang('translation.bank_accounts')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-finance-cheque_book_register-module','admin-finance-cheque_book_register-view'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/cheque_book_register')}}" class="nav-link {{ $controllerName == 'cheque_book_register' ? 'active' : '' }}">@lang('translation.cheque_book_register')</a>
                                            </li>
                                            @endcanany
                                            @can('admin-cheque_reactive-cheque_reactive-access')
                                            <li class="nav-item">
                                                <a href="{{url('admin/cheque_reactive')}}" class="nav-link {{ $controllerName == 'cheque_reactive' ? 'active' : '' }}">Cheque
                                                    Re-Active</a>
                                            </li>
                                            @endcan
                                            @canany(['admin-finance-notes-module','admin-finance-notes-view'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/notes')}}" class="nav-link {{ $controllerName == 'notes' ? 'active' : '' }}">Notes</a>
                                            </li>
                                            @endcanany
                                            @canany(['finance-finance-gl_mapping-view'])
                                            <li class="nav-item">
                                                <a href="{{url('finance/finance_gl_mapping')}}" class="nav-link {{ $controllerName == 'finance_gl_mapping' ? 'active' : '' }}">Finance GL Mapping</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-create-report_details', 'admin-edit-report_details', 'admin-view-report_details'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/report_details')}}" class="nav-link {{ $controllerName == 'report_details' ? 'active' : '' }}">Finance Report GL Mapping</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                 @can('admin-pawning-pawning-access')
                                    <li class="nav-item">
                                        <a href="#pawning" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="pawning">@lang('translation.pawning')
                                        </a>
                                        <div class="collapse menu-dropdown  {{ in_array($controllerName,$AdminPawningSectionArray ) ? 'mega-dropdown-menu show' : '' }}" id="pawning">
                                            <ul class="nav nav-sm flex-column">
                                                @canany(['admin-pawning-pawning_type-module','admin-pawning-pawning_type-view'])
                                                <li class="nav-item">
                                                    <a href="{{url('admin/pawning_types')}}" class="nav-link {{ $controllerName == 'pawning_types' ? 'active' : '' }}">@lang('translation.pawning_types')</a>
                                                </li>
                                                @endcanany
                                                @canany(['admin-pawning-pawning_category-module','admin-pawning-pawning_category-view'])
                                                <li class="nav-item">
                                                    <a href="{{url('admin/pawning_category')}}" class="nav-link {{ $controllerName == 'pawning_category' ? 'active' : '' }}">@lang('translation.pawning_category')</a>
                                                </li>
                                                @endcanany
                                                @canany(['admin-pawning-pawning_sub_category-module','admin-pawning-pawning_sub_category-view'])
                                                <li class="nav-item">
                                                    <a href="{{url('admin/pawning_sub_category')}}" class="nav-link {{ $controllerName == 'pawning_sub_category' ? 'active' : '' }}">@lang('translation.pawning_sub_category')</a>
                                                </li>
                                                @endcanany
                                                @canany(['admin-pawning-pawning_kts-module','admin-pawning-pawning_kts-view'])
                                                <li class="nav-item">
                                                    <a href="{{url('admin/pawning_kts')}}" class="nav-link {{ $controllerName == 'pawning_kts' ? 'active' : '' }}">@lang('translation.pawning_kts')</a>
                                                </li>
                                                @endcanany
                                                @canany(['admin-pawning-article_condition-module','admin-pawning-article_condition-view'])
                                                <li class="nav-item">
                                                    <a href="{{url('admin/article_condition')}}" class="nav-link {{ $controllerName == 'article_condition' ? 'active' : '' }}">@lang('translation.article_condition')</a>
                                                </li>
                                                @endcanany
                                                @canany(['admin-pawning-gold_prices-module','admin-pawning-gold_prices-view'])
                                                <li class="nav-item">
                                                    <a href="{{url('admin/gold_prices')}}" class="nav-link {{ $controllerName == 'gold_prices' ? 'active' : '' }}">@lang('translation.gold_prices')</a>
                                                </li>
                                                @endcanany
                                                @canany(['admin-pawning-today_gold_price-module','admin-pawning-today_gold_price-view'])
                                                <li class="nav-item">
                                                    <a href="{{url('admin/today_gold_prices')}}" class="nav-link {{ $controllerName == 'today_gold_prices' ? 'active' : '' }}">@lang('translation.today_gold_price')</a>
                                                </li>
                                                @endcanany
                                            </ul>
                                        </div>
                                    </li>
                            @endcan
                                 @can('admin-leasing-leasing-access')
                                <li class="nav-item">
                                    <a href="#vehicleMenu" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="vehicleMenu">@lang('translation.leasing')
                                    </a>
                                    <div class="collapse menu-dropdown  {{ in_array($controllerName,$AdminLeasingSectionArray ) ? 'mega-dropdown-menu show' : '' }}" id="vehicleMenu">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['admin-leasing-vehicle_type-module','admin-leasing-vehicle_type-view'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/vehicle_type')}}" class="nav-link {{ $controllerName == 'vehicle_type' ? 'active' : '' }}">@lang('translation.vehicle_type')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-leasing-vehicle_make-module','admin-leasing-vehicle_make-view'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/vehicle_make')}}" class="nav-link {{ $controllerName == 'vehicle_make' ? 'active' : '' }}">@lang('translation.vehicle_make')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-leasing-vehicle_model-module','admin-leasing-vehicle_model-view'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/vehicle_model')}}" class="nav-link {{ $controllerName == 'vehicle_model' ? 'active' : '' }}">@lang('translation.vehicle_model')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-leasing-insurance_company-module','admin-leasing-insurance_company-view'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/insurance_companies')}}" class="nav-link {{ $controllerName == 'insurance_companies' ? 'active' : '' }}">@lang('translation.insurance_company')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-leasing-seizers-module','admin-leasing-seizers-view'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/seizers')}}" class="nav-link {{ $controllerName == 'seizers' ? 'active' : '' }}">@lang('translation.seizers')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-leasing-vehicle_valuation_company-module','admin-leasing-vehicle_valuation_company-view'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/vehicle_valuation_companies')}}" class="nav-link {{ $controllerName == 'vehicle_valuation_companies' ? 'active' : '' }}">@lang('translation.vehicle_valuation_companies')</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-leasing-vehicle_yards-module','admin-leasing-vehicle_yards-view'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/vehicle_yards')}}" class="nav-link {{ $controllerName == 'vehicle_yards' ? 'active' : '' }}">Vehicle
                                                    Yards</a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-leasing-auction_company-module','admin-leasing-auction_company-view'])
                                            <li class="nav-item">
                                                <a href="{{url('admin/auction_company')}}" class="nav-link {{ $controllerName == 'auction_company' ? 'active' : '' }}">Auction
                                                    Companies</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                @can('admin-day_end-day_end-access')
                                <li class="nav-item">
                                    <a href="#dayEndMenu" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="dayEndMenu">Day End</a>
                                    <div class="collapse menu-dropdown  {{ in_array($controllerName,$AdminDayendArray ) ? 'mega-dropdown-menu show' : '' }}" id="dayEndMenu">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['admin-day_end-micro_loan_day_end-module','admin-day_end-micro_loan_day_end-view'])
                                            <li class="nav-item">
                                                <a href="{{route('group_loan.micro_day_end_process.index')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.micro_day_end_process.index') ? 'active' : '' }}">Micro Loan </a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-day_end-business_loan_day_end-module','admin-day_end-business_loan_day_end-view'])
                                            <li class="nav-item">
                                                <a href="{{route('business_loan.bl_day_end.index')}}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_day_end.index') ? 'active' : '' }}">Businsess
                                                    Loan </a>
                                            </li>
                                            @endcanany
                                            @canany(['admin-day_end-leasing_day_end-module','admin-day_end-leasing_day_end-view'])
                                            <li class="nav-item">
                                                <a href="{{route('leasing.le_day_end.index')}}" class="nav-link menu-link {{ request()->routeIs('leasing.le_day_end.index') ? 'active' : '' }}">Leasing</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                <li class="nav-item">
                                    <a href="{{route('admin.loan_trial_calculation.index')}}" class="nav-link menu-link {{ request()->routeIs('admin.loan_trial_calculation.index') ? 'active' : '' }}">Trial Calculation</a>
                                </li>
                                @if(auth()->user()->hasRole('super_admin'))
                                <li class="nav-item">
                                    <a href="{{route('admin.activity_log.index')}}" class="nav-link menu-link {{ request()->routeIs('admin.activity_log.index') ? 'active' : '' }}">Activity Log</a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </li>
                    @endcan
                    {{-- End of Admin Menu--}}


                    {{-- Customer Menu--}}
                    @can('customer-customer-customer_all-access')
                    <li class="nav-item">
                        <a class="nav-link menu-link {{ in_array($controllerName, $customerArray) ? 'active' : '' }}" href="#sidebarCustomer" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCustomer">
                            <i class="ri-account-circle-line"></i> <span>@lang('translation.customers')</span>
                        </a>
                        <div class="collapse menu-dropdown {{ in_array($controllerName,$customerArray) ? 'mega-dropdown-menu show' : '' }}" id="sidebarCustomer">
                            <ul class="nav nav-sm flex-column">
                                {{-- @canany(['customer-inquiry-inquiry-create'])
                                <li class="nav-item">
                                    <a href="{{ route('customer.inquiries.index') }}" class="nav-link menu-link {{ request()->routeIs('customer.inquiries.index') ? 'active' : '' }}">Inquiries</a>
                                </li>
                                @endcanany
                                @canany(['customer-inquiry-inquiry-approve'])
                                <li class="nav-item">
                                    <a href="{{ route('inquiry.get_inquiry_data') }}" class="nav-link menu-link {{ request()->routeIs('inquiry.get_inquiry_data') ? 'active' : '' }}">Inquiries Approval</a>
                                </li>
                                @endcanany
                                @canany(['customer-inquiry-inquiry-approve'])
                                <li class="nav-item">
                                    <a href="{{ route('inquiry.inquiry_reject') }}" class="nav-link menu-link {{ request()->routeIs('inquiry.inquiry_reject') ? 'active' : '' }}">Inquiries Reject</a>
                                </li>
                                @endcanany
                                @canany(['customer-inquiry-inquiry-report'])
                                <li class="nav-item">
                                    <a href="{{ route('inquiry.inquiry_deails') }}" class="nav-link menu-link {{ request()->routeIs('inquiry.inquiry_deails') ? 'active' : '' }}">Inquiries Report</a>
                                </li>
                                @endcanany --}}

                                @canany(['customer-customer-customer-module', 'customer-customer-customer-view'])
                                <li class="nav-item">
                                    <a href="{{ route('customer.customers.index') }}" class="nav-link menu-link {{ request()->routeIs('customer.customers.index') ? 'active' : '' }}">@lang('translation.customers')</a>
                                </li>
                                @endcanany
                                @canany(['customer-customer-customer-full_details-view'])
                                <li class="nav-item">
                                    <a href="{{ route('customer.all_product_details.index') }}" class="nav-link menu-link {{ request()->routeIs('customer.all_product_details.index') ? 'active' : '' }}">Full
                                        Details</a>
                                </li>
                                @endcanany
                            </ul>
                        </div>
                    </li>
                    @endcan
                    {{-- End of Customer Menu--}}

                    {{-- Group Loan Menu--}}
                    @can('micro_loan-micro_loan-micro_loan-access')
                    <li class="nav-item">
                        <a class="nav-link menu-link {{ in_array($controllerName, $groupLoanSectionArray) ? 'active' : '' }}" href="#sidebarGroupLoan" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarGroupLoan">
                            <i class="ri-hand-coin-line"></i> <span>Micro Loan</span>
                        </a>

                        <div class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="sidebarGroupLoan">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('group_loan.group_loan_dashboard.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.group_loan_dashboard.index') ? 'active' : '' }}">Dashboard</a>
                                </li>
                                @can('micro_loan-product-product_all-access')
                                <li class="nav-item">
                                    <a href="#groupLoanProduct" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="groupLoanProduct">Products</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanProductSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="groupLoanProduct">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['micro_loan-product-product-module','micro_loan-product-product-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.products.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.products.index') ? 'active' : '' }}">Products</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                @can('micro_loan-application-application-access')
                                <li class="nav-item">
                                    <a href="#groupLoanApplication" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="groupLoanApplication">Application</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanApplicationArray) ? 'mega-dropdown-menu show' : '' }}" id="groupLoanApplication">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['micro_loan-application-customer_family_detail-module','micro_loan-application-customer_family_detail-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.customer_family_details.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.customer_family_details.index') ? 'active' : '' }}">Customer
                                                    Family Details</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-application-credit_evaluation-module','micro_loan-application-credit_evaluation-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.credit_evaluation.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.credit_evaluation.index') ? 'active' : '' }}">Credit
                                                    Evaluation</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-application-facility-module','micro_loan-application-facility-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.facility_details.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.facility_details.index') ? 'active' : '' }}">Facility</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-application-group_mapping-module','micro_loan-application-group_mapping-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.group_mapping.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.group_mapping.index') ? 'active' : '' }}">Group
                                                    Mapping</a>
                                            </li>
                                            @endcanany
                                            {{-- @canany(['micro_loan-application-individual_mapping-module','micro_loan-application-individual_mapping-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.individual.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.individual.index') ? 'active' : '' }}">Individual Loan Guarantors</a>
                                            </li>
                                            @endcanany --}}
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                @can('micro_loan-operation-operation-access')
                                <li class="nav-item">
                                    <a href="#groupLoanOperation" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="groupLoanOperation">Operation</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanOperationArray) ? 'mega-dropdown-menu show' : '' }}" id="groupLoanOperation">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['micro_loan-operation-centers-module','micro_loan-operation-centers-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.centers.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.centers.index') ? 'active' : '' }}">Centers</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-operation-add_change_fdo-module','micro_loan-operation-add_change_fdo-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.add_change_cro.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.add_change_cro.index') ? 'active' : '' }}">Add/Change
                                                    FDO</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-operation-skip_due_date-module','micro_loan-operation-skip_due_date-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.skip_due_date.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.skip_due_date.index') ? 'active' : '' }}">@lang('translation.skip_due_date')</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-operation-settlement_and_rebate-module','micro_loan-operation-settlement_and_rebate-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.settlement_and_rebate.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.settlement_and_rebate.index') ? 'active' : '' }}">Settlement
                                                    & Rebate</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-operation-write_off-module','micro_loan-operation-write_off-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.write_off.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.write_off.index') ? 'active' : '' }}">Write
                                                    Off</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-operation-reschedule-module','micro_loan-operation-reschedule-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.group_loan_re_schedule.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.group_loan_re_schedule.index') ? 'active' : '' }}">Reschedule</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-operation-customer_follow-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.customer_follow_ups.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.customer_follow_ups.index') ? 'active' : '' }}">Customer Follow Ups</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                @can('micro_loan-document-document-access')
                                <li class="nav-item">
                                    <a href="#groupLoanDocuments" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="groupLoanDocuments">Documents</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanDocumentationArray) ? 'mega-dropdown-menu show' : '' }}" id="groupLoanDocuments">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['micro_loan-document-letter_inactive-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.letter_inactive_view') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.letter_inactive_view') ? 'active' : '' }}">Letter
                                                    Inactive</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-document-reminder_letter-module','micro_loan-document-reminder_letter-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.reminder_letters.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.reminder_letters.index') ? 'active' : '' }}">Reminder
                                                    Letters</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-document-agreement-module','micro_loan-document-agreement-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.print_promisory_note') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.print_promisory_note') ? 'active' : '' }}">Promissory
                                                    Note </a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-document-agreement-module','micro_loan-document-agreement-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.group_loan_agreement.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.group_loan_agreement.index') ? 'active' : '' }}">Agreement
                                                    Letter </a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                @can('micro_loan-finance-finance-access')
                                <li class="nav-item">
                                    <a href="#groupLoanFinance" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="groupLoanDocuments">Finance</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanFinanceSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="groupLoanFinance">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['micro_loan-finance-data_sheet-module','micro_loan-finance-data_sheet-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.data_sheet.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.data_sheet.index') ? 'active' : '' }}">Credit
                                                    Approval</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-finance-activate_facility-module','micro_loan-finance-activate_facility-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.view_loan_active') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.view_loan_active') ? 'active' : '' }}">Activate
                                                    Facility</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                                @can('micro_loan-approval-approval-access')
                                <li class="nav-item">
                                    <a href="#groupLoanApprovals" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="groupLoanApprovals">Approvals</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanApprovalsArray) ? 'mega-dropdown-menu show' : '' }}" id="groupLoanApprovals">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['micro_loan-approval-verification-module','micro_loan-approval-verification-view'])
                                            <li class="nav-item">
                                                <a href="{{route('group_loan.approvals.index')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.approvals.index') ? 'active' : '' }}">Verification</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-call_center_approval-module','micro_loan-approval-call_center_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.call_center') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.call_center') ? 'active' : '' }}">Call
                                                    Center Approval</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-bm_approval-module','micro_loan-approval-bm_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.view_bm_approve') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.view_bm_approve') ? 'active' : '' }}">BM
                                                    Approval</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-rm_approval-module','micro_loan-approval-rm_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.view_rm_approve') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.view_rm_approve') ? 'active' : '' }}">RM
                                                    Approval</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-pm_approval-module','micro_loan-approval-pm_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.view_pm_approve') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.view_pm_approve') ? 'active' : '' }}">PM
                                                    Approval</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-hoo_approval-module','micro_loan-approval-hoo_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.view_hoo_approve') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.view_hoo_approve') ? 'active' : '' }}">HOO
                                                    Approval</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-loan_cancellation-module','micro_loan-approval-loan_cancellation-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.facility_cancel.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.facility_cancel.index') ? 'active' : '' }}">Facility
                                                    Cancellation</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-loan_cancellation-module','micro_loan-approval-loan_cancellation-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.group_loan_facility_charges_cancel_list') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.group_loan_facility_charges_cancel_list') ? 'active' : '' }}">Charges
                                                    Cancel Approval</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-settlement_and_rebate-module','micro_loan-approval-settlement_and_rebate-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.settlement_and_rebate.rebate_approval') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.settlement_and_rebate.rebate_approval') ? 'active' : '' }}">Settlement
                                                    & Rebate</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-write_off_approval-module','micro_loan-approval-write_off_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{route('group_loan.view_facility_writeoff_approve')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.view_facility_writeoff_approve') ? 'active' : '' }}">
                                                    Write Off Approval</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-default_write_off-module','micro_loan-approval-default_write_off-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.default_write_off_approval') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.default_write_off_approval') ? 'active' : '' }}">Default
                                                    Write Off</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-payment_cancel_approval-module','micro_loan-approval-payment_cancel_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.loan_payment_cancel_approval') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.loan_payment_cancel_approval') ? 'active' : '' }}">Payment
                                                    Cancel Approval</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-reshedule-module','micro_loan-approval-reshedule-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.group_loan_reschedule_approval_view') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.group_loan_reschedule_approval_view') ? 'active' : '' }}">Reschedule
                                                    Approve</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-compulsory_saving_recovery-approve'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.facility_recovery_transaction_approval') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.facility_recovery_transaction_approval') ? 'active' : '' }}">Compulsory Saving Recovery Approve</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-compulsory_saving_refunds-approve'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.facility_refund_transactions_approval') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.facility_refund_transactions_approval') ? 'active' : '' }}">Compulsory Saving Refund Approve</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-approval-collection_data_rejection-approve'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.collection_data_rejection_request_list') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.collection_data_rejection_request_list') ? 'active' : '' }}">Collection Data Rejection</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                    @endcanany
                                    {{-- Old savings  --}}
                                 {{-- @can('micro_loan-saving-saving_module-access')
                                    <li class="nav-item">
                                        <a href="#groupLoanSavingProduct" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="groupLoanDocuments">Savings</a>
                                        <div class="collapse menu-dropdown {{ in_array($controllerName,$groupLoanSavingProductectionArray) ? 'mega-dropdown-menu show' : '' }}" id="groupLoanSavingProduct">
                                            <ul class="nav nav-sm flex-column">
                                                @canany(['micro_loan-saving-saving_product-module','micro_loan-saving-saving_product-view'])
                                                <li class="nav-item">
                                                    <a href="{{ route('group_loan.saving_product.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.saving_product.index') ? 'active' : '' }}">Product</a>
                                                </li>
                                                @endcanany
                                                @canany(['micro_loan-saving-saving_account-module','micro_loan-saving-saving_account-view'])
                                                <li class="nav-item">
                                                    <a href="{{ route('group_loan.saving_account.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.saving_account.index') ? 'active' : '' }}">Saving Account</a>
                                                </li>
                                                @endcanany
                                            </ul>
                                        </div>
                                    </li>
                                @endcan --}}
                                {{-- --end old savings-- --}}

                                @can('micro_loan-report-report-access')
                                <li class="nav-item">
                                    <a href="#groupLoanReportsMenu" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="groupLoanReportsMenu">Reports</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName,$groupLonReportArray) ? 'mega-dropdown-menu show' : '' }}" id="groupLoanReportsMenu">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['micro_loan-report-customer_detail-module','micro_loan-report-customer_detail-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('group_loan.customer_details_report') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.customer_details_report') ? 'active' : '' }}">Customer
                                                    Detail</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-report-family_detail-module','micro_loan-report-family_detail-view'])
                                            <li class="nav-item"><a href="{{route('group_loan.customer_family_details_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.customer_family_details_report') ? 'active' : '' }}">Family
                                                    Details</a></li>
                                            @endcanany
                                            @canany(['micro_loan-report-guarantor_detail-module','micro_loan-report-guarantor_detail-view'])
                                            <li class="nav-item"><a href="{{route('group_loan.guarantor_details_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.guarantor_details_report') ? 'active' : '' }}">Group
                                                    Mapping Report</a></li>
                                            @endcanany
                                            @canany(['micro_loan-report-loan_detail-module','micro_loan-report-loan_detail-view'])
                                            <li class="nav-item"><a href="{{route('group_loan.facility_details_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.facility_details_report') ? 'active' : '' }}">Facility
                                                    Details</a></li>
                                            @endcanany
                                            @canany(['micro_loan-report-loan_detail-module','micro_loan-report-collection_detail-view'])
                                            <li class="nav-item"><a href="{{route('group_loan.collection_details_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.collection_details_report') ? 'active' : '' }}">Collection
                                                    Details</a></li>
                                            @endcanany
                                            @canany(['micro_loan-report-facility_charge-module','micro_loan-report-facility_charge-view'])
                                            <li class="nav-item"><a href="{{route('group_loan.facility_charges_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.facility_charges_report') ? 'active' : '' }}">Facility
                                                    Charges</a></li>
                                            @endcanany
                                            @canany(['micro_loan-report-ledger_card-module','micro_loan-report-ledger_card-view'])
                                            <li class="nav-item"><a href="{{route('group_loan.ladger_card')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.ladger_card') ? 'active' : '' }}">Ledger
                                                    Card</a></li>
                                            @endcanany
                                            @canany(['micro_loan-report-installment_report-module','micro_loan-report-installment_report-view'])
                                            <li class="nav-item"><a href="{{route('group_loan.installment_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.installment_report') ? 'active' : '' }}">Installment</a>
                                            </li>
                                            @endcanany
                                            @canany(['micro_loan-report-area_detail-module','micro_loan-report-area_detail-view'])
                                            <li class="nav-item"><a href="{{route('group_loan.areas_details')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.areas_details') ? 'active' : '' }}">Areas
                                                    Details</a></li>
                                            @endcanany
                                            @canany(['micro_loan-report-portfolio_detail-module','micro_loan-report-portfolio_detail-view'])
                                            <li class="nav-item"><a href="{{route('group_loan.portfolio_details')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.portfolio_details') ? 'active' : '' }}">Portfolio
                                                    Details</a></li>
                                            @endcanany
                                            {{-- @canany(['micro_loan-report-membership_fee-module','micro_loan-report-membership_fee-view'])
                                            <li class="nav-item"><a href="{{route('group_loan.get_membership_fee_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.get_membership_fee_report') ? 'active' : '' }}">Membership
                                            Fee Report
                                            </a>
                                </li>
                                @endcanany --}}
                                @canany(['micro_loan-report-recovery_breakup-module','micro_loan-report-recovery_breakup-view'])
                                <li class="nav-item"><a href="{{route('group_loan.recovery_breakup_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.recovery_breakup_report') ? 'active' : '' }}">Recovery
                                        Break Up Report
                                    </a></li>
                                @endcanany
                                @canany(['micro_loan-report-due_report-module','micro_loan-report-due_report-view'])
                                <li class="nav-item"><a href="{{route('group_loan.due_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.due_report') ? 'active' : '' }}">Due
                                        Report
                                    </a></li>
                                @endcanany
                                @canany(['micro_loan-report-cbsl_report-module','micro_loan-report-cbsl_report-view'])
                                <li class="nav-item"><a href="{{route('group_loan.group_loan_cbsl_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.group_loan_cbsl_report') ? 'active' : '' }}">CBSL
                                        Report
                                    </a></li>
                                @endcanany
                                @canany(['micro_loan-report-cbsl_report-module','micro_loan-report-cbsl_report-view'])
                                <li class="nav-item"><a href="{{route('group_loan.penalty_income_collection')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.penalty_income_collection') ? 'active' : '' }}">Penalty Income Collection</a></li>
                                @endcanany
                                @canany(['micro_loan-report-cbsl_report-module','micro_loan-report-par-view'])
                                <li class="nav-item"><a href="{{route('group_loan.group_loan_par')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.group_loan_par') ? 'active' : '' }}">PAR</a></li>
                                @endcanany
                                {{-- @canany(['micro_loan-report-saving_account-module','micro_loan-report-saving_account-view'])
                                <li class="nav-item"><a href="{{route('group_loan.saving_accounts_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.saving_accounts_report') ? 'active' : '' }}">Saving Accounts</a></li>
                                @endcanany
                                @canany(['micro_loan-report-saving_account-module','micro_loan-report-saving_account-view'])
                                <li class="nav-item"><a href="{{route('group_loan.saving_account_transactions_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.saving_account_transactions_report') ? 'active' : '' }}">Saving Account Transactions</a></li>
                                @endcanany --}}
                                @canany(['micro_loan-report-npl-module','micro_loan-report-npl-view'])
                                <li class="nav-item"><a href="{{route('group_loan.npl_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.npl_report') ? 'active' : '' }}">NPL Report</a></li>
                                @endcanany
                                @canany(['micro_loan-report-future_due-module','micro_loan-report-future_due-view'])
                                <li class="nav-item"><a href="{{route('group_loan.future_due_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.future_due_report') ? 'active' : '' }}">Future Due Report</a></li>
                                @endcanany
                                @canany(['micro_loan-report-repayment_sheet-module','micro_loan-report-repayment_sheet-view'])
                                <li class="nav-item"><a href="{{route('group_loan.repayment_sheet_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.repayment_sheet_report') ? 'active' : '' }}">Repayment Sheet</a></li>
                                @endcanany
                            </ul>
                        </div>
                    </li>
                    @endcan
                </ul>
            </div>
            </li>
            @endcan
            {{-- End of Group Loan Menu--}}

            {{-- Business Loan Menu--}}
            @can('business_loan-business_loan-business_loan-access')
            <li class="nav-item">
                <a class="nav-link menu-link {{ in_array($controllerName, $businessLoanSectionArray) ? 'active' : '' }}" href="#sidebarBusinessLoan" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarBusinessLoan">
                    <i class="ri-bar-chart-2-line"></i> <span>@lang('translation.businessLoan')</span>
                </a>
                <div class="collapse menu-dropdown {{ in_array($controllerName,$businessLoanSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="sidebarBusinessLoan">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="{{ route('business_loan.business_loan_dashboard.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_dashboard.index') ? 'active' : '' }}">Dashboard</a>
                        </li>
                        @canany(['business_loan-product-product-module','business_loan-product-product-view'])
                        <li class="nav-item">
                            <a href="#businessLoanProductSection" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="businessLoanProductSection">Products</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName,$businessProductSectionArray) ? 'mega-dropdown-menu show' : '' }}" id='businessLoanProductSection'>
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_products.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_products.index') ? 'active' : '' }}">Products</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        @endcanany
                        @canany(['business_loan-application-application_all-access'])
                        <li class="nav-item">
                            <a href="#businessLoanApplication" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="businessLoanApplication">Application</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName,$businessApplicationLoanArray) ? 'mega-dropdown-menu show' : '' }}" id='businessLoanApplication'>
                                <ul class="nav nav-sm flex-column">
                                    @canany(['business_loan-application-customer_family_detail-module','business_loan-application-customer_family_detail-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_family_details.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_family_details.index') ? 'active' : '' }}">Family
                                            Details</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-application-credit_evaluation-module','business_loan-application-credit_evaluation-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.business_loan_credit_evaluation.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_credit_evaluation.index') ? 'active' : '' }}">@lang('translation.credit_evaluation')</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-application-business_loan_guarantor-module','business_loan-application-business_loan_guarantor-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.business_loan_guarantor_details.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_guarantor_details.index') ? 'active' : '' }}">Guarantors</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-application-business_loan_pdc_security-module','business_loan-application-business_loan_pdc_security-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_pdc_security.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_pdc_security.index') ? 'active' : '' }}">PDC
                                            Security</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-application-business_loan_facility-module','business_loan-application-business_loan_facility-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_facility.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_facility.index') ? 'active' : '' }}">Facility</a>
                                    </li>
                                    @endcanany
                                </ul>
                            </div>
                        </li>
                        @endcanany
                        @can('business_loan-operation-operation-access')
                        <li class="nav-item">
                            <a href="#businessLoanOperation" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="businessLoanOperation">Operation</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName,$businessLoanOperationArray) ? 'mega-dropdown-menu show' : '' }}" id='businessLoanOperation'>
                                <ul class="nav nav-sm flex-column">
                                    @canany(['business_loan-operation-routes-module',
                                    'business_loan-operation-routes-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.business_loan_routes.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_routes.index') ? 'active' : '' }}">Route</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-operation-add_change_fdo-module',
                                    'business_loan-operation-add_change_fdo-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_add_change_fdo.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_add_change_fdo.index') ? 'active' : '' }}">Add/Change
                                            FDO</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-operation-skip_due_date-module',
                                    'business_loan-operation-skip_due_date-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_skip_due_date.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_skip_due_date.index') ? 'active' : '' }}">Skip
                                            Due Date</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-operation-settlement_and_rebate-module',
                                    'business_loan-operation-settlement_and_rebate-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_settlement_and_rebate.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_settlement_and_rebate.index') ? 'active' : '' }}">Settlement
                                            & Rebate</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-operation-reschedule-module',
                                    'business_loan-operation-reschedule-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_loan_re_shedule.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_loan_re_shedule.index') ? 'active' : '' }}">Reschedule</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-operation-write_off-module','business_loan-operation-write_off-create'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_write_off.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_write_off.index') ? 'active' : '' }}">Write off</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-operation-customer_follow-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_customer_follow_up.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_customer_follow_up.index') ? 'active' : '' }}">Customer Follow Up</a>
                                    </li>
                                    @endcanany
                                </ul>
                            </div>
                        </li>
                        @endcan
                        @can('business_loan-approval-approval-access')
                        <li class="nav-item">
                            <a href="#businessLoanApprovals" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="businessLoanApprovals">Approvals</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName,$businessLoanApprovalsArray) ? 'mega-dropdown-menu show' : '' }}" id="businessLoanApprovals">
                                <ul class="nav nav-sm flex-column">
                                    @canany(['business_loan-approval-verification-view'])
                                    <li class="nav-item">
                                        <a href="{{route('business_loan.business_loan_approvals.index')}}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_approvals.index') ? 'active' : '' }}">Verification</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-approval-call_center_approval-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.business_loan_call_center') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_call_center') ? 'active' : '' }}">Call
                                            Center Approval</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-approval-bm_approval-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.business_loan_view_bm_approve') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_view_bm_approve') ? 'active' : '' }}">BM
                                            Approval</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-approval-rm_approval-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.business_loan_view_rm_approve') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_view_rm_approve') ? 'active' : '' }}">RM
                                            Approval</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-approval-pm_approval-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.business_loan_view_pm_approve') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_view_pm_approve') ? 'active' : '' }}">PM
                                            Approval</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-approval-hoo_approval-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.business_loan_view_hoo_approve') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_view_hoo_approve') ? 'active' : '' }}">HOO
                                            Approval</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-approval-payment_cancel-approve'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_loan_payment_cancel_approval') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_loan_payment_cancel_approval') ? 'active' : '' }}">Payment
                                            Cancel</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-approval-payment_cancel-approve'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_view_facility_writeoff_approve') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_view_facility_writeoff_approve') ? 'active' : '' }}">Write Off Approval</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-approval-settlement_and_rebate-approve'])
                                    <li class="nav-item">
                                        <a href="{{ route('bl_settlement_and_rebate.bl_rebate_approval') }}" class="nav-link menu-link {{ request()->routeIs('bl_settlement_and_rebate.bl_rebate_approval') ? 'active' : '' }}">Settlement
                                            & Rebate</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-approval-default_write_off-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_default_write_off_approval') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_default_write_off_approval') ? 'active' : '' }}">Default
                                            Write-off</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-approval-loan_cancellation-module','business_loan-approval-loan_cancellation-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_facility_cancel.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_facility_cancel.index') ? 'active' : '' }}">Facility
                                            Cancellation</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-approval-reshedule-module','business_loan-approval-reshedule-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_reschedule_approval_view') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_reschedule_approval_view') ? 'active' : '' }}">Reschedule
                                            Approve</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-cashier-collection_data-reject_approve'])
                                    <li class="nav-item">
                                        <a href="{{ route('bl.bl_collection_data_rejection_request_list') }}" class="nav-link menu-link {{ request()->routeIs('bl.bl_collection_data_rejection_request_list') ? 'active' : '' }}">Collection Data Rejection</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-cashier-facility_charges_cancel-approve'])
                                    <li class="nav-item">
                                        <a href="{{ route('bl.bl_facility_charges_cancel_list') }}" class="nav-link menu-link {{ request()->routeIs('bl.bl_facility_charges_cancel_list') ? 'active' : '' }}">Charges
                                            Cancel Approval</a>
                                    </li>
                                    @endcanany
                                </ul>
                            </div>
                        </li>
                        @endcan
                        @can('business_loan-finance-finance-access')
                        <li class="nav-item">
                            <a href="#businessLoanFinance" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="businessLoanFinance">Finance</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName,$businessLoanFinanceArray) ? 'mega-dropdown-menu show' : '' }}" id="businessLoanFinance">
                                <ul class="nav nav-sm flex-column">
                                    @canany(['business_loan-finance-data_sheet-module','business_loan-finance-data_sheet-view'])
                                    <li class="nav-item">
                                        <a href="{{route('business_loan.bl_data_sheet.index')}}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_data_sheet.index') ? 'active' : '' }}">Credit
                                            Approval</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-finance-activate_facility-module','business_loan-finance-activate_facility-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.business_loan_view_loan_active') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_view_loan_active') ? 'active' : '' }}">Activate
                                            Facility</a>
                                    </li>
                                    @endcanany
                                </ul>
                            </div>
                        </li>
                        @endcan
                        @can('business_loan-document-document-access')
                        <li class="nav-item">
                            <a href="#groupLoanDocuments" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="groupLoanDocuments">Documents</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName,$businessLoanDocumentationArray) ? 'mega-dropdown-menu show' : '' }}" id="groupLoanDocuments">
                                <ul class="nav nav-sm flex-column">
                                    @canany(['business_loan-document-letter_inactive-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.business_loan_letter_inactive_view') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_letter_inactive_view') ? 'active' : '' }}">Letter
                                            Inactive</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-document-reminder_letter-module','business_loan-document-reminder_letter-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.business_loan_reminder_letters.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_letter_inactive_view.index') ? 'active' : '' }}">Reminder
                                            Letters</a>
                                    </li>
                                    @endcanany
                                    @canany(['business_loan-document-agreement-module','business_loan-document-agreement-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.business_loan_agreement.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_agreement.index') ? 'active' : '' }}">Agreement
                                            Print</a>
                                    </li>
                                    @endcanany
                                </ul>
                            </div>
                        </li>
                        @endcan
                        @can('business_loan-report-report-access')
                        <li class="nav-item">
                            <a href="#businessLoanReports" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="businessLoanReports">Reports</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName,$businessLoanReportArray) ? 'show' : '' }}" id="businessLoanReports">
                                <ul class="nav nav-sm flex-column">
                                    @can('business_loan-report-customer_detail-view')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_customer_report') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_customer_report') ? 'active' : '' }}">Customers</a>
                                    </li>
                                    @endcan
                                    @can('business_loan-report-family_detail-view')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_customer_familiy_details_report') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_customer_familiy_details_report') ? 'active' : '' }}">Customers
                                            Family Details</a>
                                    </li>
                                    @endcan

                                    @can('business_loan-report-guarantor_detail-view')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_guarantor_details_report') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_guarantor_details_report') ? 'active' : '' }}">Guarantor
                                            Details</a>
                                    </li>
                                    @endcan
                                    @can('business_loan-report-loan_detail-view')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_facility_details_report') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_facility_details_report') ? 'active' : '' }}">Facility
                                            Details</a>
                                    </li>
                                    @endcan
                                    @can('business_loan-report-facility_charge-view')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_facility_charges_report') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_facility_charges_report') ? 'active' : '' }}">Facility
                                            Charges</a>
                                    </li>
                                    @endcan
                                     @canany(['business_loan-report-collection_data-view'])
                                    <li class="nav-item">
                                        <a href="{{ route('bl.bl_collection_details_report') }}" class="nav-link menu-link {{ request()->routeIs('bl.bl_collection_details_report') ? 'active' : '' }}">Collection Data</a>
                                    </li>
                                     @endcanany
                                    @can('business_loan-report-ledger_card-view')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_ladger_card') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_ladger_card') ? 'active' : '' }}">Ledger
                                            Card</a>
                                    </li>
                                    @endcan
                                    @can('business_loan-report-installment-view')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_installment_report') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_installment_report') ? 'active' : '' }}">Installment
                                            Report</a>
                                    </li>
                                    @endcan
                                    @can('business_loan-report-area_detail-view')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_areas_details') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_areas_details') ? 'active' : '' }}">Areas
                                            Report</a>
                                    </li>
                                    @endcan
                                    @can('business_loan-report-portfolio_detail-view')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_portfolio_details') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_portfolio_details') ? 'active' : '' }}">Portfolio
                                            Report</a>
                                    </li>
                                    @endcan
                                    @canany(['business_loan-report-recovery_breakup-module','business_loan-report-recovery_breakup-view'])
                                    <li class="nav-item"><a href="{{route('business_loan.business_loan_recovery_breakup_report')}}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_recovery_breakup_report') ? 'active' : '' }}">Recovery
                                            Break Up Report
                                        </a></li>
                                    @endcanany
                                    @canany(['business_loan-report-due_report-module','business_loan-report-due_report-view'])
                                    <li class="nav-item"><a href="{{route('business_loan.business_loan_due_report')}}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_due_report') ? 'active' : '' }}">Due
                                            Report
                                        </a></li>
                                    @endcanany
                                    @canany(['business_loan-report-cbsl_report-module','business_loan-report-cbsl_report-view'])
                                    <li class="nav-item"><a href="{{route('business_loan.business_loan_cbsl_report')}}" class="nav-link menu-link {{ request()->routeIs('business_loan.business_loan_cbsl_report') ? 'active' : '' }}">CBSL
                                            Report
                                        </a></li>
                                    @endcanany
                                    @canany(['business_loan-report-cbsl_report-module','business_loan-report-penalty_income_collection-view'])
                                    <li class="nav-item"><a href="{{route('business_loan.bl_penalty_income_collection')}}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_penalty_income_collection') ? 'active' : '' }}">Penalty Income Collection</a></li>
                                    @endcanany
                                    @canany(['business_loan-report-cbsl_report-module','business_loan-report-bl_par_report-view'])
                                    <li class="nav-item"><a href="{{route('business_loan.bl_par_report')}}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_par_report') ? 'active' : '' }}">PAR</a></li>
                                    @endcanany
                                </ul>
                            </div>
                        </li>
                        @endcan
                    </ul>
                </div>
            </li>
            @endcan
            {{-- End of Business Laon Menu--}}
            {{-- Start Leasing  --}}
             @can('leasing-leasing-leasing-access')
                    <li class="nav-item">
                        <a class="nav-link menu-link {{ in_array($controllerName, $leasingArray) ? 'active' : '' }}" href="#sidebarLeasing" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLeasing">
                            <i class="ri-car-washing-line"></i> <span>Leasing</span>
                        </a>
                        <div class="collapse menu-dropdown {{ in_array($controllerName, $leasingArray) ? 'mega-dropdown-menu show' : '' }}" id="sidebarLeasing">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('leasing.leasing_dashboard.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_dashboard.index') ? 'active' : '' }}">Dashboard</a>
                                </li>

                                @can('leasing-product-product_all-access')
                                <li class="nav-item">
                                    <a href="#leasingProductSection" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="leasingProductSection">Products</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName, $leasingProductSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="leasingProductSection">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['leasing-product-product-module','leasing-product-product-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_product.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_product.index') ? 'active' : '' }}">Products</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan

                                @canany(['leasing-application-application_all-access'])
                                <li class="nav-item">
                                    <a href="#leasingApplication" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="leasingApplication">Application</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName, $leasingApplicationArray) ? 'mega-dropdown-menu show' : '' }}" id="leasingApplication">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['leasing-application-supplier_details-module', 'leasing-application-supplier_details-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_supplier_details.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_supplier_details.index') ? 'active' : '' }}">Supplier Details</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-application-family_details-module', 'leasing-application-family_details-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_customer_family_details.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_customer_family_details.index') ? 'active' : '' }}">Family Details</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-application-credit_evaluation-module', 'leasing-application-credit_evaluation-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_credit_evaluation.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_credit_evaluation.index') ? 'active' : '' }}">@lang('translation.credit_evaluation')</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-application-guarantor_details-module', 'leasing-application-guarantor_details-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_guarantor_details.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_guarantor_details.index') ? 'active' : '' }}">Guarantors</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-application-introducer_details-module', 'leasing-application-introducer_details-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_introducer_details.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_introducer_details.index') ? 'active' : '' }}">Introducers</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-application-vehicle_details-module', 'leasing-application-vehicle_details-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_vehicle_details.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_vehicle_details.index') ? 'active' : '' }}">Vehicle Details</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-application-facility_details-module', 'leasing-application-facility_details-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_facility_details.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_facility_details.index') ? 'active' : '' }}">Facility Details</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-application-cheque_define-module', 'leasing-application-cheque_define-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_cheque_define.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_cheque_define.index') ? 'active' : '' }}">Cheque Define</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-application-pdc_security-module', 'leasing-application-pdc_security-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_pdc_security.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_pdc_security.index') ? 'active' : '' }}">@lang('translation.pdc_security')</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-application-cr_update-module', 'leasing-application-cr_update-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_cr_update.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_cr_update.index') ? 'active' : '' }}">CR Update</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcanany

                                @can('leasing-operation-operation-access')
                                <li class="nav-item">
                                    <a href="#leasingOperation" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="leasingOperation">Operation</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName, $leasingOperationArray) ? 'mega-dropdown-menu show' : '' }}" id="leasingOperation">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['leasing-operation-change_fdo-module','leasing-operation-change_fdo-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_change_fdo.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_change_fdo.index') ? 'active' : '' }}">Change FDO</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-operation-skip_due_date-module','leasing-operation-skip_due_date-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_skip_due_date.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_skip_due_date.index') ? 'active' : '' }}">@lang('translation.skip_due_date')</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-operation-settlement-module','leasing-operation-settlement-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_settlement.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_settlement.index') ? 'active' : '' }}">@lang('translation.settlement_and_rebate')</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-operation-write_off-module','leasing-operation-write_off-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_write_off.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_write_off.index') ? 'active' : '' }}">Write Off</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-operation-yard_process-module','leasing-operation-yard_process-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.yard_process.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.yard_process.index') ? 'active' : '' }}">Yard Process</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-operation-reschedule-module','leasing-operation-reschedule-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_re_schedule.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_re_schedule.index') ? 'active' : '' }}">Reschedule</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-operation-customer_follow-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_customer_follow_up.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_customer_follow_up.index') ? 'active' : '' }}">Customer Follow Up</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan

                                @can('leasing-document-document-access')
                                <li class="nav-item">
                                    <a href="#leasingDocuments" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="leasingDocuments">Documents</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName, $leasingDocumentArray) ? 'mega-dropdown-menu show' : '' }}" id="leasingDocuments">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['leasing-document-letter_inactive-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_letter_inactive_view') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_letter_inactive_view') ? 'active' : '' }}">Letter Inactive</a>
                                            </li>
                                            @endcanany
                                            @canany(['leasing-document-cr_book_print-module','leasing-document-cr_book_print-print'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_cr_book_print') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_cr_book_print') ? 'active' : '' }}">CR Book Print</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-document-reminder_letters-module','leasing-document-reminder_letters-print'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_reminder_letters.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_reminder_letters.index') ? 'active' : '' }}">Reminder Letters</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-document-po_print-module','leasing-document-po_print-print'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_po_print.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_po_print.index') ? 'active' : '' }}">PO Print</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan

                                @can('leasing-approval-approval-access')
                                <li class="nav-item">
                                    <a href="#leasingApprovals" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="leasingApprovals">Approvals</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName, $leasingApprovalsArray) ? 'mega-dropdown-menu show' : '' }}" id="leasingApprovals">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['leasing-approval-verification-module','leasing-approval-verification-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_approvals.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_approvals.index') ? 'active' : '' }}">Verification</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-call_center_approval-module','leasing-approval-call_center_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_call_center') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_call_center') ? 'active' : '' }}">Call Center Approval</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-bm_approval-module','leasing-approval-bm_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_view_bm_approve') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_bm_approve') ? 'active' : '' }}">BM Approval</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-rm_approval-module','leasing-approval-rm_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_view_rm_approve') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_rm_approve') ? 'active' : '' }}">RM Approval</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-pm_approval-module','leasing-approval-pm_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_view_pm_approve') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_pm_approve') ? 'active' : '' }}">PM Approval</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-hoo_approval-module','leasing-approval-hoo_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_view_hoo_approve') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_hoo_approve') ? 'active' : '' }}">HOO Approval</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-settlement_and_rebate-module','leasing-approval-settlement_and_rebate-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_settlement_rebate_approval') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_settlement_rebate_approval') ? 'active' : '' }}">Settlement & Rebate</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-default_write_off_approval-module','leasing-approval-default_write_off_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_default_write_off_approval') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_default_write_off_approval') ? 'active' : '' }}">Default Write Off Approval</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-write_off_approval-module','leasing-approval-write_off_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_view_facility_write-off_approve') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_facility_write-off_approve') ? 'active' : '' }}">Write Off Approval</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-yard_process_settlement-module','leasing-approval-yard_process_settlement-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_view_yard_settlement_approve') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_yard_settlement_approve') ? 'active' : '' }}">Yard Process Settlement Approval</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-yard_process_transfer-module','leasing-approval-yard_process_transfer-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_view_yard_transfer_approve') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_yard_transfer_approve') ? 'active' : '' }}">Yard Process Transfer Approval</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-yard_process_auction-module','leasing-approval-yard_process_auction-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_view_yard_auction_approve') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_yard_auction_approve') ? 'active' : '' }}">Yard Process Auction Approval</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-leasing_payment_cancel_approval-module','leasing-approval-leasing_payment_cancel_approval-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_loan_payment_cancel_approval') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_loan_payment_cancel_approval') ? 'active' : '' }}">Payment Cancel Approval</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-loan_cancellation-module','leasing-approval-loan_cancellation-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_facility_charges_cancel_list') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_facility_charges_cancel_list') ? 'active' : '' }}">Charges Cancel Approval</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-loan_cancellation-module','leasing-approval-loan_cancellation-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_facility_cancel.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_facility_cancel.index') ? 'active' : '' }}">Facility Cancellation</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-approval-reschedule-module','leasing-approval-reschedule-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_reschedule_approval_view') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_reschedule_approval_view') ? 'active' : '' }}">Reschedule Approve</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan

                                @can('leasing-finance-finance-access')
                                <li class="nav-item">
                                    <a href="#leasingFinance" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="leasingFinance">Finance</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName, $leasingFinanceArray) ? 'mega-dropdown-menu show' : '' }}" id="leasingFinance">
                                        <ul class="nav nav-sm flex-column">
                                            @canany(['leasing-finance-data_sheet-module','leasing-finance-data_sheet-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_data_sheet.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_data_sheet.index') ? 'active' : '' }}">Credit Approval</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-finance-activate_facility-module','leasing-finance-activate_facility-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_view_loan_active') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_view_loan_active') ? 'active' : '' }}">Activate Facility</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan

                                @can('leasing-report-report-access')
                                <li class="nav-item">
                                    <a href="#leasingReportsMenu" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="leasingReportsMenu">Reports</a>
                                    <div class="collapse menu-dropdown {{ in_array($controllerName, $leasingReportArray) ? 'mega-dropdown-menu show' : '' }}" id="leasingReportsMenu">
                                        <ul class="nav nav-sm flex-column">
                                            @can('leasing-report-customer_detail-view')
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_customer_report') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_customer_report') ? 'active' : '' }}">Customers</a>
                                            </li>
                                            @endcan

                                            @can('leasing-report-family_detail-view')
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_customer_family_details_report') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_customer_family_details_report') ? 'active' : '' }}">Customers Family Details</a>
                                            </li>
                                            @endcan

                                            @can('leasing-report-guarantor_detail-view')
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_guarantor_details_report') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_guarantor_details_report') ? 'active' : '' }}">Guarantor Details</a>
                                            </li>
                                            @endcan

                                            @can('leasing-report-loan_detail-view')
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_facility_details_report') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_facility_details_report') ? 'active' : '' }}">Facility Details</a>
                                            </li>
                                            @endcan

                                            @can('leasing-report-facility_charge-view')
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_facility_charges_report') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_facility_charges_report') ? 'active' : '' }}">Facility Charges</a>
                                            </li>
                                            @endcan

                                            @can('leasing-report-ledger_card-view')
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_ledger_card') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_ledger_card') ? 'active' : '' }}">Ledger Card</a>
                                            </li>
                                            @endcan

                                            @can('leasing-report-installment-view')
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_installment_report') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_installment_report') ? 'active' : '' }}">Installment Report</a>
                                            </li>
                                            @endcan

                                            @can('leasing-report-area_detail-view')
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_areas_details') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_areas_details') ? 'active' : '' }}">Areas Report</a>
                                            </li>
                                            @endcan

                                            @can('leasing-report-portfolio_detail-view')
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_portfolio_details') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_portfolio_details') ? 'active' : '' }}">Portfolio Report</a>
                                            </li>
                                            @endcan

                                            @canany(['leasing-report-recovery_breakup-module','leasing-report-recovery_breakup-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_recovery_breakup_report') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_recovery_breakup_report') ? 'active' : '' }}">Recovery Break Up Report</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-report-due_report-module','leasing-report-due_report-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_due_report') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_due_report') ? 'active' : '' }}">Due Report</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-report-cbsl_report-module','leasing-report-cbsl_report-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_cbsl_report') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_cbsl_report') ? 'active' : '' }}">CBSL Report</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-report-cbsl_report-module','leasing-report-penalty_income_collection-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_penalty_income_collection') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_penalty_income_collection') ? 'active' : '' }}">Penalty Income Collection</a>
                                            </li>
                                            @endcanany

                                            @canany(['leasing-report-cbsl_report-module','leasing-report-par-view'])
                                            <li class="nav-item">
                                                <a href="{{ route('leasing.leasing_par_report') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_par_report') ? 'active' : '' }}">PAR</a>
                                            </li>
                                            @endcanany
                                        </ul>
                                    </div>
                                </li>
                                @endcan
                            </ul>
                        </div>
                    </li>
                    @endcan
            {{-- End Leasing  --}}
            {{-- Pawning Menu--}}
        @can('pawning-pawning-pawning-access')
        <li class="nav-item">
            <a class="nav-link menu-link {{ in_array($controllerName,$pawningSectionArray) ? 'active' : '' }}" href="#sidebarpawning" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarpawning">
                <i class="ri-medal-line"></i> <span>@lang('translation.pawning')</span>
            </a>
            <div class="collapse menu-dropdown {{ in_array($controllerName, $pawningSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="sidebarpawning">

                <ul class="nav nav-sm flex-column">
                    <li class="nav-item">
                        <a href="#pawning_product" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="pawning_product">Product
                        </a>
                        <div class="collapse menu-dropdown  {{ in_array($controllerName,$pawningSectionProductArray) ? 'mega-dropdown-menu show' : '' }}" id="pawning_product">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_product.index') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_product.index') ? 'active' : '' }}">Product</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>

                <ul class="nav nav-sm flex-column">
                    <li class="nav-item">
                        <a href="#pawning_loan_section" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="pawning_loan_section">Application
                        </a>
                        <div class="collapse menu-dropdown  {{ in_array($controllerName,$pawningSectionApplicationArray) ? 'mega-dropdown-menu show' : '' }}" id="pawning_loan_section">
                            <ul class="nav nav-sm flex-column">
                                @canany(['pawning-application-facility-module','pawning-application-facility-view'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawninig_loans.index') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawninig_loans.index') ? 'active' : '' }}">@lang('translation.loan')</a>
                                </li>
                                @endcanany
                                @canany(['pawning-application-facility-create'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawninig_loans.pawninig_loan_create') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawninig_loans.pawninig_loan_create') ? 'active' : '' }}">@lang('translation.loan')
                                        @lang('translation.create')</a>
                                </li>
                                @endcanany
                            </ul>
                        </div>
                    </li>
                </ul>

                <ul class="nav nav-sm flex-column">
                    <li class="nav-item">
                        <a href="#loanaPawningOperation" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="loanaPawningOperation">Operation</a>
                        </a>
                        <div class="collapse menu-dropdown   {{ in_array($controllerName,$pawningSectionOperationArray) ? 'mega-dropdown-menu show' : '' }} " id="loanaPawningOperation">
                            <ul class="nav nav-sm flex-column">
                                @canany(['pawning-operation-facility-module','pawning-operation-facility-cash_out'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_loan_cash_out.index') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_loan_cash_out.index') ? 'active' : '' }}">Cash-out</a>
                                </li>
                                @endcanany
                                 @canany(['pawning-operation-facility-module','pawning-operation-facility-cancel'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_get_loan_cancel_list') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_get_loan_cancel_list') ? 'active' : '' }}">Loan
                                        Cancellation</a>
                                </li>
                                @endcanany
                                 @canany(['pawning-operation-facility-module','pawning-operation-facility-follow_ups'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.reports.pawning_follow_ups') }}" class="nav-link menu-link {{ request()->routeIs('pawning.reports.pawning_follow_ups') ? 'active' : '' }}">Customer
                                        Follow ups
                                    </a>
                                </li>
                                @endcanany
                                {{-- <li class="nav-item">
                                    <a href="{{ route('pawning.reports.credit_debit_note') }}" class="nav-link menu-link ">Credit / Debit</a>
                                </li> --}}
                            </ul>
                        </div>
                    </li>
                </ul>
                <ul class="nav nav-sm flex-column">
                    <li class="nav-item">
                        <a href="#loanaDocuments" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="loanaDocuments">Documents</a>
                        </a>
                        <div class="collapse menu-dropdown {{ in_array($controllerName,$pawningSectionDocumentArray) ? 'mega-dropdown-menu show' : '' }}" id="loanaDocuments">
                            <ul class="nav nav-sm flex-column">
                                 @canany(['pawning-documents-reminder_letter-create','pawning-documents-reminder_letter-view'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.reminder_letters') }}" class="nav-link menu-link ">Reminder Letters
                                    </a>
                                </li>
                                 @endcanany
                                 @canany(['pawning-application-facility-print'])
                                <li class="nav-item">
                                    <a href="{{route('pawning.ticket_print.index') }}" class="nav-link menu-link {{ request()->routeIs('pawning.ticket_print.index') ? 'active' : '' }}">Ticket Reprint
                                    </a>
                                </li>
                                 @endcanany
                                  @canany(['pawning-application-facility-print'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.receipt_print') }}" class="nav-link menu-link ">Receipt
                                        Reprint</a>
                                </li>
                                 @endcanany
                            </ul>
                        </div>
                    </li>
                </ul>
                <ul class="nav nav-sm flex-column">
                    <li class="nav-item">
                        <a href="#loanapproval" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="loanapproval">Approval
                        </a>
                        <div class="collapse menu-dropdown  {{ in_array($controllerName,$pawningSectionApprovalArray) ? 'mega-dropdown-menu show' : '' }}" id="loanapproval">
                            <ul class="nav nav-sm flex-column">
                                @canany(['pawning-Approval-facility_approval-first_approval'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.loan_approval.index',['param' =>1]) }}" class="nav-link menu-link {{ request()->routeIs('pawning.loan_approval.index') ? 'active' : '' }}">
                                        Approval - (0 - 499,999)</a>
                                </li>
                                @endcanany
                                @canany(['pawning-Approval-facility_approval-second_approval'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.loan_approval.index',['param' =>2]) }}" class="nav-link menu-link {{ request()->routeIs('pawning.loan_approval.index') ? 'active' : '' }}">Approval
                                        - (500,000 > X)</a>
                                </li>
                                 @endcanany
                                 @canany(['pawning-Approval-facility_approval-facility_cancel'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_loan_cancel.index') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_loan_cancel.index') ? 'active' : '' }}">Loan
                                        Cancellation
                                    </a>
                                </li>
                                 @endcanany
                                 @canany(['pawning-Approval-facility_approval-payment_cancel'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.payment_cancel_approvel') }}" class="nav-link menu-link {{ request()->routeIs('pawning.payment_cancel_approvel') ? 'active' : '' }}">Payment Cancel Approvel</a>
                                </li>
                                 @endcanany
                                 @canany(['pawning-Approval-facility_approval-payment_vawe_off'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.wave_off_approvel') }}" class="nav-link menu-link {{ request()->routeIs('pawning.wave_off_approvel') ? 'active' : '' }}">Payment
                                        Wave Off</a>
                                </li>
                                @endcanany
                            </ul>
                        </div>
                    </li>
                </ul>
                <ul class="nav nav-sm flex-column">
                    <li class="nav-item">
                        <a href="#loanReport" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="loanReport">Report
                        </a>
                        <div class="collapse menu-dropdown {{ in_array($controllerName,$pawningSectionReportArray) ? 'mega-dropdown-menu show' : '' }}" id="loanReport">
                            <ul class="nav nav-sm flex-column">
                                 @canany(['pawning-pawning_report-access-module','pawning-pawning_report-access-customer_details'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_customer_details') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_customer_details') ? 'active' : '' }}">Customer List</a>
                                </li>
                                @endcanany
                                @canany(['pawning-pawning_report-access-module','pawning-pawning_report-access-facility_details'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_loan_details') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_loan_details') ? 'active' : ''  }}">Facility Details</a>
                                </li>
                                @endcanany
                                <li class="nav-item">
                                    {{-- <a href="{{ route('pawning.loan_charges') }}" class="nav-link menu-link ">Facility Charges </a> --}}
                                </li>
                                 @canany(['pawning-pawning_report-access-module','pawning-pawning_report-access-receipt_summary'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_receipt_summary') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_receipt_summary') ? 'active' : ''  }}"> Receipt Summary</a>
                                </li>
                                @endcanany
                                 @canany(['pawning-pawning_report-access-module','pawning-pawning_report-access-daily_summary'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_daily_summary') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_daily_summary') ? 'active' : ''  }}">Daily Summery </a>
                                </li>
                                @endcanany
                                @canany(['pawning-pawning_report-access-module','pawning-pawning_report-access-monthly_summary'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_monthly_summary') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_monthly_summary') ? 'active' : ''  }}">Monthly Summery </a>
                                </li>
                                @endcanany
                                @canany(['pawning-pawning_report-access-module','pawning-pawning_report-access-fulldetails'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_fulldetails') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_fulldetails') ? 'active' : ''  }}"> Full Details </a>
                                </li>
                                 @endcanany
                                  @canany(['pawning-pawning_report-access-module','pawning-pawning_report-access-article_registers'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_article_register') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_article_register') ? 'active' : ''  }}"> Article Registers</a>
                                </li>
                                 @endcanany
                                {{-- <li class="nav-item">
                                    <a href="{{ route('pawning.reports.redemption_report') }}" class="nav-link menu-link "> Redemption Details</a>
                                </li> --}}
                                {{-- <li class="nav-item">
                                    <a href="{{ route('pawning.reports.daily_receipt') }}" class="nav-link menu-link "> Daily Receipt</a>
                                </li> --}}
                                {{-- <li class="nav-item">
                                    <a href="{{ route('pawning.reports.daily_settlement_report') }}" class="nav-link menu-link ">Daily Settlement Report</a>
                                </li> --}}
                                @canany(['pawning-pawning_report-access-module','pawning-pawning_report-access-receipt_cancellation'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_receiptCancellation') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_receiptCancellation') ? 'active' : ''  }}"> Receipt Cancel Details</a>
                                </li>
                                @endcanany
                                 @canany(['pawning-pawning_report-access-module','pawning-pawning_report-access-ticket_cancellation'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_ticketCancellation') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_ticketCancellation') ? 'active' : ''  }}"> Ticket Cancel Details</a>
                                </li>
                                 @endcanany
                                  @canany(['pawning-pawning_report-access-module','pawning-pawning_report-access-portfolio'])
                                <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_portfolio') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_portfolio') ? 'active' : ''  }}"> Portfolio Details</a>
                                </li>
                                @endcanany
                                {{-- <li class="nav-item">
                                    <a href="{{ route('pawning.pawning_follow_ups') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_ticketCancellation') ? 'active' : ''  }}"> Follow up list</a>
                                </li> --}}

                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </li>
        @endcan
        {{-- End of Pawning Menu--}}
            {{-- Finance Menu--}}
            @can('finance-finance-finance-access')
            <li class="nav-item">
                <a class="nav-link menu-link {{ in_array($controllerName, $financeArray) ? 'active' : '' }}" href="#sidebarFinance" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarFinance">
                    <i class="ri-money-dollar-box-line"></i> <span>@lang('translation.finance')</span>
                </a>
                <div class="collapse menu-dropdown {{ in_array($controllerName,$financeArray) ? 'mega-dropdown-menu show' : '' }}" id="sidebarFinance">
                    <ul class="nav nav-sm flex-column">
                        @can('finance-finance-main_category-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.main_category.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.main_category.index') ? 'active' : '' }}">@lang('translation.mainCategory')</a>
                        </li>
                        @endcan
                        @can('finance-finance-sub_category-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.sub_category.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.sub_category.index') ? 'active' : '' }}">@lang('translation.subCategory')</a>
                        </li>
                        @endcan
                        @can('finance-finance-category-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.category.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.category.index') ? 'active' : '' }}">@lang('translation.category')</a>
                        </li>
                        @endcan
                        @can('finance-finance-chart_of_account-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.chart_of_account.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.chart_of_account.index') ? 'active' : '' }}">@lang('translation.chartofaccounts')</a>
                        </li>
                        @endcan
                        @can('finance-finance-credit_debit_note-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.credit_debit_note.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.credit_debit_note.index') ? 'active' : '' }}">@lang('translation.creditdebitnote')</a>
                        </li>
                        @endcan
                        @can('finance-finance-journal_entries-view')
                        <li class="nav-item">
                            <a href="#JournalEntry" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="JournalEntry">Journal Entry</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName, $financeJournalEntryArray) ? 'mega-dropdown-menu show' : '' }}" id="JournalEntry">
                                <ul class="nav nav-sm flex-column">
                                    @can('finance-finance-journal_entries-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.journal_entries.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.journal_entries.index') ? 'active' : '' }}">@lang('translation.journalentries')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-journal_entries-approve')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.journal_entries.approval') }}" class="nav-link menu-link {{ request()->routeIs('finance.journal_entries.approval') ? 'active' : '' }}">@lang('translation.journalentryapprovals')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-journal_entries-reverse')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.journal_entries.reversal') }}" class="nav-link menu-link {{ request()->routeIs('finance.journal_entries.reversal') ? 'active' : '' }}">@lang('translation.journalentryreversal')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-journal_entries-reverse_approve')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.journal_entries.reverse_approval') }}" class="nav-link menu-link {{ request()->routeIs('finance.journal_entries.reverse_approval') ? 'active' : '' }}">@lang('translation.journalentryreverseapproval')</a>
                                    </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                        @endcan
                        @can('finance-finance-customer-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.customer.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.customer.index') ? 'active' : '' }}">@lang('translation.customercreate')</a>
                        </li>
                        @endcan
                        @can('finance-finance-supplier-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.supplier.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.supplier.index') ? 'active' : '' }}">@lang('translation.suppliercreate')</a>
                        </li>
                        @endcan
                        @can('finance-finance-finance_products-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.finance_products.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.finance_products.index') ? 'active' : '' }}">@lang('translation.products')</a>
                        </li>
                        @endcan
                        @can('finance-finance-purchase_order-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.purchase_order.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.purchase_order.index') ? 'active' : '' }}">@lang('translation.purchaseorders')</a>
                        </li>
                        @endcan
                        @can('finance-finance-goods_received_note-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.goods_received_note.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.goods_received_note.index') ? 'active' : '' }}">@lang('translation.goodsreceivednote')</a>
                        </li>
                        @endcan
                        @can('finance-finance-goods_return_note-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.goods_return_note.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.goods_return_note.index') ? 'active' : '' }}">@lang('translation.goodsreturnnote')</a>
                        </li>
                        @endcan
                        @can('finance-finance-goods_transfer_note-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.goods_transfer_note.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.goods_transfer_note.index') ? 'active' : '' }}">@lang('translation.goodstransfernote')</a>
                        </li>
                        @endcan
                        @can('finance-finance-stock_adjust_in-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.stock_adjust_in.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.stock_adjust_in.index') ? 'active' : '' }}">@lang('translation.stockadjustin')</a>
                        </li>
                        @endcan
                        @canany(['finance-finance-fixed_asset_main-view', 'finance-finance-fixed_asset_sub-view', 'finance-finance-fixed_asset-view'])
                        <li class="nav-item">
                            <a href="#FixedAsset" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="FixedAsset">Fixed Asset</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName, $financeFixedAssetArray) ? 'mega-dropdown-menu show' : '' }}" id="FixedAsset">
                                <ul class="nav nav-sm flex-column">
                                    @can('finance-finance-fixed_asset_main-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.fixed_asset_main.index') }}" class="nav-link {{ $controllerName == 'fixed_asset_main' ? 'active' : '' }}">@lang('translation.mainCategory')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-fixed_asset_sub-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.fixed_asset_sub.index') }}" class="nav-link {{ $controllerName == 'fixed_asset_sub' ? 'active' : '' }}">@lang('translation.subCategory')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-fixed_asset-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.fixed_asset.index') }}" class="nav-link {{ $controllerName == 'fixed_asset' ? 'active' : '' }}">@lang('translation.fixedasset')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-fixed_asset_disposal-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.fixed_asset_disposal.index') }}" class="nav-link {{ $controllerName == 'fixed_asset_disposal' ? 'active' : '' }}">@lang('translation.fixedassetdisposal')</a>
                                    </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                        @endcan
                        @canany(['finance-finance-petty_cash-view', 'finance-finance-petty_cash-reimbursement'])
                        <li class="nav-item">
                            <a href="#PettyCash" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="PettyCash">Petty Cash</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName, $financePettyCashArray) ? 'mega-dropdown-menu show' : '' }}" id="PettyCash">
                                <ul class="nav nav-sm flex-column">
                                    @can('finance-finance-petty_cash-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.petty_cash.index') }}" class="nav-link {{ $controllerName == 'petty_cash' ? 'active' : '' }}">@lang('translation.pettycash')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-petty_cash-reimbursement')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.petty_cash_reimbursement.index') }}" class="nav-link {{ $controllerName == 'petty_cash_reimbursement' ? 'active' : '' }}">@lang('translation.pettycashreimbursement')</a>
                                    </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                        @endcan
                        @can('finance-finance-supplier_advance_payment-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.supplier_advance_payment.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.supplier_advance_payment.index') ? 'active' : '' }}">@lang('translation.supplieradvancepayments')</a>
                        </li>
                        @endcan
                        @can('finance-finance-supplier_payment-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.supplier_payment.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.supplier_payment.index') ? 'active' : '' }}">@lang('translation.supplierpayments')</a>
                        </li>
                        @endcan
                        @can('finance-finance-other_supplier_payment-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.other_supplier_payment.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.other_supplier_payment.index') ? 'active' : '' }}">@lang('translation.othersupplierpayments')</a>
                        </li>
                        @endcan
                        @can('finance-finance-other_payment-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.other_payment.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.other_payment.index') ? 'active' : '' }}">@lang('translation.otherpayments')</a>
                        </li>
                        @endcan
                        @can('finance-finance-scheduled_payment-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.scheduled_payment.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.scheduled_payment.index') ? 'active' : '' }}">@lang('translation.scheduledpayments')</a>
                        </li>
                        @endcan
                        @can('finance-finance-scheduled_payment_list-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.scheduled_payment_list.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.scheduled_payment_list.index') ? 'active' : '' }}">@lang('translation.scheduledpaymentlists')</a>
                        </li>
                        @endcan
                        @can('finance-finance-payment_voucher-view')
                        <li class="nav-item">
                            <a href="#PaymentVoucher" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="PaymentVoucher">Payment</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName, $financePaymentVoucherArray) ? 'mega-dropdown-menu show' : '' }}" id="PaymentVoucher">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('finance.payment_voucher.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.payment_voucher.index') ? 'active' : '' }}">@lang('translation.paymentvouchers')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('finance.cheque_print.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.cheque_print.index') ? 'active' : '' }}">@lang('translation.chequeprint')</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        @endcan
                        @can('finance-finance-invoice-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.invoice.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.invoice.index') ? 'active' : '' }}">@lang('translation.inovices')</a>
                        </li>
                        @endcan
                        @can('finance-finance-customer_receipt-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.customer_receipt.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.customer_receipt.index') ? 'active' : '' }}">@lang('translation.customerreceipts')</a>
                        </li>
                        @endcan
                        @can('finance-finance-other_receipt-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.other_receipt.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.other_receipt.index') ? 'active' : '' }}">@lang('translation.otherreceipts')</a>
                        </li>
                        @endcan
                        @can('finance-finance-bank_transfer-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.bank_transfer.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.bank_transfer.index') ? 'active' : '' }}">@lang('translation.banktransfers')</a>
                        </li>
                        @endcan
                        @can('finance-finance-bank_reconciliation-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.bank_reconciliation.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.bank_reconciliation.index') ? 'active' : '' }}">@lang('translation.bankreconcilation')</a>
                        </li>
                        @endcan
                        @can('finance-finance-payment_return-view')
                        <li class="nav-item">
                            <a href="{{ route('finance.payment_return.index') }}" class="nav-link menu-link {{ request()->routeIs('finance.payment_return.index') ? 'active' : '' }}">@lang('translation.paymentreturn')</a>
                        </li>
                        @endcan
                        @can('finance-finance-reports-view')
                        <li class="nav-item">
                            <a href="#AdminCommonMenu" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="AdminCommonMenu">@lang('translation.reports')</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName, $financeReportArray) ? 'mega-dropdown-menu show' : '' }}" id="AdminCommonMenu">
                                <ul class="nav nav-sm flex-column">
                                    @can('finance-finance-report_supplier_list-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_supplier_list.index') }}" class="nav-link {{ $controllerName == 'report_supplier_list' ? 'active' : '' }}">@lang('translation.supplierlist')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_balance_aging-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_balance_aging.index') }}" class="nav-link {{ $controllerName == 'report_balance_aging' ? 'active' : '' }}">@lang('translation.balanceaging')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_grn_list-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_grn_list.index') }}" class="nav-link {{ $controllerName == 'report_grn_list' ? 'active' : '' }}">@lang('translation.grnlist')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_bank_account_list-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_bank_account_list.index') }}" class="nav-link {{ $controllerName == 'report_bank_account_list' ? 'active' : '' }}">@lang('translation.bankaccountlist')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_bank_transfer_list-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_bank_transfer_list.index') }}" class="nav-link {{ $controllerName == 'report_bank_transfer_list' ? 'active' : '' }}">@lang('translation.banktransferlist')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_bank_payments-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_bank_payments.index') }}" class="nav-link {{ $controllerName == 'report_bank_payments' ? 'active' : '' }}">@lang('translation.bankpayments')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_cheque_book_details-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_cheque_book_details.index') }}" class="nav-link {{ $controllerName == 'report_cheque_book_details' ? 'active' : '' }}">@lang('translation.chequebookdetails')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_suplier_payments-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_suplier_payments.index') }}" class="nav-link {{ $controllerName == 'report_suplier_payments' ? 'active' : '' }}">@lang('translation.supplierpayments')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_payment_return-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_payment_return.index') }}" class="nav-link {{ $controllerName == 'report_payment_return' ? 'active' : '' }}">@lang('translation.paymentreturn')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_petty_cash_details-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_petty_cash_details.index') }}" class="nav-link {{ $controllerName == 'report_petty_cash_details' ? 'active' : '' }}">@lang('translation.pettycashdetails')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_other_payment_details-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_other_payment_details.index') }}" class="nav-link {{ $controllerName == 'report_other_payment_details' ? 'active' : '' }}">@lang('translation.otherpaymentdetails')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_gl_list-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_gl_list.index') }}" class="nav-link {{ $controllerName == 'report_gl_list' ? 'active' : '' }}">@lang('translation.gllist')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_gl_activity_list-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_gl_activity_list.index') }}" class="nav-link {{ $controllerName == 'report_gl_activity_list' ? 'active' : '' }}">@lang('translation.glactivitylist')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_journal_entry_details-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_journal_entry_details.index') }}" class="nav-link {{ $controllerName == 'report_journal_entry_details' ? 'active' : '' }}">@lang('translation.journalentrydetails')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_cash_flow_statement-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_cash_flow_statement.index') }}" class="nav-link {{ $controllerName == 'report_cash_flow_statement' ? 'active' : '' }}">@lang('translation.cashflowstatement')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_trial_balance-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_trial_balance.index') }}" class="nav-link {{ $controllerName == 'report_trial_balance' ? 'active' : '' }}">@lang('translation.trialbalance')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_finance_performance-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_finance_performance.index') }}" class="nav-link {{ $controllerName == 'report_finance_performance' ? 'active' : '' }}">@lang('translation.statementoffinancialperformance')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_finance_position-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_finance_position.index') }}" class="nav-link {{ $controllerName == 'report_finance_position' ? 'active' : '' }}">@lang('translation.statementoffinancialposition')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_note_to_pl-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_note_to_pl.index') }}" class="nav-link {{ $controllerName == 'report_note_to_pl' ? 'active' : '' }}">@lang('translation.nottopandl')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_note_to_bs-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_note_to_bs.index') }}" class="nav-link {{ $controllerName == 'report_note_to_bs' ? 'active' : '' }}">@lang('translation.nottobalancesheet')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_audit_trial-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_audit_trial.index') }}" class="nav-link {{ $controllerName == 'report_audit_trial' ? 'active' : '' }}">@lang('translation.audittrail')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_fixed_asset_details-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_fixed_asset_details.index') }}" class="nav-link {{ $controllerName == 'report_fixed_asset_details' ? 'active' : '' }}">@lang('translation.fixedassetdetails')</a>
                                    </li>
                                    @endcan
                                    @can('finance-finance-report_stock_details-view')
                                    <li class="nav-item">
                                        <a href="{{ route('finance.report_stock_details.index') }}" class="nav-link {{ $controllerName == 'report_stock_details' ? 'active' : '' }}">@lang('translation.stockdetails')</a>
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
            {{-- End of Finance Menu--}}

            {{-- Savings Menu--}}
            {{-- @can('micro_loan-saving-saving_module-access')
                                    <li class="nav-item">
                                        <a href="#groupLoanSavingProduct" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="groupLoanDocuments">
                                            <i class="ri-bank-line"></i> <span>Savings</span>

                                        </a>
                                        <div class="collapse menu-dropdown {{ in_array($controllerName,$SavingsSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="groupLoanSavingProduct">
                                            <ul class="nav nav-sm flex-column">
                                                @canany(['micro_loan-saving-saving_product-module','micro_loan-saving-saving_product-view'])
                                                <li class="nav-item">
                                                    <a href="{{ route('group_loan.saving_product.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.saving_product.index') ? 'active' : '' }}">Product</a>
                                                </li>
                                                @endcanany
                                                @canany(['micro_loan-saving-saving_account-module','micro_loan-saving-saving_account-view'])
                                                <li class="nav-item">
                                                    <a href="{{ route('group_loan.saving_account.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.saving_account.index') ? 'active' : '' }}">Saving Account</a>
                                                </li>
                                                @endcanany
                                                 @canany(['micro_loan-report-saving_account-module','micro_loan-report-saving_account-view'])
                                                <li class="nav-item"><a href="{{route('group_loan.saving_accounts_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.saving_accounts_report') ? 'active' : '' }}">Saving Accounts Reports</a></li>
                                                @endcanany

                                                @canany(['micro_loan-report-saving_account-module','micro_loan-report-saving_account-view'])
                                                <li class="nav-item"><a href="{{route('group_loan.saving_account_transactions_report')}}" class="nav-link menu-link {{ request()->routeIs('group_loan.saving_account_transactions_report') ? 'active' : '' }}">Saving Account Transactions Reports</a></li>
                                                @endcanany
                                            </ul>
                                        </div>
                                    </li>
                                @endcan --}}
            {{-- End of Savings Menu--}}
            @can('hr-hr-hr-access')
            @if (session()->has('hr_token'))
                <li class="nav-item">
                    <a class="nav-link menu-link" href="javascript:void(0);" onclick="window.location.href = '{{ route('redirectToHr') }}';">
                        <i class="ri-group-line"></i> <span>HRM</span>
                    </a>
                </li>
            @endif
            @endcan
            {{-- Start new Cashier Menu--}}
            @php
            use Modules\Admin\app\Models\CashRegister;
            $CashRegister = CashRegister::where('user_id',auth()->user()->id)
            ->where('status','1')
            ->whereDate('date', '!=', now()->toDateString())
            ->latest('id')
            ->first();

            $check_register=CashRegister::where('user_id',auth()->user()->id)
            ->where('status','1')
            ->whereDate('date',now()->toDateString())
            ->latest('id')
            ->first();
            @endphp

            @if( $CashRegister)
            @can('cashier-cashier-cashier-access')
            <li class="nav-item">
                <a class="nav-link menu-link {{ in_array($controllerName, $CashierSectionArray) ? 'active' : '' }}" href="#sidebarCashierMenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCashirMenu">
                    <i class="ri-currency-line"></i> <span>Cashier</span>
                </a>
                <div class="collapse menu-dropdown {{ in_array($controllerName,$CashierSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="sidebarCashierMenu">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="#cachier_cash_delimination" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="cachier_cash_delimination">Delimitations</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName, $CashierSectionCashRegisteSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="cachier_cash_delimination">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('cashier.cashier_delimitations.index',['date' => $CashRegister->date]) }}" class="nav-link menu-link {{ request()->routeIs('cashier.cashier_delimitations.index') ? 'active' : '' }}">Delimitation</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </li>
            @endcan
            @else
            @if($check_register==null)
            @can('cashier-cashier-cashier-access')
            <li class="nav-item">
                <a class="nav-link menu-link {{ in_array($controllerName, $CashierSectionArray) ? 'active' : '' }}" href="#sidebarCashierMenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCashirMenu">
                    <i class="ri-currency-line"></i> <span>Cashier</span>
                </a>
                <div class="collapse menu-dropdown {{ in_array($controllerName,$CashierSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="sidebarCashierMenu">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="#cachier_cash_registers" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="cachier_cash_registers">Cash Register</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName, $CashierSectionCashRegisteSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="cachier_cash_registers">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('cashier.cash_registers.index') }}" class="nav-link menu-link {{ request()->routeIs('cashier.cash_registers.index') ? 'active' : '' }}">Cash Register</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </li>
            @endcan
            @else
            @can('cashier-cashier-cashier-access')
            <li class="nav-item">
                <a class="nav-link menu-link {{ in_array($controllerName, $CashierSectionArray) ? 'active' : '' }}" href="#sidebarCashierMenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCashirMenu">
                    <i class="ri-currency-line"></i> <span>Cashier</span>
                </a>
                <div class="collapse menu-dropdown {{ in_array($controllerName,$CashierSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="sidebarCashierMenu">
                    <ul class="nav nav-sm flex-column">
                        @can('cashier-micro_loan-micro_loan-access')
                        <li class="nav-item">
                            <a href="#groupLoanProduct" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="groupLoanProduct">Micro
                                Loan</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName,$CashierSectionMicroSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="groupLoanProduct">
                                <ul class="nav nav-sm flex-column">
                                    {{-- @canany(['cashier-micro_loan-membership_fee-module','cashier-micro_loan-membership_fee-view'])
                                                    <li class="nav-item">
                                                        <a href="{{ route('customer.membership.index') }}" class="nav-link menu-link {{ request()->routeIs('customer.membership.index') ? 'active' : '' }}">Membership
                                    Fee</a>
                        </li>
                        @endcanany --}}
                        @canany(['cashier-micro_loan-facility_charges-module','cashier-micro_loan-facility_charges-view'])
                        <li class="nav-item">
                            <a href="{{ route('group_loan.group_loan_charges.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.group_loan_charges.index') ? 'active' : '' }}">Facility
                                Charges</a>
                        </li>
                        @endcanany
                        @canany(['cashier-micro_loan-facility_charges-module','cashier-micro_loan-facility_charges-view'])
                        <li class="nav-item">
                            <a href="{{ route('group_loan.group_loan_charges_receipts') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.group_loan_charges_receipts') ? 'active' : '' }}">Facility
                                Charges Receipts</a>
                        </li>
                        @endcanany
                        @canany(['cashier-micro_loan-re_payment-module','cashier-micro_loan-re_payment-view'])
                        <li class="nav-item">
                            <a href="{{ route('group_loan.re_payment.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.re_payment.index') ? 'active' : '' }}">@lang('translation.re_payment')</a>
                        </li>
                        @endcanany
                        @canany(['cashier-micro_loan-re_payment-module','cashier-micro_loan-re_payment-view'])
                        <li class="nav-item">
                            <a href="{{ route('group_loan.bulk_index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.bulk_index') ? 'active' : '' }}">Bulk
                                Payments</a>
                        </li>
                        @endcanany

                        @canany(['cashier-micro_loan-collection_data-view'])
                        <li class="nav-item">
                            <a href="{{ route('group_loan.collection_data_sheet.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.collection_data_sheet.index') ? 'active' : '' }}">Sync
                                Collection Data</a>
                        </li>
                        @endcanany
                        @canany(['cashier-micro_loan-payment_cancel-module','cashier-micro_loan-payment_cancel-view'])
                        <li class="nav-item">
                            <a href="{{ route('group_loan.loan_payment_cancel.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.loan_payment_cancel.index') ? 'active' : '' }}">Payment
                                Cancel</a>
                        </li>
                        @endcanany
                        @canany(['cashier-micro_loan-default_write_off-module','cashier-micro_loan-default_write_off-view'])
                        <li class="nav-item">
                            <a href="{{ route('group_loan.default_write_off.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.default_write_off.index') ? 'active' : '' }}">Default
                                Write Off</a>
                        </li>
                        @endcanany
                        @canany(['cashier-micro_loan-credit_debit_note-module','cashier-micro_loan-credit_debit_note-view'])
                        <li class="nav-item">
                            <a href="{{ route('group_loan.credit_debit_note.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.credit_debit_note.index') ? 'active' : '' }}">Credit/Debit
                                Note</a>
                        </li>
                        @endcanany
                        @canany(['cashier-micro_loan-facility_charges_cancel-module','cashier-micro_loan-facility_charges_cancel-view'])
                        <li class="nav-item">
                            <a href="{{ route('group_loan.facility_charges_cancel.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.facility_charges_cancel.index') ? 'active' : '' }}">Charges
                                Cancel</a>
                        </li>
                        @endcanany

                         @canany(['cashier-micro_loan-compulsory_saving_refunds-view'])
                         <li class="nav-item"><a href="{{ route('group_loan.facility_refund_transactions') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.facility_refund_transactions') ? 'active' : '' }}">compulsory Saving Refund</a>
                        </li>
                        @endcanany
                        @canany(['cashier-micro_loan-saving_deposit-view'])
                        {{-- <li class="nav-item">
                            <a href="{{ route('group_loan.saving_account.saving_deposit.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.saving_account.saving_deposit.index') ? 'active' : '' }}">Saving Deposit</a>
                        </li> --}}
                        @endcanany
                        @canany(['cashier-micro_loan-saving_withdrawal-view'])
                        {{-- <li class="nav-item">
                            <a href="{{ route('group_loan.saving_withdrawal') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.saving_withdrawal') ? 'active' : '' }}">Saving Withdrawal</a>
                        </li> --}}
                        @endcanany
                        @canany(['cashier-micro_loan-compulsory_saving_recovery-view'])
                        {{-- <li class="nav-item">

                            <a href="{{ route('group_loan.saving_account.saving_recovery.index') }}" class="nav-link menu-link {{ request()->routeIs('group_loan.saving_account.saving_recovery.index') ? 'active' : '' }}">Saving Recovery</a>
                        </li> --}}
                        @endcanany
                        </ul>
                    </div>
                    </li>
                    @endcan
                    </ul>
                    <ul class="nav nav-sm flex-column">
                        @can('business_loan-cashier-business_loan-access')
                        <li class="nav-item">
                            <a href="#businessLoanCashier" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="businessLoanCashier">Business
                                Loan</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName,$CashierSectionBusinessSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="businessLoanCashier">
                                <ul class="nav nav-sm flex-column">
                                    @can('business_loan-cashier-facility_charges-view')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_facility_charges.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_facility_charges.index') ? 'active' : '' }}">Facility
                                            Charges</a>
                                    </li>
                                    @endcan
                                    @can('business_loan-cashier-re_payment-view')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_re_payment.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_re_payment.index') ? 'active' : '' }}">Re-Payment</a>
                                    </li>
                                    @endcan
                                    @can('business_loan-cashier-collection_data-view')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_collection_data_sheet.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_collection_data_sheet.index') ? 'active' : '' }}">Sync
                                            Collection Data</a>
                                    </li>
                                    @endcan

                                    @can('business_loan-cashier-default_wirte_off-view')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_default_wirte_off.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_default_wirte_off.index') ? 'active' : '' }}">Default
                                            Write Off</a>
                                    </li>
                                    @endcan
                                    @can('business_loan-cashier-payment_cancel-create')
                                    <li class="nav-item">
                                        <a href="{{ route('business_loan.bl_payment_cancel.index') }}" class="nav-link menu-link {{ request()->routeIs('business_loan.bl_payment_cancel.index') ? 'active' : '' }}">Payment
                                            Cancel</a>
                                    </li>
                                    @endcan
                                    @canany(['business_loan-cashier-facility_charges_cancel-create'])
                                    <li class="nav-item">
                                        <a href="{{ route('bl.bl_facility_charges_cancel.index') }}" class="nav-link menu-link {{ request()->routeIs('bl.bl_facility_charges_cancel.index') ? 'active' : '' }}">Charges
                                            Cancel</a>
                                    </li>
                                    @endcanany
                                </ul>
                            </div>
                        </li>
                        @endcan
                    </ul>
                    <ul class="nav nav-sm flex-column">
                            @can('leasing-cashier-leasing-access')
                            <li class="nav-item">
                                <a href="#leasingCashier" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="leasingCashier">Leasing</a>
                                <div class="collapse menu-dropdown {{ in_array($controllerName,$CashierSectionLeasingSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="leasingCashier">
                                    <ul class="nav nav-sm flex-column">
                                        @can('leasing-cashier-facility_charges-view')
                                        <li class="nav-item">
                                            <a href="{{ route('leasing.leasing_facility_charges.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_facility_charges.index') ? 'active' : '' }}">Facility
                                                Charges</a>
                                        </li>
                                        @endcan
                                        @can('leasing-cashier-facility_charges-view')
                                        <li class="nav-item">
                                            <a href="{{ route('leasing.leasing-payments.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing-payments.index') ? 'active' : '' }}">Re-Payment</a>
                                        </li>
                                        @endcan
                                        @canany(['leasing-cashier-payment_cancel-module','leasing-cashier-payment_cancel-view'])
                                        <li class="nav-item">
                                            <a href="{{ route('leasing.leasing_loan_payment_cancel.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_loan_payment_cancel.index') ? 'active' : '' }}">Payment
                                                Cancel</a>
                                        </li>
                                        @endcanany
                                        @can('leasing-cashier-default_wirte_off-view')
                                        <li class="nav-item">
                                            <a href="{{ route('leasing.leasing_default_write_off.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_default_write_off.index') ? 'active' : '' }}">Default
                                                Write Off</a>
                                        </li>
                                        @endcan
                                        @canany(['leasing-cashier-credit_debit_note-module','leasing-cashier-credit_debit_note-view'])
                                        <li class="nav-item">
                                            <a href="{{ route('leasing.leasing_credit_debit_note.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_credit_debit_note.index') ? 'active' : '' }}">Credit/Debit
                                                Note</a>
                                        </li>
                                        @endcanany
                                        @canany(['leasing-cashier-leasing_facility_charges_cancel-module','leasing-cashier-leasing_facility_charges_cancel-view'])
                                        <li class="nav-item">
                                            <a href="{{ route('leasing.leasing_facility_charges_cancel.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_facility_charges_cancel.index') ? 'active' : '' }}">Charges
                                                Cancel</a>
                                        </li>
                                        @endcanany
                                        @canany(['leasing-cashier-insurance_premium-module','leasing-cashier-insurance_premium-view'])
                                        <li class="nav-item">
                                            <a href="{{ route('leasing.insurance_premium.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.insurance_premium.index') ? 'active' : '' }}">Insurance Premium</a>
                                        </li>
                                        @endcanany
                                    </ul>
                                </div>
                            </li>
                            @endcan
                        </ul>
                        <ul class="nav nav-sm flex-column">
                        @can('pawning-cashier-pawning-access')
                        <li class="nav-item">
                            <a href="#pawningCashier" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="pawningCashier">Pawning</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName, $CashierSectionPawningSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="pawningCashier">
                                <ul class="nav nav-sm flex-column">
                                    @can('leasing-cashier-facility_charges-view')
                                    <li class="nav-item">
                                        <a href="{{ route('pawning.loan_payment.index') }}" class="nav-link menu-link {{ request()->routeIs('pawning.loan_payment.index') ? 'active' : '' }}">Payment</a>
                                    </li>
                                    @endcan
                                    @can('leasing-cashier-facility_charges-view')
                                    <li class="nav-item">
                                        <a href="{{ route('pawning.loan_part_payment.index') }}" class="nav-link menu-link {{ request()->routeIs('pawning.loan_part_payment.index') ? 'active' : '' }}">Renewal</a>
                                    </li>
                                    @endcan
                                    @can('leasing-cashier-facility_charges-view')
                                    <li class="nav-item">
                                        <a href="{{ route('pawning.pawning_payment_discount.index') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_payment_discount.index') ? 'active' : '' }}">Payment wave off</a>
                                    </li>
                                    @endcan
                                    @can('leasing-cashier-facility_charges-view')
                                    <li class="nav-item">
                                        <a href="{{ route('pawning.pawning_payment_cancel.index') }}" class="nav-link menu-link {{ request()->routeIs('pawning.pawning_payment_cancel.index') ? 'active' : '' }}">Payment Cancel</a>
                                    </li>
                                    @endcan
                                </ul>
                            </div>
                        </li>
                        @endcan
                    </ul>
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="#cachier_cash_registers" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="cachier_cash_registers">Cash Register</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName, $CashierSectionCashRegisteSectionArray) ? 'mega-dropdown-menu show' : '' }}" id="cachier_cash_registers">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('cashier.cash_registers.index') }}" class="nav-link menu-link {{ request()->routeIs('cashier.cash_registers.index') ? 'active' : '' }}">Cash
                                            Register</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="#cachier_cash_delimination" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="cachier_cash_delimination">Delimitations</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName, $CashierSectionDeliminationArray) ? 'mega-dropdown-menu show' : '' }}" id="cachier_cash_delimination">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ route('cashier.cashier_delimitations.index') }}" class="nav-link menu-link {{ request()->routeIs('cashier.cashier_delimitations.index') ? 'active' : '' }}">Delimitation</a>
                                    </li>
                                </ul>
                            </div>

                        </li>
                    </ul>
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="#cachier_bank" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="cachier_bank">Cash & Cheques Bank</a>
                            <div class="collapse menu-dropdown {{ in_array($controllerName, $CashierSectionBankArray) ? 'mega-dropdown-menu show' : '' }}" id="cachier_bank">
                                <ul class="nav nav-sm flex-column">
                                    @can('admin-cashier-cash_in_bank-module')
                                    <li class="nav-item">
                                        <a href="{{ route('cashier.cash_in_bank.index') }}" class="nav-link menu-link {{ request()->routeIs('cashier.cash_in_bank.index') ? 'active' : '' }}">Cash
                                            Bank</a>
                                    </li>
                                    @endcan
                                    @can('admin-cashier-cash_in_bank-module')
                                    <li class="nav-item">
                                        <a href="{{ route('cashier.Cheques_bank.index') }}" class="nav-link menu-link {{ request()->routeIs('cashier.Cheques_bank.index') ? 'active' : '' }}">Cheques
                                            Bank</a>
                                    </li>
                                    @endcan

                                </ul>
                            </div>
                        </li>
                    </ul>
    </div>
    </li>
    @endcan
    @endif
    @endif
    {{-- End of new Cashier Menu--}}
    </ul>
</div>
</div>

<div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay">
</div>
</div>

</div>
