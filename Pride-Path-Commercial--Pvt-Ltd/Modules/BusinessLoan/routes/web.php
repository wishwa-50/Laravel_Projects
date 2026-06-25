<?php

namespace Modules\BusinessLoan;

use Illuminate\Support\Facades\Route;
use Modules\Customer\app\Http\Controllers\CustomerController;
use Modules\BusinessLoan\app\Http\Controllers\DashboardController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanFdoController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanRouteController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanDayEndController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanReportController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanPaymentController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanProductController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanAgreementController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanDataSheetController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanReSheduleController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanPdcSecurityController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanSkipDueDateController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanChargesCancelController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanFamilyDetailsController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanPaymentCancelController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanFacilityCancelController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanFacilityChargeController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanReminderLetterController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanCreditDebitNoteController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanDefaultWriteOffController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanFacilityDetailsController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanCompulsorySavingController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanCreditEvaluationController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanCustomerFollowUpController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanFacilityApprovalController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanSettlementAndRebateController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanSyncCollectionDqataController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanFacilityHasGuarantorController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanFacilityWriteOffController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanSingleFacilityActiveController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanArrearsFollowUpController;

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
    Route::prefix('business_loan')->group(callback: function () {

        Route::get('get_cities_by_district/{district_id}', [BusinessLoanFacilityHasGuarantorController::class, 'get_cities_by_district']);
        Route::get('get_district_by_province/{province_id}', [BusinessLoanFacilityHasGuarantorController::class, 'get_district_by_province']);
        Route::get('get_business_sectors', [BusinessLoanCreditEvaluationController::class, 'get_business_sectors'])->name('business_loan.get_business_sectors');
        Route::resource('bl-dashboard', DashboardController::class)->names('business_loan.business_loan_dashboard');

        Route::middleware(['check.day.end.business'])->group(function () {
            //Reminder Letters
            Route::get('letter_inactive_view', [BusinessLoanReminderLetterController::class, 'letter_inactive_view'])->name('business_loan.business_loan_letter_inactive_view');
            Route::post('letter_inactive', [BusinessLoanReminderLetterController::class, 'letter_inactive'])->name('business_loan.business_loan_letter_inactive');
            Route::get('generate-pdf/{id}', [BusinessLoanReminderLetterController::class, 'generatePDF'])->name('business_loan.business_loan_generate_pdf');
            Route::resource('reminder_letters', BusinessLoanReminderLetterController::class)->names('business_loan.business_loan_reminder_letters');


            //Agreement
            Route::get('/agreement/{type}/{id}', [BusinessLoanAgreementController::class, 'printAgreement']);
            Route::resource('agreement-print', BusinessLoanAgreementController::class)->names('business_loan.business_loan_agreement');

            //Single Facility Active
            Route::resource('single-facility-active', BusinessLoanSingleFacilityActiveController::class)->names('business_loan.single_facility_active');

            //Reject Approval
            Route::post('reject-verifications', [BusinessLoanFacilityApprovalController::class, 'reject_verification'])->name('business_loan.reject_verifications');
            Route::post('reject-call-center', [BusinessLoanFacilityApprovalController::class, 'reject_call_center'])->name('business_loan.reject_call_center');
            Route::post('reject-bm', [BusinessLoanFacilityApprovalController::class, 'reject_bm'])->name('business_loan.reject_bm');
            Route::post('reject-pm', [BusinessLoanFacilityApprovalController::class, 'reject_pm'])->name('business_loan.reject_pm');
            Route::post('reject-rm', [BusinessLoanFacilityApprovalController::class, 'reject_rm'])->name('business_loan.reject_rm');
            Route::post('reject-hoo', [BusinessLoanFacilityApprovalController::class, 'reject_hoo'])->name('business_loan.reject_hoo');
            Route::post('reject-write-off', [BusinessLoanDefaultWriteOffController::class, 'bl_default_write_off_reject'])->name('business_loan.bl_default_write_off_reject');
            Route::post('reject-rebate', [BusinessLoanSettlementAndRebateController::class, 'rebate_rejected'])->name('business_loan.rebate_reject');
            Route::post('/business-loan-reschedule-reject', [BusinessLoanReSheduleController::class, 'reschedule_reject'])->name('business_loan.business_loan_reschedule_reject');

            //reports
            Route::post('/due_report-export-csv', [BusinessLoanReportController::class, 'dueReportExportCSV']);
            Route::post('/cbsl-export-csv', [BusinessLoanReportController::class, 'cbslExportCSV']);
            Route::get('/reports/report', [BusinessLoanReportController::class, 'report'])->name('business_loan.business_loan_cbsl_report');
            Route::post('/reports/CBSL-report', [BusinessLoanReportController::class, 'cbsl_report'])->name('business_loan.cbsl_report');
            Route::get('/reports/due-report', [BusinessLoanReportController::class, 'due_report'])->name('business_loan.business_loan_due_report');
            Route::get('/reports/recovery-breakup', [BusinessLoanReportController::class, 'recovery_breakup_report'])->name('business_loan.business_loan_recovery_breakup_report');

            Route::get('/check_mobile_no', [BusinessLoanFamilyDetailsController::class, 'check_mobile_no'])->name('business_loan.check_mobile_no');
            Route::get('/find-exist-bank_acc', [BusinessLoanFacilityDetailsController::class, 'find_exist_bank_acc'])->name('business_loan.find_exist_bank_acc');

            //Get Guarantor Age
            Route::post('/get_dob', [BusinessLoanFacilityHasGuarantorController::class, 'nic'])->name('guarantor.get_dob');

            //Facility- Operation - Cancel
            Route::post('/facility_cancel_approved', [BusinessLoanFacilityCancelController::class, 'facility_cancel_approved'])->name('business_loan.bl_facility_cancel_approved');
            Route::post('/facility_cancel_reject', [BusinessLoanFacilityCancelController::class, 'facility_cancel_reject'])->name('business_loan.bl_facility_cancel_reject');
            Route::resource('facility_cancel', BusinessLoanFacilityCancelController::class)->names('business_loan.bl_facility_cancel');

            // write off
            Route::resource('bl_write_off', BusinessLoanFacilityWriteOffController::class)->names('business_loan.bl_write_off');
            //Approvals
            Route::post('bl_facility_writeoff_approve', [BusinessLoanFacilityApprovalController::class, 'facility_writeoff_approve'])->name('business_loan.bl_facility_writeoff_approve');
            Route::post('bl_facility_writeoff_reject', [BusinessLoanFacilityApprovalController::class, 'bl_facility_writeoff_reject'])->name('business_loan.bl_facility_writeoff_reject');
            Route::get('bl_view_facility_writeoff_approve', [BusinessLoanFacilityApprovalController::class, 'facilityWriteOffApprovalView'])->name('business_loan.bl_view_facility_writeoff_approve');
            Route::post('loan_active', [BusinessLoanFacilityApprovalController::class, 'loan_active'])->name('business_loan.business_loan_loan_active');
            Route::get('business_loan_view_loan_active', [BusinessLoanFacilityApprovalController::class, 'loanActiveView'])->name('business_loan.business_loan_view_loan_active');
            Route::post('business_loan_approve_hoo', [BusinessLoanFacilityApprovalController::class, 'approve_hoo'])->name('business_loan.business_loan_approve_hoo');
            Route::get('business_loan_view_hoo_approve', [BusinessLoanFacilityApprovalController::class, 'hooApprovalView'])->name('business_loan.business_loan_view_hoo_approve');
            Route::post('business_loan_approve_pm', [BusinessLoanFacilityApprovalController::class, 'approve_pm'])->name('business_loan.business_loan_approve_pm');
            Route::get('business_loan_view_pm_approve', [BusinessLoanFacilityApprovalController::class, 'pmApprovalView'])->name('business_loan.business_loan_view_pm_approve');
            Route::post('business_loan_approve_rm', [BusinessLoanFacilityApprovalController::class, 'approve_rm'])->name('business_loan.business_loan_approve_rm');
            Route::get('business_loan_view_rm_approve', [BusinessLoanFacilityApprovalController::class, 'rmApprovalView'])->name('business_loan.business_loan_view_rm_approve');

            Route::post('business_loan_approve_bm', [BusinessLoanFacilityApprovalController::class, 'approve_bm'])->name('business_loan.business_loan_approve_bm');
            Route::get('business_loan_view_bm_approve', [BusinessLoanFacilityApprovalController::class, 'bmApprovalView'])->name('business_loan.business_loan_view_bm_approve');
            Route::post('business_loan_approve_call_center', [BusinessLoanFacilityApprovalController::class, 'approve_call_center'])->name('business_loan.business_loan_approve_call_center');
            Route::get('business_loan_call_center', [BusinessLoanFacilityApprovalController::class, 'call_center'])->name('business_loan.business_loan_call_center');
            Route::post('business_loan_verifications', [BusinessLoanFacilityApprovalController::class, 'approve_verification'])->name('business_loan.business_loan_verifications');
            Route::resource('business_loan_approvals', BusinessLoanFacilityApprovalController::class)->names('business_loan.business_loan_approvals');

            Route::get('get_cities/{id}', [BusinessLoanRouteController::class, 'get_cities']);
            Route::resource('business_loan_routes', BusinessLoanRouteController::class)->names('business_loan.business_loan_routes');
            Route::get('customer-code', [BusinessLoanFacilityHasGuarantorController::class, 'get_customer_code'])->name('business_loan.get_customer_code');

            Route::get('get_master_data', [BusinessLoanFacilityHasGuarantorController::class, 'get_master_data'])->name('business_loan.business_loan_guarantor_details.get_master_data');
            Route::resource('guarantor-details', BusinessLoanFacilityHasGuarantorController::class)->names('business_loan.business_loan_guarantor_details');

            Route::get('check_customer_family_details', [BusinessLoanFamilyDetailsController::class, 'check_customer_family_details'])->name('business.check_customer_family_details');
            Route::get('get_customers', [BusinessLoanFamilyDetailsController::class, 'get_customers'])->name('business_loan.get_customers');
            Route::resource('bl_family_details', BusinessLoanFamilyDetailsController::class)->names('business_loan.bl_family_details');

            Route::get('get_customer_details', [BusinessLoanCreditEvaluationController::class, 'get_customer_details'])->name('business_loan.get_customer_details');
            Route::resource('credit_evaluation', BusinessLoanCreditEvaluationController::class)->names('business_loan.business_loan_credit_evaluation');

            Route::resource('bl_products', BusinessLoanProductController::class)->names('business_loan.bl_products');
            Route::get('bl_facility_details/get_product_periods_rate', [BusinessLoanFacilityDetailsController::class, 'get_product_periods_rate'])->name('business_loan.get_product_periods_rate');
            Route::get('bl_facility_details/get_product_periods', [BusinessLoanFacilityDetailsController::class, 'get_product_periods'])->name('business_loan.get_product_periods');
            Route::get('get_customer_detail_for_facility', [BusinessLoanFacilityDetailsController::class, 'get_customer_detail_for_facility']);
            Route::get('bl_installment_schedule', [BusinessLoanFacilityDetailsController::class, 'bl_installment_schedule'])->name('business_loan.bl_installment_schedule');
            Route::resource('bl_facility_details', BusinessLoanFacilityDetailsController::class)->names('business_loan.bl_facility');

            Route::get('get_branch_wise_routes/{id}', [BusinessLoanRouteController::class, 'get_branch_wise_routes']);
            Route::get('get_route_by_fdos/{id}', [BusinessLoanFdoController::class, 'get_route_by_fdos']);
            Route::get('get_route_by_fdo/{id}', [BusinessLoanFdoController::class, 'get_route_by_fdo']);
            Route::resource('bl_add_change_fdo', BusinessLoanFdoController::class)->names('business_loan.bl_add_change_fdo');
            Route::resource('bl_facility_charges', BusinessLoanFacilityChargeController::class)->names('business_loan.bl_facility_charges');

            Route::resource('bl_data_sheet', BusinessLoanDataSheetController::class)->names('business_loan.bl_data_sheet');
            Route::get('/skip_due_date/getFacilityDetailsByFacilityCode', [BusinessLoanSkipDueDateController::class, 'getFacilityDetailsByFacilityCode'])->name('businessLoan.getFacilityDetailsByFacilityCode');
            Route::resource('bl_skip_due_date', BusinessLoanSkipDueDateController::class)->names('business_loan.bl_skip_due_date');

            Route::get('/settlement_and_rebate/bl_rebate_approval', [BusinessLoanSettlementAndRebateController::class, 'rebate_approval'])->name('bl_settlement_and_rebate.bl_rebate_approval');
            Route::get('settlement_and_rebate/get_by_facility_code', [BusinessLoanSettlementAndRebateController::class, 'get_by_facility_code'])->name('bl_settlement_and_rebate.get_by_facility_code');
            Route::post('/settlement_and_rebate/rebate_approved', [BusinessLoanSettlementAndRebateController::class, 'rebate_approved'])->name('bl_settlement_and_rebate.rebate_approved');
            Route::resource('bl_settlement_and_rebate', BusinessLoanSettlementAndRebateController::class)->names('business_loan.bl_settlement_and_rebate');
            Route::get('get_customer_detail_name', [BusinessLoanPdcSecurityController::class, 'get_customer_detail_name'])->name('bl_pdc_security.get_customer_detail_name');
            Route::resource('bl_pdc_security', BusinessLoanPdcSecurityController::class)->names('business_loan.bl_pdc_security');
            Route::resource('bl_day_end', BusinessLoanDayEndController::class)->names('business_loan.bl_day_end');
            Route::get('get_customer_by_facility_code', [BusinessLoanPaymentController::class, 'get_customer_by_facility_code'])->name('business_loan.get_customer_by_facility_code');
            Route::resource('bl_re_payment', BusinessLoanPaymentController::class)->names('business_loan.bl_re_payment');
            Route::get('/reports/installment_schedule/{id}', [BusinessLoanReportController::class, 'installment_schedule'])->name('business_loan.installment_schedule');
            Route::get('/reports/bl_ladger_card', [BusinessLoanReportController::class, 'bl_ladger_card'])->name('business_loan.bl_ladger_card');
            Route::get('/reports/bl_customer_report', [BusinessLoanReportController::class, 'bl_customer_report'])->name('business_loan.bl_customer_report');
            Route::get('/reports/bl_customer_familiy_details_report', [BusinessLoanReportController::class, 'bl_customer_familiy_details_report'])->name('business_loan.bl_customer_familiy_details_report');
            Route::get('/reports/bl_facility_details_report', [BusinessLoanReportController::class, 'bl_facility_details_report'])->name('business_loan.bl_facility_details_report');
            Route::get('/get_routes_for_branch/{id}', [BusinessLoanReportController::class, 'getRoutes']);
            Route::get('/reports/bl_guarantor_details_report', [BusinessLoanReportController::class, 'bl_guarantor_details_report'])->name('business_loan.bl_guarantor_details_report');
            Route::get('/reports/bl_facility_charges_report', [BusinessLoanReportController::class, 'bl_facility_charges_report'])->name('business_loan.bl_facility_charges_report');
            Route::get('/reports/bl_penalty_income_collection', [BusinessLoanReportController::class, 'bl_penalty_income_collection'])->name('business_loan.bl_penalty_income_collection');
            Route::get('/reports/bl_installment_report', [BusinessLoanReportController::class, 'bl_installment_report'])->name('business_loan.bl_installment_report');
            Route::get('/reports/bl_areas_details', [BusinessLoanReportController::class, 'bl_areas_details'])->name('business_loan.bl_areas_details');
            Route::get('/reports/bl_portfolio_details', [BusinessLoanReportController::class, 'bl_portfolio_details'])->name('business_loan.bl_portfolio_details');
            Route::get('/reports/get_facility_codes', [BusinessLoanReportController::class, 'get_facility_codes'])->name('group_loan.get_facility_codes');
            Route::get('/reports/bl_par_report', [BusinessLoanReportController::class, 'bl_par_report'])->name('business_loan.bl_par_report');
            Route::get('/reports/settlement_and_rebate_report', [BusinessLoanReportController::class, 'settlement_and_rebate_report'])->name('business_loan.settlement_and_rebate_report');
            Route::get('/reports/bl_facility_fdo', [BusinessLoanReportController::class, 'bl_facility_fdo'])->name('business_loan.bl_facility_fdo');
            Route::get('/reports/business_loan_par_genarate', [BusinessLoanReportController::class, 'business_loan_par_genarate'])->name('business_loan.business_loan_par_genarate');
            Route::get('/reports/business_loan_par_export', [BusinessLoanReportController::class, 'business_loan_par_export'])->name('business_loan.business_loan_par_export');
            Route::get('bl_default_write_off_approval', [BusinessLoanDefaultWriteOffController::class, 'bl_default_write_off_approval'])->name('business_loan.bl_default_write_off_approval');
            Route::post('bl_default_write_off_approved', [BusinessLoanDefaultWriteOffController::class, 'bl_default_write_off_approved'])->name('business_loan.bl_default_write_off_approved');
            Route::resource('bl_default_wirte_off', BusinessLoanDefaultWriteOffController::class)->names('business_loan.bl_default_wirte_off');
            Route::resource('bl_credit_debit_note', BusinessLoanCreditDebitNoteController::class)->names('business_loan.bl_credit_debit_note');

            Route::get('/business-loan-reschedule-view', [BusinessLoanReSheduleController::class, 'reschedule_approval_view'])->name('business_loan.bl_reschedule_approval_view');
            Route::post('/business-loan-reschedule-reject', [BusinessLoanReSheduleController::class, 'reschedule_reject'])->name('business_loan.bl_reschedule_reject');
            Route::post('/business-loan-reschedule-approve', [BusinessLoanReSheduleController::class, 'reschedule_approved'])->name('business_loan.bl_reschedule_approved');
            Route::get('/bl_get_re_schedule_data', [BusinessLoanReSheduleController::class, 'bl_get_re_shedule_data'])->name('business_loan.bl_get_re_shedule_data');
            Route::resource('bl_loan_re_schedule', BusinessLoanReSheduleController::class)->names('business_loan.bl_loan_re_shedule');

            Route::post('/bl_collection_data_rejection_request', [BusinessLoanSyncCollectionDqataController::class, 'collection_data_rejection_request'])->name('bl.collection_data_rejection_request');
            Route::get('/bl_collection_data_rejection_request_list', [BusinessLoanSyncCollectionDqataController::class, 'collection_data_rejection_request_list'])->name('bl.bl_collection_data_rejection_request_list');
            Route::post('/bl_collection_data_rejection_request_approve', [BusinessLoanSyncCollectionDqataController::class, 'collection_data_rejection_request_approve'])->name('bl.collection_data_rejection_request_approve');
            Route::post('/bl_collection_data_rejection_request_reject', [BusinessLoanSyncCollectionDqataController::class, 'collection_data_rejection_request_reject'])->name('bl.collection_data_rejection_request_reject');
            Route::get('/bl_collection_details_report', [BusinessLoanSyncCollectionDqataController::class, 'collection_details_report'])->name('bl.bl_collection_details_report');
            Route::resource('bl_collection_data_sheet', BusinessLoanSyncCollectionDqataController::class)->names('business_loan.bl_collection_data_sheet');
            Route::get('bl_loan_payment_cancel_approval', [BusinessLoanPaymentCancelController::class, 'loan_payment_cancel_approval'])->name('business_loan.bl_loan_payment_cancel_approval');
            Route::post('loan_payment_cancel_approved', [BusinessLoanPaymentCancelController::class, 'loan_payment_cancel_approved'])->name('business_loan.bl_loan_payment_cancel_approved');
            Route::post('loan_payment_cancel_reject', [BusinessLoanPaymentCancelController::class, 'loan_payment_cancel_reject'])->name('business_loan.bl_loan_payment_cancel_reject');
            Route::resource('bl_payment_cancel', BusinessLoanPaymentCancelController::class)->names('business_loan.bl_payment_cancel');
            Route::get('bl_customer_follow_up_data', [BusinessLoanCustomerFollowUpController::class, 'bl_customer_follow_up_data'])->name('business_loan.bl_customer_follow_up_data');
            Route::resource('bl_customer_follow_up', BusinessLoanCustomerFollowUpController::class)->names('business_loan.bl_customer_follow_up');
            Route::get('bl_arrears_follow_up_data', [BusinessLoanArrearsFollowUpController::class, 'bl_arrears_follow_up_data'])->name('business_loan.bl_arrears_follow_up_data');
            Route::resource('bl_arrears_follow_up', BusinessLoanArrearsFollowUpController::class)->names('business_loan.bl_arrears_follow_up');
            Route::get('get-active-fdos', [BusinessLoanArrearsFollowUpController::class, 'getActiveFDOs'])->name('business_loan.getActiveFDOs');


            Route::post('/bl_facility_charges_cancel_approved', [BusinessLoanChargesCancelController::class, 'facility_charges_cancel_approved'])->name('bl.bl_facility_charges_cancel_approved');
            Route::post('/bl_facility_charges_cancel_reject', [BusinessLoanChargesCancelController::class, 'facility_charges_cancel_reject'])->name('bl.bl_facility_charges_cancel_reject');
            Route::get('/bl_facility_charges_cancel_list', [BusinessLoanChargesCancelController::class, 'facility_charges_cancel_list'])->name('bl.bl_facility_charges_cancel_list');
            Route::resource('bl_facility_charges_cancel', BusinessLoanChargesCancelController::class)->names('bl.bl_facility_charges_cancel');
        });
        Route::get('get_bl_bank_details', [BusinessLoanDataSheetController::class, 'get_bl_bank_details'])->name('businessLoan.bank_details');
    });
});
