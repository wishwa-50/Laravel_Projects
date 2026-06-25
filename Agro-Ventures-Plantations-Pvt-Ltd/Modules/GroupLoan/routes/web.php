<?php

use Illuminate\Support\Facades\Route;
use Modules\GroupLoan\app\Models\GroupLoanReschedule;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\Admin\app\Http\Controllers\BankAccountController;
use Modules\Customer\app\Http\Controllers\CustomerController;
use Modules\GroupLoan\app\Http\Controllers\DashboardController;
use Modules\GroupLoan\app\Http\Controllers\NPLReportController;
use Modules\GroupLoan\app\Http\Controllers\SavingAccountController;
use Modules\GroupLoan\app\Http\Controllers\SavingProductController;
use Modules\GroupLoan\app\Http\Controllers\FacilityCancelController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanCenterController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanDayEndController;
use Modules\GroupLoan\app\Http\Controllers\CustomerFollwUpsController;
use Modules\GroupLoan\app\Http\Controllers\FacilityApprovalController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanChargesController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanPaymentController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanProductController;
use Modules\Customer\app\Http\Controllers\CustomerMembershipController;
use Modules\GroupLoan\app\Http\Controllers\GroupMappingGroupController;
use Modules\GroupLoan\app\Http\Controllers\InstallmentReportController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanAgreementController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanDataSheetController;
use Modules\Admin\app\Http\Controllers\CompulsorySavingIntrestController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanRescheduleController;
use Modules\GroupLoan\app\Http\Controllers\SettlementAndRebateController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanOtherChargeController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanPaymtCancelController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanSkipDueDateController;
use Modules\GroupLoan\app\Http\Controllers\SavingAccountDepositController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanCenterHasFDOController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanChargesCancelController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanFacilityDetailController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanCreditDebitNoteController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanDefaultWriteOffController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanReminderLettersController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanCreditEvaluationController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanFacilityWriteOffController;
use Modules\GroupLoan\app\Http\Controllers\SavingRecoveryTransactionController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanCustomerFamilyDetailController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanSyncCollectionAppDataController;
use Modules\GroupLoan\app\Http\Controllers\IndividualLoanGuarantorMappingController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanFacilitySingleFacilityActiveController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['middleware' => 'auth'], function () {
    Route::prefix('group_loan')->group(function () {
        Route::get('/facility_details/get_bank_branches/{id}', [GroupLoanFacilityDetailController::class, 'get_bank_branches'])->name('group_loan.get_bank_branches');
        Route::get('facility_details/loan_installment_schedule', [GroupLoanFacilityDetailController::class, 'loan_installment_schedule'])->name('group_loan.loan_installment_schedule');
        Route::resource('ml-dashboard', DashboardController::class)->names('group_loan.group_loan_dashboard');
        Route::post('get-data-dashboard', [DashboardController::class, 'getDataDashboard'])->name('dashboard.get-data-dashboard');
        Route::get('get_bank_accounts_by_banks', [GroupLoanPaymentController::class, 'get_bank_accounts_by_banks'])->name('group_loan.get_bank_accounts_by_banks');
        Route::get('getBankAccountsByBank/{id}', [GroupLoanChargesController::class, 'getBankAccountsByBank'])->name('group_loan.getBankAccountsByBank');

        Route::middleware(['check.day.end'])->group(function () {
            Route::get('/reports/repayment_sheet_report', [NPLReportController::class, 'repaymentSheetReport'])->name('group_loan.repayment_sheet_report');
            Route::get('/reports/future_due_report', [NPLReportController::class, 'future_due_report'])->name('group_loan.future_due_report');
            Route::get('/reports/npl_report', [NPLReportController::class, 'nplReport'])->name('group_loan.npl_report');

            //Individual Loan Guarantor Mapping
            Route::post('individual/get_guarantors_4', [IndividualLoanGuarantorMappingController::class, 'get_guarantors_4'])->name('individual.get_guarantors_4');
            Route::post('individual/get_guarantors_3', [IndividualLoanGuarantorMappingController::class, 'get_guarantors_3'])->name('individual.get_guarantors_3');
            Route::post('individual/get_guarantors_2', [IndividualLoanGuarantorMappingController::class, 'get_guarantors_2'])->name('individual.get_guarantors_2');
            Route::get('individual/get_customer', [IndividualLoanGuarantorMappingController::class, 'get_customer'])->name('individual.get_customer');
            Route::resource('map-individual-loan', IndividualLoanGuarantorMappingController::class)->names('group_loan.individual');

            //Agreement
            Route::resource('agreement-print', GroupLoanAgreementController::class)->names('group_loan.group_loan_agreement');
            Route::get('/agreement/{type}/{id}', [GroupLoanAgreementController::class, 'printLoanAgreement']);

            //Promissory Note Print
            Route::get('promisory-note-print', [GroupLoanAgreementController::class, 'promissory_note'])->name('group_loan.print_promisory_note');
            Route::get('/promissory_note/{type}/{id}', [GroupLoanAgreementController::class, 'printPromissoryNote']);

            //Single Facility Active
            Route::resource('single-facility-active', GroupLoanFacilitySingleFacilityActiveController::class)->names('group_loan.single_facility_active');

            Route::get('get_customers', [GroupLoanCustomerFamilyDetailController::class, 'get_customers'])->name('group_loan.get_customers');

            //Reject Approval
            Route::post('reject-verifications', [FacilityApprovalController::class, 'reject_verification'])->name('group_loan.reject_verifications');
            Route::post('reject-call-center', [FacilityApprovalController::class, 'reject_call_center'])->name('group_loan.reject_call_center');
            Route::post('reject-bm', [FacilityApprovalController::class, 'reject_bm'])->name('group_loan.reject_bm');
            Route::post('reject-pm', [FacilityApprovalController::class, 'reject_pm'])->name('group_loan.reject_pm');
            Route::post('reject-rm', [FacilityApprovalController::class, 'reject_rm'])->name('group_loan.reject_rm');
            Route::post('reject-hoo', [FacilityApprovalController::class, 'reject_hoo'])->name('group_loan.reject_hoo');
            Route::post('reject-write-off', [FacilityApprovalController::class, 'facility_writeoff_reject'])->name('group_loan.facility_writeoff_reject');

            //Reports
            Route::get('/reports/report', [InstallmentReportController::class, 'report'])->name('group_loan.group_loan_cbsl_report');
            Route::post('/reports/CBSL-report', [InstallmentReportController::class, 'cbsl_report'])->name('group_loan.cbsl_report');
            Route::get('/reports/due-report', [InstallmentReportController::class, 'due_report'])->name('group_loan.due_report');
            Route::get('/reports/recovery-breakup', [InstallmentReportController::class, 'recovery_breakup_report'])->name('group_loan.recovery_breakup_report');
            Route::get('/membership-fee', [CustomerMembershipController::class, 'get_membership_fee_report'])->name('group_loan.get_membership_fee_report');
            Route::get('/check_mobile_no', [GroupLoanCustomerFamilyDetailController::class, 'check_mobile_no'])->name('group_loan.check_mobile_no');
            Route::get('/find-exist-bank_acc', [GroupLoanFacilityDetailController::class, 'find_exist_bank_acc'])->name('group_loan.find_exist_bank_acc');


            //Reschedule Facilities
            Route::post('/group-loan-reschedule-reject', [GroupLoanRescheduleController::class, 'reschedule_reject'])->name('group_loan.group_loan_reschedule_reject');
            Route::post('/group-loan-reschedule-approve', [GroupLoanRescheduleController::class, 'reschedule_approved'])->name('group_loan.group_loan_reschedule_approved');
            Route::get('/group-loan-reschedule-view', [GroupLoanRescheduleController::class, 'reschedule_approval_view'])->name('group_loan.group_loan_reschedule_approval_view');
            Route::get('/group_loan_get_re_schedule_data', [GroupLoanRescheduleController::class, 'group_loan_get_re_schedule_data'])->name('group_loan.group_loan_get_re_schedule_data');
            Route::resource('group_loan_re_schedule', GroupLoanRescheduleController::class)->names('group_loan.group_loan_re_schedule');

            Route::get('/get_branch_wise_fdos/{id}', [GroupLoanFacilityDetailController::class, 'get_branch_wise_fdos'])->name('user.get_branch_wise_fdos');

            Route::post('/due_report-export-csv', [InstallmentReportController::class, 'dueReportExportCSV']);
            Route::post('/cbsl-export-csv', [InstallmentReportController::class, 'cbslExportCSV']);
            Route::post('/installment-export-csv', [InstallmentReportController::class, 'installmentExportCSV']);
            Route::post('/mapping-export-csv', [GroupMappingGroupController::class, 'exportCSV']);
            Route::post('/export-csv', [GroupLoanFacilityDetailController::class, 'exportCSV'])->name('export.csv');
            Route::post('/charges/export-csv', [InstallmentReportController::class, 'exportCSV'])->name('charges.export_csv');
            Route::post('/customer/export-csv', [CustomerController::class, 'exportCSV'])->name('customer.export.csv');

            // Routes that require the day-end process check
            Route::resource('micro_day_end_process', GroupLoanDayEndController::class)->names('group_loan.micro_day_end_process');

            Route::get('skip_due_date/getFacilityDetailsByFacilityCode', [GroupLoanSkipDueDateController::class, 'getFacilityDetailsByFacilityCode']);
            Route::get('letter_inactive_view', [GroupLoanReminderLettersController::class, 'letter_inactive_view'])->name('group_loan.letter_inactive_view');
            Route::post('letter_inactive', [GroupLoanReminderLettersController::class, 'letter_inactive'])->name('group_loan.letter_inactive');
            Route::get('generate-pdf/{id}', [GroupLoanReminderLettersController::class, 'generatePDF'])->name('group_loan.generate_pdf');
            Route::resource('reminder_letters', GroupLoanReminderLettersController::class)->names('group_loan.reminder_letters');

            Route::resource('write_off', GroupLoanFacilityWriteOffController::class)->names('group_loan.write_off');
            Route::get('bank_details', [BankAccountController::class, 'getBankDetails'])->name('group_loan.bank_details');
            Route::get('get_branch_wise_centers/{id}', [CustomerController::class, 'get_branch_wise_centers'])->name('group_loan.get_branch_wise_centers');
            Route::get('customer_details_report', [CustomerController::class, 'customer_details_report'])->name('group_loan.customer_details_report');
            Route::get('customer_family_details_report', [GroupLoanCustomerFamilyDetailController::class, 'customer_family_details_report'])->name('group_loan.customer_family_details_report');
            Route::get('facility_details_report', [GroupLoanFacilityDetailController::class, 'facility_details_report'])->name('group_loan.facility_details_report');
            Route::get('guarantor_details_report', [GroupMappingGroupController::class, 'guarantor_details_report'])->name('group_loan.guarantor_details_report');
            Route::get('get-bank-account', [GroupLoanDataSheetController::class, 'getBankAccount'])->name('group_loan.bank_account');
            Route::resource('data_sheet', GroupLoanDataSheetController::class)->names('group_loan.data_sheet');

            //Approvals
            Route::post('facility_writeoff_approve', [FacilityApprovalController::class, 'facility_writeoff_approve'])->name('group_loan.facility_writeoff_approve');
            Route::get('view_facility_writeoff_approve', [FacilityApprovalController::class, 'facilityWriteOffApprovalView'])->name('group_loan.view_facility_writeoff_approve');
            Route::post('loan_active', [FacilityApprovalController::class, 'loan_active'])->name('group_loan.loan_active');
            Route::get('view_loan_active', [FacilityApprovalController::class, 'loanActiveView'])->name('group_loan.view_loan_active');
            Route::post('hoo_approve', [FacilityApprovalController::class, 'approve_hoo'])->name('group_loan.approve_hoo');
            Route::get('view_final_approve', [FacilityApprovalController::class, 'hooApprovalView'])->name('group_loan.view_hoo_approve');
            Route::post('pm_approve', [FacilityApprovalController::class, 'approve_pm'])->name('group_loan.approve_pm');
            Route::post('rm_approve', [FacilityApprovalController::class, 'approve_rm'])->name('group_loan.approve_rm');
            Route::get('view_head_office_approve', [FacilityApprovalController::class, 'pmApprovalView'])->name('group_loan.view_pm_approve');
            Route::get('view_rm_approve', [FacilityApprovalController::class, 'rmApprovalView'])->name('group_loan.view_rm_approve');
            Route::post('bm_approve', [FacilityApprovalController::class, 'approve_bm'])->name('group_loan.approve_bm');
            Route::get('view_bm_approve', [FacilityApprovalController::class, 'bmApprovalView'])->name('group_loan.view_bm_approve');
            Route::post('call_center_approve', [FacilityApprovalController::class, 'approve_call_center'])->name('group_loan.approve_call_center');
            Route::get('call_center', [FacilityApprovalController::class, 'call_center'])->name('group_loan.call_center');
            Route::post('verifications', [FacilityApprovalController::class, 'approve_verification'])->name('group_loan.verifications');
            Route::resource('approvals', FacilityApprovalController::class)->names('group_loan.approvals');

            Route::get('get_guarantors_4', [GroupMappingGroupController::class, 'get_guarantors_4'])->name('group_loan.get_guarantors_4');
            Route::get('get_guarantors_3', [GroupMappingGroupController::class, 'get_guarantors_3'])->name('group_loan.get_guarantors_3');
            Route::get('get_guarantors_2', [GroupMappingGroupController::class, 'get_guarantors_2'])->name('group_loan.get_guarantors_2');
            Route::get('edit-mapping', [GroupMappingGroupController::class, 'edit_mapping'])->name('group_loan.edit_mapping');
            Route::get('get_customer', [GroupMappingGroupController::class, 'get_customer'])->name('group_loan.get_customer');
            Route::resource('group_mapping', GroupMappingGroupController::class)->names('group_loan.group_mapping');
            Route::post('group_mapping/update_mapping', [GroupMappingGroupController::class, 'update_mapping'])->name('group_loan.group_mapping.update_mapping');

            Route::resource('products', GroupLoanProductController::class)->names('group_loan.products');
            Route::get('get_customer_detail_for_facility', [GroupLoanFacilityDetailController::class, 'get_customer_detail_for_facility'])->name('group_loan.get_customer_detail_for_facility');
            Route::get('facility_details/get_product_periods', [GroupLoanFacilityDetailController::class, 'get_product_periods'])->name('group_loan.get_product_periods');
            Route::get('facility_details/get_product_periods_rate', [GroupLoanFacilityDetailController::class, 'get_product_periods_rate'])->name('group_loan.get_product_periods_rate');
            Route::resource('facility_details', GroupLoanFacilityDetailController::class)->names('group_loan.facility_details');
            Route::get('get_village/{id}', [GroupLoanCenterController::class, 'villages'])->name('group_loan.get_village');
            Route::get('get_leaders/{id?}', [GroupLoanCenterController::class, 'leaders'])->name('group_loan.get_leaders');
            Route::get('center_code', [GroupLoanCenterController::class, 'center_code'])->name('group_loan.center_code');
            Route::resource('centers', GroupLoanCenterController::class)->names('group_loan.centers');
            Route::get('check_customer_family_details', [GroupLoanCustomerFamilyDetailController::class, 'check_customer_family_details'])->name('group_loan.check_customer_family_details');

            Route::resource('customer_family_details', GroupLoanCustomerFamilyDetailController::class)->names('group_loan.customer_family_details');
            Route::get('/get_center/{id}', [GroupLoanCenterHasFDOController::class, 'getCenter'])->name('group_loan.get_center');
            Route::resource('add_change_cro', GroupLoanCenterHasFDOController::class)->names('group_loan.add_change_cro');
            Route::get('get_customer_details', [GroupLoanCreditEvaluationController::class, 'get_customer_details'])->name('group_loan.get_customer_details');
            Route::resource('credit_evaluation', GroupLoanCreditEvaluationController::class)->names('group_loan.credit_evaluation');
            Route::resource('skip_due_date', GroupLoanSkipDueDateController::class)->names('group_loan.skip_due_date');
            Route::get('bulk_index', [GroupLoanPaymentController::class, 'bulkIndex'])->name('group_loan.bulk_index');
            Route::post('bulk_payment_store', [GroupLoanPaymentController::class, 'bulk_payment_store'])->name('group_loan.bulk_payment_store');
            Route::get('/getBranchWiseCenter/{branch_id}', [GroupLoanPaymentController::class, 'getBranchWiseCenter'])->name('group_loan.getBranchWiseCenter');
            Route::get('get_customer_by_facility_code', [GroupLoanPaymentController::class, 'get_customer_by_facility_code'])->name('group_loan.get_customer_by_facility_code');
            Route::get('get_bank_accounts_by_id/{id}', [GroupLoanPaymentController::class, 'get_bank_accounts_by_id'])->name('group_loan.get_bank_accounts_by_id');
            Route::resource('re_payment', GroupLoanPaymentController::class)->names('group_loan.re_payment');
            //        Route::resource('reminder_letter',GroupLoanSkipDueDateController::class)->names('group_loan.reminder_letter');

            Route::post('group_loan_charges/get-facility-charges/{id}', [GroupLoanChargesController::class, 'getFacilityCharges'])->name('group_loan.group_loan_charges.getFacilityCharges');
            Route::get('group_loan_charges/getChargesByLoanCode/{code}', [GroupLoanChargesController::class, 'getChargesByLoanCode'])->name('group_loan.group_loan_charges.getChargesByLoanCode');
            Route::get('receipts_of_group_loan_charges', [GroupLoanChargesController::class, 'group_loan_charges_receipts'])->name('group_loan.group_loan_charges_receipts');
            Route::get('/print_charges_voucher/{id}', [GroupLoanChargesController::class, 'printPromissoryNote']);
            Route::resource('group_loan_charges', GroupLoanChargesController::class)->names('group_loan.group_loan_charges');

            Route::get('loan_payment_cancel_approval', [GroupLoanPaymtCancelController::class, 'loan_payment_cancel_approval'])->name('group_loan.loan_payment_cancel_approval');
            Route::post('loan_payment_cancel_approved', [GroupLoanPaymtCancelController::class, 'loan_payment_cancel_approved'])->name('group_loan.loan_payment_cancel_approved');
            Route::post('loan_payment_cancel_reject', [GroupLoanPaymtCancelController::class, 'loan_payment_cancel_reject'])->name('group_loan.loan_payment_cancel_reject');
            Route::resource('loan_payment_cancel', GroupLoanPaymtCancelController::class)->names('group_loan.loan_payment_cancel');
            Route::get('customer_follow_up_data', [CustomerFollwUpsController::class, 'customer_follow_up_data'])->name('group_loan.customer_follow_up_data');
            Route::resource('/customer_follow_ups', CustomerFollwUpsController::class)->names('group_loan.customer_follow_ups');
            Route::get('/export-users', 'GroupLoanDataSheetController@exportUsers');
            Route::get('/reports/installment_schedule/{id}', [InstallmentReportController::class, 'installment_schedule'])->name('group_loan.installment_schedule');
            Route::get('/reports/installment_report', [InstallmentReportController::class, 'installment_report'])->name('group_loan.installment_report');
            Route::get('/reports/ladger_card', [InstallmentReportController::class, 'ladger_card'])->name('group_loan.ladger_card');
            Route::get('/reports/areas_details', [InstallmentReportController::class, 'areas_details'])->name('group_loan.areas_details');
            Route::get('reports/facility_charges_report', [InstallmentReportController::class, 'facility_charges_report'])->name('group_loan.facility_charges_report');
            Route::get('default_write_off_approval', [GroupLoanDefaultWriteOffController::class, 'default_write_off_approval'])->name('group_loan.default_write_off_approval');
            Route::post('default_write_off_approved', [GroupLoanDefaultWriteOffController::class, 'default_write_off_approved'])->name('group_loan.default_write_off_approved');
            Route::resource('default_write_off', GroupLoanDefaultWriteOffController::class)->names('group_loan.default_write_off');
            Route::get('/export-users', [GroupLoanDataSheetController::class, 'exportUsers']);
            Route::get('/reports/get_facility_codes', [InstallmentReportController::class, 'get_facility_codes'])->name('group_loan.get_facility_codes');
            Route::get('/reports/cus_details', [InstallmentReportController::class, 'cus_details'])->name('group_loan.cus_details');
            Route::get('/reports/cus_details_by_nic', [InstallmentReportController::class, 'cus_details_by_nic'])->name('group_loan.cus_details_by_nic');
            Route::resource('credit_debit_note', GroupLoanCreditDebitNoteController::class)->names('group_loan.credit_debit_note');
            Route::get('/reports/portfolio_details', [InstallmentReportController::class, 'portfolio_details'])->name('group_loan.portfolio_details');
            Route::get('/reports/penalty_income_collection', [InstallmentReportController::class, 'penalty_income_collection'])->name('group_loan.penalty_income_collection');
            Route::get('/reports/group_loan_par', [InstallmentReportController::class, 'group_loan_par'])->name('group_loan.group_loan_par');
            Route::get('/reports/group_loan_par_genarate', [InstallmentReportController::class, 'group_loan_par_genarate'])->name('group_loan.group_loan_par_genarate');
            Route::get('/reports/group_loan_par_export', [InstallmentReportController::class, 'group_loan_par_export'])->name('group_loan.group_loan_par_export');
            Route::get('/settlement_and_rebate/get_by_facility_code', [SettlementAndRebateController::class, 'get_by_facility_code'])->name('group_loan_settlement_and_rebate.get_by_facility_code');
            Route::get('/settlement_and_rebate/rebate_approval', [SettlementAndRebateController::class, 'rebate_approval'])->name('group_loan.settlement_and_rebate.rebate_approval');
            Route::post('/settlement_and_rebate/rebate_approved', [SettlementAndRebateController::class, 'rebate_approved'])->name('group_loan.settlement_and_rebate.rebate_approved');
            Route::post('/settlement_and_rebate/rebate_rejected', [SettlementAndRebateController::class, 'rebate_rejected'])->name('group_loan.settlement_and_rebate.rebate_rejected');
            Route::resource('settlement_and_rebate', SettlementAndRebateController::class)->names('group_loan.settlement_and_rebate');
            Route::post('/facility_cancel_approved', [FacilityCancelController::class, 'facility_cancel_approved'])->name('group_loan.facility_cancel_approved');
            Route::post('/facility_cancel_reject', [FacilityCancelController::class, 'facility_cancel_reject'])->name('group_loan.facility_cancel_reject');
            Route::resource('facility_cancel', FacilityCancelController::class)->names('group_loan.facility_cancel');
            Route::post('/facility_charges_cancel_approved', [GroupLoanChargesCancelController::class, 'facility_charges_cancel_approved'])->name('group_loan.facility_charges_cancel_approved');
            Route::post('/facility_charges_cancel_reject', [GroupLoanChargesCancelController::class, 'facility_charges_cancel_reject'])->name('group_loan.facility_charges_cancel_reject');
            Route::get('/facility_charges_cancel_list', [GroupLoanChargesCancelController::class, 'facility_charges_cancel_list'])->name('group_loan.group_loan_facility_charges_cancel_list');
            Route::resource('facility_charges_cancel', GroupLoanChargesCancelController::class)->names('group_loan.facility_charges_cancel');

            Route::post('/collection_data_rejection_request', [GroupLoanSyncCollectionAppDataController::class, 'collection_data_rejection_request'])->name('group_loan.collection_data_rejection_request');
            Route::get('/collection_data_rejection_request_list', [GroupLoanSyncCollectionAppDataController::class, 'collection_data_rejection_request_list'])->name('group_loan.collection_data_rejection_request_list');
            Route::post('/collection_data_rejection_request_approve', [GroupLoanSyncCollectionAppDataController::class, 'collection_data_rejection_request_approve'])->name('group_loan.collection_data_rejection_request_approve');
            Route::post('/collection_data_rejection_request_reject', [GroupLoanSyncCollectionAppDataController::class, 'collection_data_rejection_request_reject'])->name('group_loan.collection_data_rejection_request_reject');
            Route::get('/collection_details_report', [GroupLoanSyncCollectionAppDataController::class, 'collection_details_report'])->name('group_loan.collection_details_report');
            Route::resource('collection_data_sheet', GroupLoanSyncCollectionAppDataController::class)->names('group_loan.collection_data_sheet');
            Route::get('/facility_recovery_transactions', [CompulsorySavingIntrestController::class, 'facility_recovery_transactions'])->name('group_loan.facility_recovery_transactions');
            Route::get('/facility_refund_transactions', [CompulsorySavingIntrestController::class, 'facility_refund_transactions'])->name('group_loan.facility_refund_transactions');
            Route::post('/facility_recovery_transaction/store', [CompulsorySavingIntrestController::class, 'facility_recovery_transaction_store'])->name('group_loan.facility_recovery_transaction_store');
            Route::get('/facility_recovery_transaction/approval', [CompulsorySavingIntrestController::class, 'facility_recovery_transaction_approval'])->name('group_loan.facility_recovery_transaction_approval');
            Route::post('/facility_recovery_transaction_approval/store', [CompulsorySavingIntrestController::class, 'recovery_transaction_approval_store'])->name('group_loan.recovery_transaction_approval_store');
            Route::post('/facility_recovery_transaction_approval/reject', [CompulsorySavingIntrestController::class, 'recovery_transaction_approval_reject'])->name('group_loan.recovery_transaction_approval_reject');
            Route::get('/facility_saving_refund/customers', [CompulsorySavingIntrestController::class, 'refund_customers'])->name('group_loan.refund_customers');
            Route::post('/facility_refund_transactions/store', [CompulsorySavingIntrestController::class, 'facility_refund_transaction_store'])->name('group_loan.facility_refund_transaction_store');
            Route::get('/facility_refund_transactions_approval', [CompulsorySavingIntrestController::class, 'facility_refund_transactions_approval'])->name('group_loan.facility_refund_transactions_approval');
            Route::post('/facility_refund_transactions_approval/store', [CompulsorySavingIntrestController::class, 'facility_refund_transactions_approval_store'])->name('group_loan.facility_refund_transactions_approval_store');
            Route::post('/facility_refund_transactions_approval/reject', [CompulsorySavingIntrestController::class, 'facility_refund_transactions_approval_reject'])->name('group_loan.facility_refund_transactions_approval_reject');

            Route::post('/saving_product/approve', [SavingProductController::class, 'approve'])->name('group_loan.saving_product.approve');
            Route::post('/saving_product/reject', [SavingProductController::class, 'reject'])->name('group_loan.saving_product.reject');
            Route::get('/saving_product/savig_data', [SavingProductController::class, 'getSavingData'])->name('group_loan.saving_product.savig_data');
            Route::get('/saving_product/getCustomers', [SavingProductController::class, 'getCustomers'])->name('group_loan.saving_product.getCustomers');
            Route::get('/saving_product/getCustomer/{id}', [SavingProductController::class, 'getCustomer'])->name('group_loan.saving_product.getCustomer');
            Route::get('/saving_product/getProduct/{id}', [SavingProductController::class, 'getProduct'])->name('group_loan.saving_product.getProduct');
            Route::resource('saving_product', SavingProductController::class)->names('group_loan.saving_product');

            Route::get('/saving_product/getCustomerById/{id}', [SavingAccountController::class, 'getCustomerById'])->name('group_loan.saving_account.getCustomerById');
            Route::get('/saving_account/getAccounts', [SavingAccountController::class, 'getAccounts'])->name('group_loan.saving_account.getAccounts');
            Route::get('/saving_account/getAccountById/{id}', [SavingAccountController::class, 'getAccountById'])->name('group_loan.saving_account.getAccountById');
            Route::post('/saving_account/approve', [SavingAccountController::class, 'approve'])->name('group_loan.saving_account.approve');
            Route::post('/saving_account/reject', [SavingAccountController::class, 'reject'])->name('group_loan.saving_account.reject');
            Route::post('/saving_account/close', [SavingAccountController::class, 'close'])->name('group_loan.saving_account.close');
            Route::resource('saving_account', SavingAccountController::class)->names('group_loan.saving_account');
            Route::get('/saving_withdrawal', [SavingAccountDepositController::class, 'saving_withdrawal'])->name('group_loan.saving_withdrawal');
            Route::post('/store_withdrawal', [SavingAccountDepositController::class, 'store_withdrawal'])->name('group_loan.saving_account.store_withdrawal');
            Route::resource('saving_deposit', SavingAccountDepositController::class)->names('group_loan.saving_account.saving_deposit');
            Route::get('savings_pass_book_update', [SavingAccountController::class, 'update_passbook_when_approved'])->name('passbook.update');
            Route::get('generate_slip', [SavingAccountController::class, 'generatePdf']);


            Route::get('/reports/saving_accounts_report', [InstallmentReportController::class, 'saving_accounts_report'])->name('group_loan.saving_accounts_report');
            Route::get('/reports/savings_pass_book_update', [SavingAccountController::class, 'update_passbook_when_approved'])->name('passbook.update');
            Route::get('/reports/savings_pass_book_transaction_update', [SavingAccountController::class, 'update_passbook_transaction'])->name('passbook.transaction.update');
            Route::post('/reports/set_passbook_last_update_date', [SavingAccountController::class, 'set_lastupdate_date'])->name('passbook.set_lastupdate_date');


            Route::get('/reports/saving_account_transactions_report', [InstallmentReportController::class, 'getSavingAccount'])->name('group_loan.saving_account_transactions_report');
            Route::post('/reports/print_transactions', [InstallmentReportController::class, 'passbook_print_transaction'])->name('group_loan.print_transactions');
            Route::post('/reports/print_transactions_statement', [InstallmentReportController::class, 'passbook_print_transaction_statement'])->name('group_loan.print_transactions_statement');
            Route::get('/get_aving_accounts_by_nic', [SavingRecoveryTransactionController::class, 'getSavingAccountsByNic'])->name('group_loan.get_aving_accounts_by_nic');
            Route::resource('saving_recovery', SavingRecoveryTransactionController::class)->names('group_loan.saving_account.saving_recovery');
        });
    });
});
