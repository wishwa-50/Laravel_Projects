<?php

use Illuminate\Support\Facades\Route;
use Modules\Leasings\app\Http\Controllers\DashboardController;
use Modules\Leasings\app\Http\Controllers\LeasingDayEndController;
use Modules\Leasings\app\Http\Controllers\LeasingReportController;
use Modules\Leasings\app\Http\Controllers\LeasingHasFDOsController;
use Modules\Leasings\app\Http\Controllers\LeasingPaymentController;
use Modules\Leasings\app\Http\Controllers\LeasingProductController;
use Modules\Leasings\app\Http\Controllers\LeasingCRUpdateController;
use Modules\Leasings\app\Http\Controllers\LeasingWriteOffController;
use Modules\Leasings\app\Http\Controllers\LeasingDataSheetController;
use Modules\Leasings\app\Http\Controllers\LeasingRescheduleController;
use Modules\Leasings\app\Http\Controllers\LeasingPDCSecurityController;
use Modules\Leasings\app\Http\Controllers\LeasingSkipDueDateController;
use Modules\Leasings\app\Http\Controllers\LeasingChequeDefineController;
use Modules\Leasings\app\Http\Controllers\LeasingFamilyDetailController;
use Modules\Leasings\app\Http\Controllers\LeasingChargesCancelController;
use Modules\Leasings\app\Http\Controllers\LeasingPaymentCancelController;
use Modules\Leasings\app\Http\Controllers\LeasingVehicleDetailController;
use Modules\Leasings\app\Http\Controllers\LeasingFacilityCancelController;
use Modules\Leasings\app\Http\Controllers\LeasingFacilityChargeController;
use Modules\Leasings\app\Http\Controllers\LeasingFacilityDetailController;
use Modules\Leasings\app\Http\Controllers\LeasingSupplierDetailController;
use Modules\Leasings\app\Http\Controllers\LeasingCreditDebitNoteController;
use Modules\Leasings\app\Http\Controllers\LeasingDefaultWriteOffController;
use Modules\Leasings\app\Http\Controllers\LeasingYardHasFacilityController;
use Modules\Leasings\app\Http\Controllers\LeasingCreditEvaluationController;
use Modules\Leasings\app\Http\Controllers\LeasingCustomerFollowUpController;
use Modules\Leasings\app\Http\Controllers\LeasingFacilityApprovalController;
use Modules\Leasings\app\Http\Controllers\LeasingIntroducerDetailController;
use Modules\Leasings\app\Http\Controllers\LeasingSettlementAndRebateController;
use Modules\Leasings\app\Http\Controllers\LeasingFacilityHasGuarantorController;
use Modules\Leasings\app\Http\Controllers\LeasingFacilitySingleFacilityActiveController;
use Modules\Leasings\app\Http\Controllers\LeasingInsurancePremiumController;
use Modules\Leasings\app\Http\Controllers\LeasingPOPrintController;
use Modules\Leasings\app\Http\Controllers\LeasingReminderLetterController;
use Modules\Leasings\app\Http\Controllers\LeasingArrearsFollowUpController;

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
    Route::middleware(['check.day.end.leasing'])->group(function () {
        Route::prefix('leasing')->group(callback: function () {
            //Leasing Reminder Letter
            Route::get('letter_inactive_view', [LeasingReminderLetterController::class, 'letter_inactive_view'])->name('leasing.leasing_letter_inactive_view');
            Route::post('letter_inactive', [LeasingReminderLetterController::class, 'letter_inactive'])->name('leasing.leasing_letter_inactive');
            Route::get('/print-reminder/{id}', [LeasingReminderLetterController::class, 'printReminder']);
            Route::resource('reminder-letters', LeasingReminderLetterController::class)->names('leasing.leasing_reminder_letters');

            //Leasing Po Print
            Route::get('/print-PO/{id}', [LeasingPOPrintController::class, 'printPO']);
            Route::resource('leasing-po-print', LeasingPOPrintController::class)->names('leasing.leasing_po_print');

            //Leasing Facility Single ACtive
            Route::resource('single-facility-active', LeasingFacilitySingleFacilityActiveController::class)->names('leasing.single_facility_active');

            //Leasing Document
            Route::get('insurance-premium-details', [LeasingInsurancePremiumController::class, 'get_vehicle_details'])->name('leasing.insurance_premium.get_vehicle_details');
            Route::resource('insurance-premium', LeasingInsurancePremiumController::class)->names('leasing.insurance_premium');

            //Reject Approval
            Route::post('reject-verifications', [LeasingFacilityApprovalController::class, 'reject_verification'])->name('leasing.reject_verifications');
            Route::post('reject-call-center', [LeasingFacilityApprovalController::class, 'reject_call_center'])->name('leasing.reject_call_center');
            Route::post('reject-bm', [LeasingFacilityApprovalController::class, 'reject_bm'])->name('leasing.reject_bm');
            Route::post('reject-pm', [LeasingFacilityApprovalController::class, 'reject_pm'])->name('leasing.reject_pm');
            Route::post('reject-rm', [LeasingFacilityApprovalController::class, 'reject_rm'])->name('leasing.reject_rm');
            Route::post('reject-hoo', [LeasingFacilityApprovalController::class, 'reject_hoo'])->name('leasing.reject_hoo');
            Route::post('reject-write-off',[LeasingFacilityApprovalController::class, 'facility_writeoff_reject'])->name('leasing.facility_writeoff_reject');
            Route::post('reject-rebate', [LeasingSettlementAndRebateController::class, 'rebate_rejected'])->name('leasing.rebate_reject');

            //reports
            Route::post('/due_report-export-csv', [LeasingReportController::class, 'dueReportExportCSV']);
            Route::post('/leasing-cbsl-export-csv', [LeasingReportController::class, 'cbslExportCSV']);
            Route::get('/reports/report', [LeasingReportController::class, 'report'])->name('leasing.leasing_cbsl_report');
            Route::post('/reports/CBSL-report', [LeasingReportController::class, 'cbsl_report'])->name('leasing.cbsl_report');
            Route::get('/reports/due-report', [LeasingReportController::class, 'due_report'])->name('leasing.leasing_due_report');
            Route::get('/reports/recovery-breakup', [LeasingReportController::class, 'recovery_breakup_report'])->name('leasing.leasing_recovery_breakup_report');


            Route::get('/check_mobile_no', [LeasingFamilyDetailController::class, 'check_mobile_no'])->name('leasing.check_mobile_no');

            Route::get('/find-exist-bank_acc', [LeasingFacilityDetailController::class, 'find_exist_bank_acc'])->name('leasing.find_exist_bank_acc');
            Route::get('/facility_details/get_transactions', [LeasingFacilityChargeController::class, 'get_transactions'])->name('leasing.get_transactions');
            Route::resource('hp-dashboard', DashboardController::class)->names('leasing.leasing_dashboard');


            //Reschedule Facilities
            Route::get('/leasing-reschedule-view', [LeasingRescheduleController::class, 'reschedule_approval_view'])->name('leasing.leasing_reschedule_approval_view');
            Route::post('/leasing-reschedule-reject', [LeasingRescheduleController::class, 'reschedule_reject'])->name('leasing.leasing_reschedule_reject');
            Route::post('/leasing-reschedule-approve', [LeasingRescheduleController::class, 'reschedule_approved'])->name('leasing.leasing_reschedule_approved');
            Route::get('/hp_get_re_schedule_data', [LeasingRescheduleController::class, 'hp_get_re_schedule_data'])->name('leasing.leasing_get_re_schedule_data');
            Route::resource('hp_loan_re_schedule', LeasingRescheduleController::class)->names('leasing.leasing_re_schedule');

            //Leasing - Facility Cancel
            Route::post('/facility_cancel_approved', [LeasingFacilityCancelController::class, 'facility_cancel_approved'])->name('leasing.leasing_facility_cancel_approved');
            Route::post('/facility_cancel_reject', [LeasingFacilityCancelController::class, 'facility_cancel_reject'])->name('leasing.leasing_facility_cancel_reject');
            Route::resource('facility_cancel', LeasingFacilityCancelController::class)->names('leasing.leasing_facility_cancel');

            //Leasing - Reports
            Route::get('/reports/get_facility_codes', [LeasingReportController::class, 'get_facility_codes'])->name('leasing.get_facility_codes');
            Route::get('/reports/leasing-portfolio-details', [LeasingReportController::class, 'leasing_portfolio_details'])->name('leasing.leasing_portfolio_details');
            Route::get('/reports/leasing_areas_details', [LeasingReportController::class, 'leasing_areas_details'])->name('leasing.leasing_areas_details');
            Route::get('/reports/leasing-installment-report', [LeasingReportController::class, 'leasing_installment_report'])->name('leasing.leasing_installment_report');
            Route::get('/reports/leasing-ledger-card-report', [LeasingReportController::class, 'leasing_ledger_card'])->name('leasing.leasing_ledger_card');
            Route::get('/reports/leasing-facility-charges-report', [LeasingReportController::class, 'leasing_facility_charges_report'])->name('leasing.leasing_facility_charges_report');
            Route::get('/reports/leasing-facility-details-report', [LeasingReportController::class, 'leasing_facility_details_report'])->name('leasing.leasing_facility_details_report');
            Route::get('/reports/leasing-guarantor-details-report', [LeasingReportController::class, 'leasing_guarantor_details_report'])->name('leasing.leasing_guarantor_details_report');
            Route::get('/reports/leasing-customer-family-details-report', [LeasingReportController::class, 'leasing_customer_family_details_report'])->name('leasing.leasing_customer_family_details_report');
            Route::get('/reports/leasing-customer-report', [LeasingReportController::class, 'leasing_customer_report'])->name('leasing.leasing_customer_report');
            Route::get('/reports/installment_schedule/{id}', [LeasingReportController::class, 'installment_schedule'])->name('leasing.installment_schedule');
            Route::get('/reports/leasing_penalty_income_collection', [LeasingReportController::class, 'leasing_penalty_income_collection'])->name('leasing.leasing_penalty_income_collection');
            Route::get('/reports/leasing_par_report', [LeasingReportController::class, 'leasing_par_report'])->name('leasing.leasing_par_report');
            Route::get('/reports/leasing_loan_par_genarate', [LeasingReportController::class, 'leasing_loan_par_genarate'])->name('leasing.leasing_loan_par_genarate');
            Route::get('/reports/leasing_loan_par_export', [LeasingReportController::class, 'leasing_loan_par_export'])->name('leasing.leasing_loan_par_export');

            //Operation - Payment
            Route::get('payment_customer_details', [LeasingPaymentController::class, 'get_customer_by_facility_code'])->name('leasing.payment_customer_details');
            Route::resource('leasing-payments', LeasingPaymentController::class)->names('leasing.leasing-payments');

            //Charges Cancel
            Route::post('/facility_charges_cancel_approved', [LeasingChargesCancelController::class, 'facility_charges_cancel_approved'])->name('leasing.leasing_facility_charges_cancel_approved');
            Route::post('/facility_charges_cancel_reject', [LeasingChargesCancelController::class, 'facility_charges_cancel_reject'])->name('leasing.leasing_facility_charges_cancel_reject');
            Route::get('/facility_charges_cancel_list', [LeasingChargesCancelController::class, 'facility_charges_cancel_list'])->name('leasing.leasing_facility_charges_cancel_list');
            Route::resource('facility_charges_cancel', LeasingChargesCancelController::class)->names('leasing.leasing_facility_charges_cancel');

            // Payment Cancel
            Route::get('loan_payment_cancel_approval', [LeasingPaymentCancelController::class, 'loan_payment_cancel_approval'])->name('leasing.leasing_loan_payment_cancel_approval');
            Route::post('loan_payment_cancel_approved', [LeasingPaymentCancelController::class, 'loan_payment_cancel_approved'])->name('leasing.leasing_loan_payment_cancel_approved');
            Route::post('hp_payment_cancel_reject', [LeasingPaymentCancelController::class, 'hp_payment_cancel_reject'])->name('leasing.hp_payment_cancel_reject');
            Route::resource('loan_payment_cancel', LeasingPaymentCancelController::class)->names('leasing.leasing_loan_payment_cancel');

            //Operation - Write Off
            Route::resource('write_off', LeasingWriteOffController::class)->names('leasing.leasing_write_off');
            //Operation -Credit-Debit
            Route::resource('leasing-credit-debit-note', LeasingCreditDebitNoteController::class)->names('leasing.leasing_credit_debit_note');

            //Operation - Default Write Off
            Route::get('leasing-default-write-off-approval', [LeasingDefaultWriteOffController::class, 'leasing_default_write_off_approval'])->name('leasing.leasing_default_write_off_approval');
            Route::post('leasing-default-write-off-approved', [LeasingDefaultWriteOffController::class, 'leasing_default_write_off_approved'])->name('leasing.leasing_default_write_off_approved');
            Route::get('get_customer_by_facility_code', [LeasingDefaultWriteOffController::class, 'get_customer_by_facility_code'])->name('leasing.get_customer_by_facility_code');
            Route::resource('leasing-default-write-off', LeasingDefaultWriteOffController::class)->names('leasing.leasing_default_write_off');

            //Operation - Settlement
            Route::get('/settlement_and_rebate/bl_rebate_approval', [LeasingSettlementAndRebateController::class, 'rebate_approval'])->name('leasing.leasing_settlement_rebate_approval');
            Route::get('settlement_and_rebate/get_by_facility_code', [LeasingSettlementAndRebateController::class, 'get_by_facility_code'])->name('leasing.get_by_facility_code');
            Route::post('/settlement_and_rebate/rebate_approved', [LeasingSettlementAndRebateController::class, 'rebate_approved'])->name('leasing.rebate_approved');
            Route::resource('leasing-settlement-rebate', LeasingSettlementAndRebateController::class)->names('leasing.leasing_settlement');

            //Operation - Skip Due Date
            Route::get('/skip_due_date/getFacilityDetailsByFacilityCode', [LeasingSkipDueDateController::class, 'getFacilityDetailsByFacilityCode'])->name('leasing.getFacilityDetailsByFacilityCode');
            Route::resource('leasing-skip-due-date', LeasingSkipDueDateController::class)->names('leasing.leasing_skip_due_date');

            //Operation - CR Update
            Route::get('leasing-get-cr-book_print', [LeasingCRUpdateController::class, 'cr_book_print'])->name('leasing-get-cr-book-print');
            Route::get('leasing-get-cr-book-print', [LeasingCRUpdateController::class, 'cr_book_print_view'])->name('leasing.leasing_cr_book_print');
            Route::get('leasing-get-vehicle-details', [LeasingCRUpdateController::class, 'get_customer_details'])->name('leasing.get_vehicle_details');
            Route::resource('leasing-cr-update', LeasingCRUpdateController::class)->names('leasing.leasing_cr_update');

            //Operation - Cheque Define
            Route::get('leasing-bank-details', [LeasingChequeDefineController::class, 'getBanks'])->name('leasing.getBank');
            Route::get('leasing-get-customer', [LeasingChequeDefineController::class, 'getCustomer'])->name('leasing.getCustomer');
            Route::resource('leasing-cheque-define', LeasingChequeDefineController::class)->names('leasing.leasing_cheque_define');

            //Operation - change-FDO
            Route::get('get-facility-fdo', [LeasingHasFDOsController::class, 'get_facility_fdo'])->name('leasing.get_facility_fdo');

            Route::get('/get_facility_wise_fdos', [LeasingHasFDOsController::class,'get_facility_wise_fdos'])->name('leasing.get_facility_wise_fdos');
            Route::resource('change-fdo', LeasingHasFDOsController::class)->names('leasing.leasing_change_fdo');

            //Operation - Yard Process
            Route::resource('yard-process', LeasingYardHasFacilityController::class)->names('leasing.yard_process');
            Route::get('yard-process-get-details-by-facility', [LeasingYardHasFacilityController::class, 'getDetailsByFacility'])->name('leasing.yard_process_get_details_by_facility');
            Route::get('yard-process-get-details', [LeasingYardHasFacilityController::class, 'getDetails'])->name('leasing.yard_process_get_details');
            Route::get('yard-process-get-auction-companies', [LeasingYardHasFacilityController::class, 'getAuctionCompanies'])->name('leasing.yard_process_get_auction_companies');
            Route::get('yard-process-get-auction-company-detail', [LeasingYardHasFacilityController::class, 'getAuctionCompanyDetail'])->name('leasing.yard_process_get_auction_company_detail');
            Route::get('yard-process-checklist-generate', [LeasingYardHasFacilityController::class, 'generateChecklist'])->name('leasing.yard_process_generate_checklist');

            //charges
            Route::resource('leasing-facility-charges', LeasingFacilityChargeController::class)->names('leasing.leasing_facility_charges');

            //product
            Route::resource('leasing-product', LeasingProductController::class)->names('leasing.leasing_product');

            //application - PDC Security
            Route::get('get-customer-name', [LeasingPDCSecurityController::class, 'get_customer_detail_name'])->name('leasing.get_customer_detail_name');
            Route::resource('pdc-security', LeasingPDCSecurityController::class)->names('leasing.leasing_pdc_security');

            //Data Sheet
            Route::get('get-account-no', [LeasingDataSheetController::class, 'getBankDetails'])->name('leasing.get_account_no');
            Route::resource('leasing_data_sheet', LeasingDataSheetController::class)->names('leasing.leasing_data_sheet');

            //Approvals
            Route::post('facility_write-off_approve', [LeasingFacilityApprovalController::class, 'facility_writeoff_approve'])->name('leasing.leasing_facility_write-off_approve');
            Route::get('view_facility_write-off_approve', [LeasingFacilityApprovalController::class, 'facilityWriteOffApprovalView'])->name('leasing.leasing_view_facility_write-off_approve');
            Route::post('loan_active', [LeasingFacilityApprovalController::class, 'loan_active'])->name('leasing.leasing_loan_active');
            Route::get('view_loan_active', [LeasingFacilityApprovalController::class, 'loanActiveView'])->name('leasing.leasing_view_loan_active');
            Route::post('hoo_approve', [LeasingFacilityApprovalController::class, 'approve_hoo'])->name('leasing.leasing_approve_hoo');
            Route::get('view_hoo_approve', [LeasingFacilityApprovalController::class, 'hooApprovalView'])->name('leasing.leasing_view_hoo_approve');
            Route::post('pm_approve', [LeasingFacilityApprovalController::class, 'approve_pm'])->name('leasing.leasing_approve_pm');
            Route::post('rm_approve', [LeasingFacilityApprovalController::class, 'approve_rm'])->name('leasing.leasing_approve_rm');
            Route::get('view_pm_approve', [LeasingFacilityApprovalController::class, 'pmApprovalView'])->name('leasing.leasing_view_pm_approve');
            Route::get('view_rm_approve', [LeasingFacilityApprovalController::class, 'rmApprovalView'])->name('leasing.leasing_view_rm_approve');
            Route::post('bm_approve', [LeasingFacilityApprovalController::class, 'approve_bm'])->name('leasing.leasing_approve_bm');
            Route::get('view_bm_approve', [LeasingFacilityApprovalController::class, 'bmApprovalView'])->name('leasing.leasing_view_bm_approve');
            Route::post('call_center_approve', [LeasingFacilityApprovalController::class, 'approve_call_center'])->name('leasing.leasing_approve_call_center');
            Route::get('call_center', [LeasingFacilityApprovalController::class, 'call_center'])->name('leasing.leasing_call_center');
            Route::post('verifications', [LeasingFacilityApprovalController::class, 'approve_verification'])->name('leasing.leasing_verifications');
            Route::resource('approvals', LeasingFacilityApprovalController::class)->names('leasing.leasing_approvals');

            // yard process approvals
            Route::post('yard_settlement_approve', [LeasingFacilityApprovalController::class, 'yardSettlementApprove'])->name('leasing.leasing_approve_yard_settlement');
            Route::get('view_yard_settlement_approve', [LeasingFacilityApprovalController::class, 'yardSettlementApprovalView'])->name('leasing.leasing_view_yard_settlement_approve');

            Route::post('yard_transfer_approve', [LeasingFacilityApprovalController::class, 'yardTransferApprove'])->name('leasing.leasing_approve_yard_transfer');
            Route::get('view_yard_transfer_approve', [LeasingFacilityApprovalController::class, 'yardTransferApprovalView'])->name('leasing.leasing_view_yard_transfer_approve');

            Route::post('yard_auction_approve', [LeasingFacilityApprovalController::class, 'yardAuctionApprove'])->name('leasing.leasing_approve_yard_auction');
            Route::get('view_yard_auction_approve', [LeasingFacilityApprovalController::class, 'yardAuctionApprovalView'])->name('leasing.leasing_view_yard_auction_approve');

            //application - facility
            Route::get('loan-installment', [LeasingFacilityDetailController::class, 'loan_installment'])->name('leasing.loan_installment');
            Route::get('get-periods-rate', [LeasingFacilityDetailController::class, 'get_product_periods_rate'])->name('leasing.get_product_periods_rate');
            Route::get('get-customer', [LeasingFacilityDetailController::class, 'get_customer_detail_for_facility'])->name('leasing.get_customer_detail_for_facility');
            Route::get('get-loan-periods', [LeasingFacilityDetailController::class, 'get_product_periods'])->name('leasing.loan_periods');
            Route::get('get-loan-officers', [LeasingFacilityDetailController::class, 'get_loan_officers'])->name('leasing.loan_officers');
            Route::get('get-hp-charges', [LeasingFacilityDetailController::class, 'get_charges'])->name('leasing.get_charges');
            Route::resource('facility-details', LeasingFacilityDetailController::class)->names('leasing.leasing_facility_details');

            //application - guarantors
            Route::get('customer-code', [LeasingFacilityHasGuarantorController::class, 'get_customer_code'])->name('leasing.get_customer_code');
            Route::resource('guarantor-details', LeasingFacilityHasGuarantorController::class)->names('leasing.leasing_guarantor_details');
            Route::get('get-details', [LeasingFacilityHasGuarantorController::class, 'get_master_data'])->name('leasing.leasing_guarantor_details.get_master_data');

            //application - family details
            Route::get('get-customers', [LeasingFamilyDetailController::class, 'get_customers'])->name('leasing.get_customers');
            Route::get('check_customer_family_details', [LeasingFamilyDetailController::class, 'check_customer_family_details'])->name(' leasing.check_customer_family_details');
            Route::resource('family_details', LeasingFamilyDetailController::class)->names('leasing.leasing_customer_family_details');

            //application - credit evaluation
            Route::get('get_customer_details', [LeasingCreditEvaluationController::class, 'get_customer_details'])->name('leasing.get_customer_details');
            Route::resource('credit_evaluation', LeasingCreditEvaluationController::class)->names('leasing.leasing_credit_evaluation');

            //application - Supplier details
            Route::resource('supplier_detail', LeasingSupplierDetailController::class)->names('leasing.leasing_supplier_details');
            Route::get('supplier_detail_get_rno', [LeasingSupplierDetailController::class, 'get_rno'])->name('leasing.leasing_supplier_details.get_rno');

            //application - vehicle details
            Route::resource('vehicle_detail', LeasingVehicleDetailController::class)->names('leasing.leasing_vehicle_details');
            Route::get('vehicle_detail_get_customer_code', [LeasingVehicleDetailController::class, 'get_customer_code'])->name('leasing.leasing_vehicle_details.get_customer_code');
            Route::get('vehicle_detail_get_models', [LeasingVehicleDetailController::class, 'get_models'])->name('leasing.leasing_vehicle_details.get_models');
            Route::get('vehicle_detail_get_makes', [LeasingVehicleDetailController::class, 'get_makes'])->name('leasing.leasing_vehicle_details.get_makes');

            //application - introducer details
            Route::resource('introducer_detail', LeasingIntroducerDetailController::class)->names('leasing.leasing_introducer_details');
            Route::get('introducer_get_facility_code', [LeasingIntroducerDetailController::class, 'get_facility_code'])->name('leasing.leasing_introducer_details.get_introducer_code');
            Route::resource('le_day_end', LeasingDayEndController::class)->names('leasing.le_day_end');
            Route::get('leasings_customer_follow_up_data', [LeasingCustomerFollowUpController::class, 'leasings_customer_follow_up_data'])->name('leasing.leasings_customer_follow_up_data');
            Route::resource('leasing_customer_follow_up', LeasingCustomerFollowUpController::class)->names('leasing.leasing_customer_follow_up');

            Route::resource('leasing_arrears_follow_up', LeasingArrearsFollowUpController::class)->names('leasing.leasing_arrears_follow_up');
            Route::get('get-active-fdos', [LeasingArrearsFollowUpController::class, 'getActiveFDOs'])->name('leasing.getActiveFDOs');
            Route::get('leasing_arrears_follow_up_data', [LeasingArrearsFollowUpController::class, 'leasing_arrears_follow_up_data'])->name('leasing.leasing_arrears_follow_up_data');
        });
    });
});
