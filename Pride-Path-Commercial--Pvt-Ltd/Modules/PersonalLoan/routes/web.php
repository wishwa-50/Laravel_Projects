<?php

namespace Modules\PersonalLoan;

use Illuminate\Support\Facades\Route;
use Modules\PersonalLoan\app\Http\Controllers\DashboardController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanController;
use Modules\BusinessLoan\app\Http\Controllers\BusinessLoanFdoController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanFdoController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanRouteController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanDayEndController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanReportController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanPaymentController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanProductController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanDataSheetController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanReSheduleController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanPdcSecurityController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanSkipDueDateController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanFamilyDetailController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanFacilityCancelController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanFacilityChargeController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanCreditDebitNoteController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanDefaultWriteOffController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanFacilityDetailsController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanCreditEvaluationController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanCustomerFollowUpController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanFacilityApprovalController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanSettlementAndRebateController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanFacilityHasGuarantorController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanFacilitySingleFacilityActiveController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanFamilyDetailsController;
use Modules\PersonalLoan\app\Http\Controllers\PersonalLoanPaymentCancelController;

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
    Route::prefix('personal_loan')->group(callback: function () {

        Route::resource('pl-dashboard', DashboardController::class)->names('personal_loan.personal_loan_dashboard');

        Route::middleware(['check.day.end.personal'])->group(function () {

            //LEasing Facility Single ACtive
            Route::resource('single-facility-active', PersonalLoanFacilitySingleFacilityActiveController::class)->names('personal_loan.single_facility_active');

            //Reject Approval
            Route::post('reject-verifications', [PersonalLoanFacilityApprovalController::class, 'reject_verification'])->name('personal_loan.reject_verifications');
            Route::post('reject-call-center', [PersonalLoanFacilityApprovalController::class, 'reject_call_center'])->name('personal_loan.reject_call_center');
            Route::post('reject-bm', [PersonalLoanFacilityApprovalController::class, 'reject_bm'])->name('personal_loan.reject_bm');
            Route::post('reject-pm', [PersonalLoanFacilityApprovalController::class, 'reject_pm'])->name('personal_loan.reject_pm');
            Route::post('reject-rm', [PersonalLoanFacilityApprovalController::class, 'reject_rm'])->name('personal_loan.reject_rm');
            Route::post('reject-hoo', [PersonalLoanFacilityApprovalController::class, 'reject_hoo'])->name('personal_loan.reject_hoo');
            Route::post('reject-write-off', [PersonalLoanDefaultWriteOffController::class, 'pl_default_write_off_reject'])->name('personal_loan.pl_default_write_off_reject');
            Route::post('reject-rebate', [PersonalLoanSettlementAndRebateController::class, 'rebate_rejected'])->name('personal_loan.rebate_reject');

            //reports
            Route::post('/due_report-export-csv', [PersonalLoanReportController::class, 'dueReportExportCSV']);
            Route::get('get_fdos', [PersonalLoanRouteController::class, 'get_fdo']);
            Route::get('get_branch_wise_routes/{id}', [PersonalLoanRouteController::class, 'get_branch_wise_routes']);
            Route::post('/cbsl-export-csv', [PersonalLoanReportController::class, 'cbslExportCSV']);
            Route::get('/reports/report', [PersonalLoanReportController::class, 'report'])->name('personal_loan.personal_loan_cbsl_report');
            Route::post('/reports/CBSL-report', [PersonalLoanReportController::class, 'cbsl_report'])->name('personal_loan.cbsl_report');
            Route::get('/reports/due-report', [PersonalLoanReportController::class, 'due_report'])->name('personal_loan.personal_loan_due_report');
            Route::get('/reports/recovery-breakup', [PersonalLoanReportController::class, 'recovery_breakup_report'])->name('personal_loan.personal_loan_recovery_breakup_report');

            Route::get('/check_mobile_no', [PersonalLoanFamilyDetailsController::class, 'check_mobile_no'])->name('personal_loan.check_mobile_no');

            //Pl - Facility Cancel
            Route::post('/facility_cancel_approved', [PersonalLoanFacilityCancelController::class, 'facility_cancel_approved'])->name('personal_loan.pl_facility_cancel_approved');
            Route::post('/facility_cancel_reject', [PersonalLoanFacilityCancelController::class, 'facility_cancel_reject'])->name('personal_loan.pl_facility_cancel_reject');
            Route::resource('pl_facility_cancel', PersonalLoanFacilityCancelController::class)->names('personal_loan.pl_facility_cancel');

            //products -> products
            Route::resource('pl_products', PersonalLoanProductController::class)->names('personal_loan.pl_products');

            //applications -> family details
            Route::get('check_customer_family_details', [PersonalLoanFamilyDetailController::class, 'check_customer_family_details'])->name('personal.check_customer_family_details');
            Route::get('get_customers', [PersonalLoanFamilyDetailController::class, 'get_customers'])->name('personal_loan.get_customers');
            Route::resource('pl_family_details', PersonalLoanFamilyDetailController::class)->names('personal_loan.pl_family_details');

            //applications -> credit evaluation
            Route::get('get_business_sectors', [PersonalLoanCreditEvaluationController::class, 'get_business_sectors'])->name('personal_loan.get_business_sectors');
            Route::get('get_customer_details', [PersonalLoanCreditEvaluationController::class, 'get_customer_details'])->name('personal_loan.get_customer_details');
            Route::resource('credit_evaluation', PersonalLoanCreditEvaluationController::class)->names('personal_loan.personal_loan_credit_evaluation');

            //applications -> guarantors
            Route::get('get_cities_by_district/{district_id}', [PersonalLoanFacilityHasGuarantorController::class, 'get_cities_by_district']);
            Route::get('get_district_by_province/{province_id}', [PersonalLoanFacilityHasGuarantorController::class, 'get_district_by_province']);
            Route::get('get_master_data', [PersonalLoanFacilityHasGuarantorController::class, 'get_master_data'])->name('personal_loan.personal_loan_guarantor_details.get_master_data');
            Route::resource('guarantor-details', PersonalLoanFacilityHasGuarantorController::class)->names('personal_loan.personal_loan_guarantor_details');
            Route::get('customer-code', [PersonalLoanFacilityHasGuarantorController::class, 'get_customer_code'])->name('personal_loan.get_customer_code');

            //applications -> pdc security
            Route::resource('pl_pdc_security', PersonalLoanPdcSecurityController::class)->names('personal_loan.pl_pdc_security');
            Route::get('get_customer_detail_name', [PersonalLoanPdcSecurityController::class, 'get_customer_detail_name'])->name('pl_pdc_security.get_customer_detail_name');

            //applications -> facility
            Route::get('pl_facility_details/get_product_periods_rate', [PersonalLoanFacilityDetailsController::class, 'get_product_periods_rate'])->name('personal_loan.get_product_periods_rate');
            Route::get('pl_facility_details/get_product_periods', [PersonalLoanFacilityDetailsController::class, 'get_product_periods'])->name('personal_loan.get_product_periods');
            Route::get('get_customer_detail_for_facility', [PersonalLoanFacilityDetailsController::class, 'get_customer_detail_for_facility']);
            Route::resource('pl_facility_details', PersonalLoanFacilityDetailsController::class)->names('personal_loan.pl_facility');

            //operation -> routes
            Route::get('get_cities/{id}', [PersonalLoanRouteController::class, 'get_cities']);
            Route::resource('personal_loan_routes', PersonalLoanRouteController::class)->names('personal_loan.personal_loan_routes');
            //        Route::get('customer-code', [BusinessLoanFacilityHasGuarantorController::class,'get_customer_code'])->name('personal_loan.get_customer_code');

            //operation -> add/change fdo
            Route::resource('pl_add_change_fdo', PersonalLoanFdoController::class)->names('personal_loan.pl_add_change_fdo');

            //operation -> skip due date
            Route::get('/skip_due_date/getFacilityDetailsByFacilityCode', [PersonalLoanSkipDueDateController::class, 'getFacilityDetailsByFacilityCode'])->name('personalLoan.getFacilityDetailsByFacilityCode');
            Route::resource('pl_skip_due_date', PersonalLoanSkipDueDateController::class)->names('personal_loan.pl_skip_due_date');

            //operation -> settlement and rebette
            Route::get('/settlement_and_rebate/pl_rebate_approval', [PersonalLoanSettlementAndRebateController::class, 'rebate_approval'])->name('pl_settlement_and_rebate.pl_rebate_approval');
            Route::get('settlement_and_rebate/get_by_facility_code', [PersonalLoanSettlementAndRebateController::class, 'get_by_facility_code'])->name('pl_settlement_and_rebate.get_by_facility_code');
            Route::post('/settlement_and_rebate/rebate_approved', [PersonalLoanSettlementAndRebateController::class, 'rebate_approved'])->name('pl_settlement_and_rebate.rebate_approved');
            Route::resource('pl_settlement_and_rebate', PersonalLoanSettlementAndRebateController::class)->names('personal_loan.pl_settlement_and_rebate');

            //approvals
            Route::post('personal_loan_approve_bm', [PersonalLoanFacilityApprovalController::class, 'approve_bm'])->name('personal_loan.personal_loan_approve_bm');
            Route::get('personal_loan_view_bm_approve', [PersonalLoanFacilityApprovalController::class, 'bmApprovalView'])->name('personal_loan.personal_loan_view_bm_approve');
            Route::post('personal_loan_approve_call_center', [PersonalLoanFacilityApprovalController::class, 'approve_call_center'])->name('personal_loan.personal_loan_approve_call_center');
            Route::get('personal_loan_call_center', [PersonalLoanFacilityApprovalController::class, 'call_center'])->name('personal_loan.personal_loan_call_center');
            Route::post('personal_loan_verifications', [PersonalLoanFacilityApprovalController::class, 'approve_verification'])->name('personal_loan.personal_loan_verifications');
            Route::resource('personal_loan_approvals', PersonalLoanFacilityApprovalController::class)->names('personal_loan.personal_loan_approvals');

            Route::post('facility_writeoff_approve', [PersonalLoanFacilityApprovalController::class, 'facility_writeoff_approve'])->name('personal_loan.personal_loan_facility_writeoff_approve');
            Route::get('view_facility_writeoff_approve', [PersonalLoanFacilityApprovalController::class, 'facilityWriteOffApprovalView'])->name('personal_loan.personal_loan_view_facility_writeoff_approve');
            Route::post('loan_active', [PersonalLoanFacilityApprovalController::class, 'loan_active'])->name('personal_loan.personal_loan_loan_active');
            Route::get('personal_loan_view_loan_active', [PersonalLoanFacilityApprovalController::class, 'loanActiveView'])->name('personal_loan.personal_loan_view_loan_active');
            Route::post('personal_loan_approve_hoo', [PersonalLoanFacilityApprovalController::class, 'approve_hoo'])->name('personal_loan.personal_loan_approve_hoo');
            Route::get('personal_loan_view_hoo_approve', [PersonalLoanFacilityApprovalController::class, 'hooApprovalView'])->name('personal_loan.personal_loan_view_hoo_approve');
            Route::post('personal_loan_approve_pm', [PersonalLoanFacilityApprovalController::class, 'approve_pm'])->name('personal_loan.personal_loan_approve_pm');
            Route::get('personal_loan_view_pm_approve', [PersonalLoanFacilityApprovalController::class, 'pmApprovalView'])->name('personal_loan.personal_loan_view_pm_approve');
            Route::post('personal_loan_approve_rm', [PersonalLoanFacilityApprovalController::class, 'approve_rm'])->name('personal_loan.personal_loan_approve_rm');
            Route::get('personal_loan_view_rm_approve', [PersonalLoanFacilityApprovalController::class, 'rmApprovalView'])->name('personal_loan.personal_loan_view_rm_approve');
            Route::get('pl_default_write_off_approval', [PersonalLoanDefaultWriteOffController::class, 'pl_default_write_off_approval'])->name('personal_loan.pl_default_write_off_approval');
            Route::post('pl_default_write_off_approved', [PersonalLoanDefaultWriteOffController::class, 'pl_default_write_off_approved'])->name('personal_loan.pl_default_write_off_approved');

            //finance -> data sheet
            Route::get('get_pl_bank_details', [PersonalLoanDataSheetController::class, 'get_pl_bank_details'])->name('personal_loan.bank_detail');
            Route::resource('pl_data_sheet', PersonalLoanDataSheetController::class)->names('personal_loan.pl_data_sheet');

            //reports
            Route::get('/reports/pl_ladger_card', [PersonalLoanReportController::class, 'pl_ladger_card'])->name('personal_loan.pl_ladger_card');
            Route::get('/reports/pl_customer_report', [PersonalLoanReportController::class, 'pl_customer_report'])->name('personal_loan.pl_customer_report');
            Route::get('/reports/pl_customer_familiy_details_report', [PersonalLoanReportController::class, 'pl_customer_familiy_details_report'])->name('personal_loan.pl_customer_familiy_details_report');
            Route::get('/reports/pl_facility_details_report', [PersonalLoanReportController::class, 'pl_facility_details_report'])->name('personal_loan.pl_facility_details_report');
            Route::get('/reports/pl_guarantor_details_report', [PersonalLoanReportController::class, 'pl_guarantor_details_report'])->name('personal_loan.pl_guarantor_details_report');
            Route::get('/reports/pl_facility_charges_report', [PersonalLoanReportController::class, 'pl_facility_charges_report'])->name('personal_loan.pl_facility_charges_report');
            Route::get('/reports/pl_installment_report', [PersonalLoanReportController::class, 'pl_installment_report'])->name('personal_loan.pl_installment_report');
            Route::get('/reports/pl_areas_details', [PersonalLoanReportController::class, 'pl_areas_details'])->name('personal_loan.pl_areas_details');
            Route::get('/reports/pl_portfolio_details', [PersonalLoanReportController::class, 'pl_portfolio_details'])->name('personal_loan.pl_portfolio_details');
            Route::get('/reports/installment_schedule/{id}', [PersonalLoanReportController::class, 'installment_schedule'])->name('personal_loan.installment_schedule');
            //cashier -> facility_charges
            Route::resource('pl_facility_charges', PersonalLoanFacilityChargeController::class)->names('personal_loan.pl_facility_charges');

            //cashier -> re_payment
            Route::resource('pl_re_payment', PersonalLoanPaymentController::class)->names('personal_loan.pl_re_payment');
            Route::get('get_customer_by_facility_code', [PersonalLoanPaymentController::class, 'get_customer_by_facility_code'])->name('personal_loan.get_customer_by_facility_code');
            Route::resource('pl_default_wirte_off', PersonalLoanDefaultWriteOffController::class)->names('personal_loan.pl_default_wirte_off');
            Route::resource('pl_credit_debit_note', PersonalLoanCreditDebitNoteController::class)->names('personal_loan.pl_credit_debit_note');

            //admin - day-end
            Route::resource('pl_day_end', PersonalLoanDayEndController::class)->names('personal_loan.pl_day_end');

            Route::get('/personal-loan-reschedule-view', [PersonalLoanReSheduleController::class, 'reschedule_approval_view'])->name('personal_loan.pl_reschedule_approval_view');
            Route::post('/personal-loan-reschedule-reject', [PersonalLoanReSheduleController::class, 'reschedule_reject'])->name('personal_loan.pl_reschedule_reject');
            Route::post('/personal-loan-reschedule-approve', [PersonalLoanReSheduleController::class, 'reschedule_approved'])->name('personal_loan.pl_reschedule_approved');
            Route::get('/pl_get_re_schedule_data', [PersonalLoanReSheduleController::class, 'pl_get_re_shedule_data'])->name('personal_loan.pl_get_re_shedule_data');
            Route::resource('pl_loan_re_schedule', PersonalLoanReSheduleController::class)->names('personal_loan.pl_loan_re_shedule');

            // Route::get('pl_installment_schedule', [PersonalLoanFacilityDetailsController::class, 'pl_installment_schedule'])->name('personal_loan.pl_installment_schedule');
            Route::get('get_route_by_fdos/{id}', [PersonalLoanFdoController::class, 'get_route_by_fdos']);
            Route::get('get_route_by_fdo/{id}', [PersonalLoanFdoController::class, 'get_route_by_fdo']);
            Route::get('/reports/get_facility_codes', [PersonalLoanReportController::class, 'get_facility_codes'])->name('group_loan.get_facility_codes');
            Route::get('/reports/pl_penalty_income_collection', [PersonalLoanReportController::class, 'pl_penalty_income_collection'])->name('personal_loan.pl_penalty_income_collection');
            Route::get('/reports/pl_par_report',[PersonalLoanReportController::class,'pl_par_report'])->name('personal_loan.pl_par_report');
            Route::get('/reports/personal_loan_par_genarate', [PersonalLoanReportController::class, 'personal_loan_par_genarate'])->name('personal_loan.personal_loan_par_genarate');
            Route::get('/reports/pl_facility_fdo', [PersonalLoanReportController::class, 'pl_facility_fdo'])->name('personal_loan.pl_facility_fdo');
            Route::get('/reports/personal_loan_par_export', [PersonalLoanReportController::class, 'personal_loan_par_export'])->name('personal_loan.personal_loan_par_export');


            Route::get('pl_payment_cancel_approval', [PersonalLoanPaymentCancelController::class, 'pl_payment_cancel_approval'])->name('personal_loan.pl_payment_cancel_approval');
            Route::post('pl_payment_cancel_approved', [PersonalLoanPaymentCancelController::class, 'pl_payment_cancel_approved'])->name('personal_loan.pl_payment_cancel_approved');
            Route::post('pl_payment_cancel_reject', [PersonalLoanPaymentCancelController::class, 'pl_payment_cancel_reject'])->name('personal_loan.pl_payment_cancel_reject');
            Route::resource('pl_payment_cancel', PersonalLoanPaymentCancelController::class)->names('personal_loan.pl_payment_cancel');
            Route::get('pl_customer_follow_up_data', [PersonalLoanCustomerFollowUpController::class, 'pl_customer_follow_up_data'])->name('personal_loan.pl_customer_follow_up_data');
            Route::resource('pl_customer_follow_up', PersonalLoanCustomerFollowUpController::class)->names('personal_loan.pl_customer_follow_up');

        });
    });
});
