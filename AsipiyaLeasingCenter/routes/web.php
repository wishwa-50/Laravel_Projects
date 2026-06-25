<?php

use App\Http\Controllers\AccountCenterAutoLoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPaymentsController;
use App\Http\Controllers\FinanceLeaseExtendsUniversalController;
use App\Http\Controllers\LiveLankaPayController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\LoanDisbursementController;
use App\Http\Controllers\BusinessCategoryController;
use App\Http\Controllers\CenterController;
use App\Http\Controllers\PendingLoanController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\SavingAccountController;
use App\Http\Controllers\SlAdminDivisionController;
use App\Http\Controllers\CustomerLeadController;
use App\Http\Controllers\CustomerLoanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AppSettingsController;
use App\Http\Controllers\FieldStructureController;
use App\Http\Controllers\FieldStructureHistoryController;
use App\Http\Controllers\FieldOpsDashboardController;
use App\Http\Controllers\NICController;
use App\Http\Controllers\OnlineLeadController;
use App\Http\Controllers\UniversalApprovalController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\MainReportController;
use App\Http\Controllers\LoanCommentController;
use App\Http\Controllers\LoanOtherChargeController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuppliersController;
use App\Http\Controllers\ValuationCompanyController;
use App\Http\Controllers\InsuranceCompanyController;
use App\Http\Controllers\VehicleYardsController;
use App\Http\Controllers\SeizerController;
use App\Http\Controllers\AuctionCompanyController;
use App\Http\Controllers\IntroducersController;
use App\Http\Controllers\FinanceLeaseController;



Route::get('/auto-login', [AccountCenterAutoLoginController::class, 'autoLogin'])->name('auto-login');

// API for branch hierarchy dropdown
Route::get('/api/branch-hierarchy/{branchId}', '\App\Http\Controllers\CenterController@getBranchHierarchy');

Route::get('/login', function () {
    return redirect('https://accountcenter.asipiya.com/');
})->name('login');

Route::get('/logout', [AccountCenterAutoLoginController::class, 'logout'])->name('user.logout');


Route::middleware(['auth.central'])->group(function () {
    Route::post('/update-branch', [AppSettingsController::class, 'updateBranch'])->name('update.branch');
    Route::post('/auth/refresh-token', [AccountCenterAutoLoginController::class, 'refreshAccessToken'])->name('auth.refresh-token');

    // Field Structure History
    Route::get('/field-structure/history', [FieldStructureHistoryController::class, 'index'])->name('field-structure.history');
    Route::get('/field-structure/history/{id}', [FieldStructureHistoryController::class, 'show'])->name('field-structure.history.show');

    Route::get('/', [DashboardController::class, 'index'])->name('home');

    Route::group(
        ['prefix' => 'settings'],
        function () {
            Route::get('/', [SettingsController::class, 'index'])->name('settings.index');
        }
    );

    Route::group(
        ['prefix' => 'report'],
        function () {
            Route::resource('activity-logs', \App\Http\Controllers\ActivityLogController::class)->only(['index', 'show']);

            //📝📝📝📝📝📝 Reports 📝📝📝📝📝📝
            Route::resource('/portfolio_performance', MainReportController::class)->names('portfolio_performance');
            Route::get('/disbursement-analysis-report', [MainReportController::class, 'report_disbursement'])->name('loan.report');
            Route::get('/repayment-analysis-report', [MainReportController::class, 'report_repayment'])->name('loan.report');
            Route::get('/field-unit-risk-and-performance', [MainReportController::class, 'report_field_unit_risk_and_performance'])->name('loan.report');
        }
    );

    // Product Controller Routes
    Route::get('/product', [ProductController::class, 'create'])->name('product.create');
    Route::get('/viewproduct', [ProductController::class, 'index'])->name('product.index');
    Route::post('/product', [ProductController::class, 'store'])->name('product.store');
    Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::get('/product/delete/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
    Route::get('/product/get-details/{id}', [ProductController::class, 'getProductDetails'])->name('product.getDetails');
    Route::post('/product/status-update', [ProductController::class, 'updateStatus'])->name('product.status_update');
    Route::get('/loancategory/{id}', [ProductController::class, 'edit'])->name('loancategory.edit');


    // Customer Controller Routes
    Route::controller(CustomerController::class)->group(
        function () {
            Route::post('/customers/preview-number', 'previewCustomerNumber')->name('customers.preview_number');
            Route::get('/customers/get-route-count', 'getRouteCount')->name('customers.get-route-count');
            Route::get('/customers/form-data', 'getFormData')->name('customers.form-data');
            Route::post('/save-bank-details', 'saveBank')->name('customers.saveBank');
            Route::post('/save-bank-details-single', 'saveBankSingle')->name('customers.saveBankSingle');
            Route::post('/customers/bank/remove/{id}', 'remove_bank')->name('customers.remove_bank');
            Route::get('/customers/delete/{id}', 'deletecus')->name('customers.deletecus');
            // Route::get('/customers/bank/{id}', 'load_bank')->name('load_bank'); // Replaced by LoanDisbursementController@loadCustomerBanks
            Route::get('/customers/get-document-types', 'getDocumentTypes')->name('customers.get-document-types');
            Route::get('/customers/search', 'search')->name('customers.search');
            Route::post('/customers/assign-to-group', 'assignToGroup')->name('customers.assign-to-group');
            Route::post('/customers/change-status', 'changeStatus')->name('customers.change_status');
            Route::post('/save-files-customer', 'saveFiles')->name('customers.saveFiles');
            Route::get('/customers/export', 'export')->name('customers.export');
            Route::get('/get-customer-data-by-customer-id/{id}', 'getCustomerData')->name('customers.get_data');
            Route::get('/load_customers_by_route/{id}', 'loadCustomersByRoute')->name('customers.load_by_route');
            Route::post('/customers/{customer}/update-location', 'updateLocation')->name('customers.update_location');
            Route::get('/customers/get-routes-by-branch', 'getRoutesByBranch')->name('customers.get_routes_by_branch');
        }
    );

    Route::get('/load_customer/{type}/{id}', [CustomerController::class, 'load_customer'])->name('customers.load_customer_by_type');

    Route::get('/showblacklistcustomers', '\App\Http\Controllers\CustomerController@blacklist')->name('customers.blacklist');
    Route::get('/blacklist-management', [CustomerController::class, 'blacklistManagement'])->name('customers.blacklist_management');
    Route::get('/get-customer-loans/{id}', [CustomerController::class, 'getCustomerLoans'])->name('customers.get_loans');

    Route::resource('customers', CustomerController::class);

    // NIC Decoding Route
    Route::get('/decode-nic', [NICController::class, 'decode'])->name('nic.decode');

    //Saving Account Cotrollers
    Route::prefix('saving-accounts')->group(
        function () {
            Route::get('/', [SavingAccountController::class, 'index'])->name('saving_accounts.index');

            // AJAX
            Route::get('/ajax/list', [SavingAccountController::class, 'ajaxList'])->name('saving_accounts.ajax.list');
            Route::get('/ajax/logs/{account}', [SavingAccountController::class, 'ajaxLogs'])->name('saving_accounts.ajax.logs');

            // ✅ customer search MUST be GET (Select2 uses GET)
            Route::get('/ajax/customer-search', [SavingAccountController::class, 'CustomerSearch'])
                ->name('saving_accounts.customer_search');

            // Actions
            Route::post('/store', [SavingAccountController::class, 'store'])->name('saving_accounts.store');
            Route::post('/transact', [SavingAccountController::class, 'transact'])->name('saving_accounts.transact');
        }
    );

    //customer loans
    Route::get('customer-loans/preview-number', [CustomerLoanController::class, 'previewLoanNumber'])->name('customer-loans.preview-number');
    Route::get('customer-loans/search-customers', [CustomerLoanController::class, 'searchCustomers'])->name('customer-loans.search-customers');
    Route::post('customer-loans/calculate-summary', [CustomerLoanController::class, 'calculateLoanSummary'])->name('customer-loans.calculate-summary');
    Route::post('customer-loans/generate-schedule', [CustomerLoanController::class, 'generateSchedule'])->name('customer-loans.generate-schedule');
    Route::get('customer-loans/pending', [CustomerLoanController::class, 'pending'])->name('customer-loans.pending');
    Route::resource('customer-loans', CustomerLoanController::class);

    //FieldStructure
    Route::controller(FieldStructureController::class)->group(
        function () {
            Route::get('/field-structure/get-officers/{branchId}', 'getBranchCreditOfficers')->name('field-structure.get-officers');
            Route::post('/field-structure/update-officer', 'updateRouteOfficer')->name('field-structure.update-officer');
            Route::post('/field-structure/remove-officer', 'removeRouteOfficer')->name('field-structure.remove-officer');
            Route::post('/field-structure/update-center-officer', 'updateCenterOfficer')->name('field-structure.update-center-officer');
            Route::post('/field-structure/remove-center-officer', 'removeCenterOfficer')->name('field-structure.remove-center-officer');

            // Yajra DataTables Routes
            Route::get('/field-structure/routes-data', 'getRoutesDataTable')->name('field-structure.routes-data');
            Route::get('/field-structure/centers-data', 'getCentersDataTable')->name('field-structure.centers-data');
            Route::get('/field-structure/groups-data', 'getGroupsDataTable')->name('field-structure.groups-data');
            Route::get('/field-structure/members-data', 'getMembersDataTable')->name('field-structure.members-data');
            Route::get('/field-structure/logs', 'getActivityLogs')->name('field-structure.logs');

            Route::resource('field-structure', FieldStructureController::class);
        }
    );

    // FieldOps Admin Dashboard
    Route::get('/field-ops-admin', [FieldOpsDashboardController::class, 'index'])->name('field-ops-admin.index');
    Route::get('/field-ops-admin/cascade', [FieldOpsDashboardController::class, 'getCascadeOptions'])->name('field-ops-admin.cascade');
    Route::get('/field-ops-admin/card-data', [FieldOpsDashboardController::class, 'getCardData'])->name('field-ops-admin.card-data');
    Route::get('/field-ops-admin/routes-table', [FieldOpsDashboardController::class, 'getRoutesDataTable'])->name('field-ops-admin.routes-table');
    Route::get('/field-ops-admin/centers-table', [FieldOpsDashboardController::class, 'getCentersDataTable'])->name('field-ops-admin.centers-table');
    Route::get('/field-ops-admin/groups-table', [FieldOpsDashboardController::class, 'getGroupsDataTable'])->name('field-ops-admin.groups-table');
    Route::get('/field-ops-admin/members-table', [FieldOpsDashboardController::class, 'getMembersDataTable'])->name('field-ops-admin.members-table');
    Route::post('/field-ops-admin/update-schedule', [FieldOpsDashboardController::class, 'updateSchedule'])->name('field-ops-admin.update-schedule');
    Route::post('/field-ops-admin/update-coordinates', [FieldOpsDashboardController::class, 'updateCoordinates'])->name('field-ops-admin.update-coordinates');
    Route::get('/field-ops-admin/schedules-table', [FieldOpsDashboardController::class, 'getSchedulesDataTable'])->name('field-ops-admin.schedules-table');
    Route::get('/field-ops-admin/all-schedules', [FieldOpsDashboardController::class, 'allSchedules'])->name('field-ops-admin.all-schedules');

    //Route
    Route::controller(RouteController::class)->group(
        function () {
            Route::get('/field-structure/route-details/{id}', 'getRouteDetails')->name('field-structure.get-details');
            Route::get('/viewroutes', 'index')->name('routes.index');
            Route::post('/route/update', 'update')->name('route.update');
            Route::get('/route/delete/{id}', 'destroy')->name('route.delete');
            Route::post('/route/store', 'store')->name('route.store');
        }
    );

    //center
    Route::controller(CenterController::class)->group(
        function () {
            Route::get('/center', 'show')->name('center.show');
            Route::post('/center', 'store')->name('center.store');
            Route::post('/center/update', 'update')->name('center.update');
        }
    );

    //Group
    Route::controller(GroupController::class)->group(
        function () {
            Route::get('/customergroupassign', 'assign_group')->name('customergroupassign');
            Route::post('/group/store', 'store')->name('customergroup.store');
            Route::post('/group/update', 'update')->name('group.update');
            Route::get('/load_group/{id}', 'load_group_details')->name('load_group_details');
            Route::get('/load_group_members/{id}', 'show')->name('load_group_members');
            Route::post('/group/remove-member', 'removeMember')->name('group.remove-member');
        }
    );

    // Universal Approval Routes
    Route::group(
        ['prefix' => 'universal-approvals'],
        function () {
            Route::get('pending', [UniversalApprovalController::class, 'pending'])->name('universal-approval.pending');
            Route::get('show/{id}', [UniversalApprovalController::class, 'show'])->name('universal-approval.show');
            Route::get('history', [UniversalApprovalController::class, 'history'])->name('universal-approval.history');
            Route::post('action', [UniversalApprovalController::class, 'action'])->name('universal-approval.action');
        }
    );

    //Customer Payments 
    Route::get('customer-payments/data', [\App\Http\Controllers\CustomerPaymentsController::class, 'getData'])->name('customer-payments.data');
    Route::resource('customer-payments', \App\Http\Controllers\CustomerPaymentsController::class);

    Route::get('/customer-payments/accounts/cash-bank', [\App\Http\Controllers\CustomerPaymentsController::class, 'cashAndBankAccounts'])
        ->name('customer-payments.cash-bank-accounts');

    Route::get('/viewpayment', [\App\Http\Controllers\CustomerPaymentsController::class, 'historyIndex'])
        ->name('customer-payments.history');

    Route::get('/customer-payments/history/data', [\App\Http\Controllers\CustomerPaymentsController::class, 'historyData'])->name('customer-payments.history.data');
    Route::get('/customer-payments/print/{id}', [\App\Http\Controllers\CustomerPaymentsController::class, 'historyPrint'])
        ->name('customer-payments.print');

    Route::post('/customer-payments/undo/{id}', [\App\Http\Controllers\CustomerPaymentsController::class, 'undoPayment'])
        ->name('customer-payments.undo');

    // App Settings
    Route::group(
        ['middleware' => ['privilege:SETTINGS']],
        function () {
            Route::get('/app-settings', [AppSettingsController::class, 'index'])->name('app-settings.index');
            Route::post('/app-settings/general', [AppSettingsController::class, 'updateGeneral'])->name('app-settings.general');
            Route::post('/app-settings/restrictions', [AppSettingsController::class, 'updateRestrictions'])->name('app-settings.restrictions');
            Route::post('/app-settings/number-formats', [AppSettingsController::class, 'updateNumberFormates'])->name('app-settings.number-formats');
            Route::get('/app-settings/history-data', [AppSettingsController::class, 'getHistoryDataTable'])->name('app-settings.history-data');
        }
    );

    //Online Lead Controllers
    Route::get('/leads/routes/{id}/officers', [OnlineLeadController::class, 'getRecoveryOfficersByRoute'])->name('leads.getRouteOfficers');
    Route::get('/leads/global-map', [CustomerLeadController::class, 'globalMap'])->name('leads.globalMap');

    Route::get(
        '/leads/{lead}/map',
        function (\App\Models\CustomerLead $lead) {
            return view('pages.leads.map', compact('lead'));
        }
    )->name('leads.map');

    Route::get('/leads/verify', [CustomerLeadController::class, 'verifyActionPage'])->name('leads.verifyAction');
    Route::get('/leads/verify-data', [CustomerLeadController::class, 'verifyData'])->name('leads.verifyData');
    Route::get('/leads/verified-list', [CustomerLeadController::class, 'verifiedListPage'])->name('leads.verifiedList');
    Route::get('/leads/data', [CustomerLeadController::class, 'verifiedData'])->name('leads.verifiedData');
    Route::get('/api/leads/{lead}/details', [CustomerLeadController::class, 'getLeadDetails'])->name('leads.details');
    Route::post('/leads/{lead}/mark-visited', [CustomerLeadController::class, 'markAsVisited'])->name('leads.markVisited');
    Route::get('/leads/agreement-data', [CustomerLeadController::class, 'agreementData'])->name('leads.agreementData');
    Route::post('/leads/agreement-images/upload', [CustomerLeadController::class, 'uploadAgreementImages'])->name('leads.agreementImages.upload');
    Route::get('/online-leads/create', [OnlineLeadController::class, 'create'])->name('online-leads.create');
    Route::post('/online-leads/store', [OnlineLeadController::class, 'store'])->name('online-leads.store');

    //loan
    Route::get('/loan', [CustomerLoanController::class, 'index'])->name('loan.index');
    Route::get('/active-loans', [CustomerLoanController::class, 'activeLoansIndex'])->name('loan.active-loans');
    Route::get('/loan/{id}/view-full-details', [CustomerLoanController::class, 'viewLoanFullDetails'])->name('loan.view_full_details');
    Route::get('/loan/{id}/view-loan-np', [CustomerLoanController::class, 'loanViewNp'])->name('loan.old_view_np');

    Route::resource('customer-loans', CustomerLoanController::class);

    // Loan Comments
    Route::post('/loan-comments', [LoanCommentController::class, 'store'])->name('loan-comments.store');
    Route::get('/loan-comments/{loanId}', [LoanCommentController::class, 'getComments'])->name('loan-comments.index');

    // Loan Charges
    Route::post('/loan-charges', [LoanOtherChargeController::class, 'store'])->name('loan-charges.store');

    // Holiday & Due Skip Management
    Route::get('/holiday-skip', [\App\Http\Controllers\HolidaySkipController::class, 'index'])->name('holiday-skip.index');
    Route::post('/holiday-skip/global', [\App\Http\Controllers\HolidaySkipController::class, 'storeGlobalHoliday'])->name('holiday-skip.store-global');
    Route::delete('/holiday-skip/global/{id}', [\App\Http\Controllers\HolidaySkipController::class, 'deleteGlobalHoliday'])->name('holiday-skip.delete-global');
    Route::post('/holiday-skip/targeted', [\App\Http\Controllers\HolidaySkipController::class, 'storeTargetedSkip'])->name('holiday-skip.store-targeted');
    Route::get('/holiday-skip/global/data', [\App\Http\Controllers\HolidaySkipController::class, 'getGlobalHolidaysData'])->name('holiday-skip.global-data');
    Route::get('/holiday-skip/custom-dates/data', [\App\Http\Controllers\HolidaySkipController::class, 'getCustomDatesData'])->name('holiday-skip.custom-dates-data');
    Route::delete('/holiday-skip/custom-dates/delete/{id}', [\App\Http\Controllers\HolidaySkipController::class, 'deleteCustomDate'])->name('holiday-skip.delete-custom-date');
    Route::get('/holiday-skip/data', [\App\Http\Controllers\HolidaySkipController::class, 'getData'])->name('holiday-skip.data');
    Route::get('/holiday-skip/targets', [\App\Http\Controllers\HolidaySkipController::class, 'getTargetOptions'])->name('holiday-skip.targets');
    Route::get('/holiday-skip/status', [\App\Http\Controllers\HolidaySkipController::class, 'getStatusData'])->name('holiday-skip.status');
    Route::get('/holiday-skip/report/{id}', [\App\Http\Controllers\HolidaySkipController::class, 'getSkipReport'])->name('holiday-skip.report');


    // Agreement Image Upload
    Route::post('/leads/agreement-images/upload', [CustomerLeadController::class, 'uploadAgreementImages'])->name('leads.agreementImages.upload');
    Route::get('/leads/agreement-sign', [CustomerLeadController::class, 'agreement_index'])->name('leads.agreement');

    // Verified Lead History Actions
    Route::get('/leads/verified-data', [CustomerLeadController::class, 'verifiedData'])->name('leads.verifiedData');
    Route::get('/leads/verified-details-modal/{id}', [CustomerLeadController::class, 'getVerifiedLeadDetailsModal'])->name('leads.getVerifiedLeadDetailsModal');
    Route::get('/leads/verified-details/{id}', [CustomerLeadController::class, 'showVerifiedDetails'])->name('leads.showVerifiedDetails');
    Route::post('/leads/{id}/reject', [CustomerLeadController::class, 'reject'])->name('leads.reject');

    // Lead Activity Logs
    Route::get('/leads/activity-logs', [CustomerLeadController::class, 'activityLogs'])->name('leads.activityLogs');
    Route::get('/leads/activity-logs/data', [CustomerLeadController::class, 'activityLogsData'])->name('leads.activityLogsData');
    Route::get('/leads/activity-logs/{id}/details', [CustomerLeadController::class, 'getActivityDetails'])->name('leads.activityDetails');


    //Loan Disbursement
    Route::get('/loan-disbursement', [LoanDisbursementController::class, 'index'])->name('loan-disbursement.index');
    Route::get('/loan-disbursement/data', [LoanDisbursementController::class, 'getData'])->name('loan-disbursement.data');
    Route::get('/loan-disbursement/{id}', [LoanDisbursementController::class, 'show'])->name('loan-disbursement.show');
    Route::post('/loan-disbursement/disburse/{id}', [LoanDisbursementController::class, 'disburse'])->name('loan-disbursement.disburse');
    Route::post('/loan-disbursement/change-payment/{id}', [LoanDisbursementController::class, 'changePaymentType'])->name('loan-disbursement.change_payment');
    Route::post('/loan-disbursement/delete/{id}', [LoanDisbursementController::class, 'deleteLoan'])->name('loan-disbursement.delete');
    Route::get('/customers/bank/{id}', [LoanDisbursementController::class, 'loadCustomerBanks'])->name('load_bank');


    Route::get('/loan-report', [PendingLoanController::class, 'report_disbursement'])->name('loan.report');
    Route::post('/loan-report/data', [PendingLoanController::class, 'get_report_disbursement'])->name('loan.report.data');
    Route::get('/loan-report/filters', [PendingLoanController::class, 'getFilters_disbursement'])->name('loan.report.filters');

    // Business Categories
    Route::resource('business-categories', BusinessCategoryController::class);


    //Live Lanka Controllers
    Route::get('/lk-live/banks', [LiveLankaPayController::class, 'banks']);
    Route::get('/lk-live/banks/{bankCode}/branches', [LiveLankaPayController::class, 'branches']);
    Route::get('/lk-live/health', [LiveLankaPayController::class, 'health']); // optional

    Route::get('/get-loan-ids', [LiveLankaPayController::class, 'getLoanIds']);
    Route::get('/process-loan/{loanId}', [LiveLankaPayController::class, 'processLoan']);


    Route::get('/sl-locations/provinces', [SlAdminDivisionController::class, 'provinces']);
    Route::get('/sl-locations/cities', [SlAdminDivisionController::class, 'cities']);

    // Lead approval – list + data source + approve action
    Route::get('/leads/approvals', [CustomerLeadController::class, 'approvalIndex'])
        ->name('leads.approvals');

    Route::get('/leads/approvals/data', [CustomerLeadController::class, 'approvalData'])
        ->name('leads.approvals.data');

    Route::get('/leads/{lead}/data', [CustomerLeadController::class, 'getLeadData'])->name('leads.data'); // For Edit Page AJAX

    Route::post('/leads/{lead}/approve', [CustomerLeadController::class, 'approve'])
        ->name('leads.approve');

    Route::resource('leads', CustomerLeadController::class)->names('leads');
    // =========================
    // BULK REPAYMENT (NEW PREFIX)
    // =========================
    Route::prefix('customer-bulk-payments')->group(
        function () {

            Route::get('/', [CustomerPaymentsController::class, 'bulkIndex'])
                ->name('customer-bulk-payments.index');

            Route::get('/data', [CustomerPaymentsController::class, 'bulkData'])
                ->name('customer-bulk-payments.data');

            Route::post('/store', [CustomerPaymentsController::class, 'bulkStore'])
                ->name('customer-bulk-payments.store');
        }
    );

    // =========================
    // NORMAL CUSTOMER PAYMENTS
    // =========================
    Route::resource('customer-payments', CustomerPaymentsController::class);

    Route::get('customer-drafts/by-nic/{nic}', [\App\Http\Controllers\CustomerDraftController::class, 'getDraftByNic'])->name('customer-drafts.by-nic');
    Route::resource('customer-drafts', \App\Http\Controllers\CustomerDraftController::class);

    // =========================
    // SUPPLIERS
    // =========================
    Route::resource('suppliers', SuppliersController::class);
    Route::resource('valuation-companies', ValuationCompanyController::class);
    Route::resource('for-insurance-lease-companies', InsuranceCompanyController::class);
    Route::resource('vehicle-yards', VehicleYardsController::class);
    Route::resource('seizers', SeizerController::class);
    Route::resource('auction-companies', AuctionCompanyController::class);
    Route::resource('introducers', IntroducersController::class);
    // Finance Lease API Routes
    Route::get('finance-leases/drafts', [FinanceLeaseController::class, 'drafts'])->name('finance-leases.drafts');
    Route::get('finance-leases/draft-details/{id}', [FinanceLeaseController::class, 'draftDetails'])->name('finance-leases.draft-details');

    Route::resource('finance-leases', FinanceLeaseController::class);
    Route::resource('leasing-loans', LeasingLoanController::class);
    
    Route::post('/finance-lease/save-customer', [FinanceLeaseController::class, 'saveCustomerData'])->name('finance-lease.save-customer');
    Route::post('/finance-lease/save-guarantor', [FinanceLeaseController::class, 'saveGuarantorData'])->name('finance-lease.save-guarantor');
    Route::post('/finance-lease/save-introducer', [FinanceLeaseController::class, 'saveIntroducerData'])->name('finance-lease.save-introducer');
    Route::post('/finance-lease/save-vehicle', [FinanceLeaseController::class, 'saveVehicleData'])->name('finance-lease.save-vehicle');
    Route::post('/finance-lease/save-insurance', [FinanceLeaseController::class, 'saveInsuranceData'])->name('finance-lease.save-insurance');
    Route::post('/finance-lease/save-product', [FinanceLeaseController::class, 'saveProductData'])->name('finance-lease.save-product');
    Route::get('/finance-lease/calculate-summary', [FinanceLeaseController::class, 'calculateLeasingSummary'])->name('finance-lease.calculate-summary');
    Route::post('/finance-lease/save-pdc', [FinanceLeaseController::class, 'savePdcSecurityData'])->name('finance-lease.save-pdc');
    Route::get('/finance-lease/generate-schedule', [FinanceLeaseController::class, 'generateLeasingSchedule'])->name('finance-lease.generate-schedule');
    Route::post('/finance-lease/save-cheque', [FinanceLeaseController::class, 'saveChequeData'])->name('finance-lease.save-cheque');
    Route::post('/finance-lease/save-crdocs', [FinanceLeaseController::class, 'saveCrDocsData'])->name('finance-lease.save-crdocs');
    Route::post('/finance-lease/save-crdocs', [FinanceLeaseController::class, 'saveCrDocsData'])->name('finance-lease.save-crdocs');
    Route::get('/finance-lease/pending', [FinanceLeaseExtendsUniversalController::class, 'pending'])->name('finance-lease.pending');
    Route::get('/finance-lease/active-loans', [FinanceLeaseController::class, 'activeLoansIndex'])->name('finance-lease.active-loans');
    Route::get('/finance-lease/active-loans-data', [FinanceLeaseController::class, 'activeloanslist'])->name('finance-lease.active-loans-data');
});
