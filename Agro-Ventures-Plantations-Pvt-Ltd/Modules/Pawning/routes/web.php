<?php

use Illuminate\Support\Facades\Route;
use Modules\Pawning\app\Http\Controllers\LoanApprovalController;
use Modules\Pawning\app\Http\Controllers\LoanCancelController;
use Modules\Pawning\app\Http\Controllers\LoanChashOutController;
use Modules\Pawning\app\Http\Controllers\LoanController;
use Modules\Pawning\app\Http\Controllers\LoanPartPaymentController;
use Modules\Pawning\app\Http\Controllers\LoanPaymentCancelController;
use Modules\Pawning\app\Http\Controllers\LoanPaymentController;
use Modules\Pawning\app\Http\Controllers\LoanPaymentDiscountController;
use Modules\Pawning\app\Http\Controllers\PawningController;
use Modules\Pawning\app\Http\Controllers\PawningPaymentDiscountController;
use Modules\Pawning\app\Http\Controllers\PawningTicketPrintController;
use Modules\Pawning\app\Http\Controllers\ProductController;
use Modules\Pawning\app\Http\Controllers\ReportController;
use Modules\Pawning\app\Http\Controllers\ScreenController;
use Modules\Pawning\app\Http\Controllers\TempLoanRequestController;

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

Route::group([], function () {
    Route::prefix('pawning')->group(function () {
        Route::get('/get_product_data/{id}', [ProductController::class, 'get_product_data']);
        Route::get('/products/get_period/{id}', [ProductController::class, 'get_period']);
        Route::get('/products/get_interest_rates', [ProductController::class, 'get_interest_rates']);
        Route::get('/products/get_categories/{id}', [ProductController::class, 'get_categories']);
        Route::get('/products/get_sub_categories/{id}', [ProductController::class, 'get_sub_categories']);
        Route::get('/products/get_actual_ct_of_gold/{id}', [ProductController::class, 'get_actual_ct_of_gold']);
        Route::get('/products/temp_loan_request/load', [ProductController::class, 'get_actual_ct_of_gold']);
        Route::get('/temp_loan_request/load/{id}', [TempLoanRequestController::class, 'index']);
        Route::get('/customers/get_customer', [LoanController::class, 'get_customer']);
        Route::get('/payments/get_payment_details', [LoanPaymentController::class, 'get_payment_details']);
        Route::get('/temp_loan_request/change_period', [TempLoanRequestController::class, 'change_period']);
        Route::get('/enhance_loan_request/load', [LoanController::class, 'enhance_loan_request']);
        Route::post('/loan/enhance_article/{id}', [LoanController::class, 'enhance_article']);
        Route::post('/loan/enhance_article_reverse/{id}', [LoanController::class, 'enhance_article_reverse']);
        Route::get('/enhance_loan_request/change_period', [LoanController::class, 'enhance_change_period']);
        Route::post('/loan/enhance/store', [LoanController::class, 'enhance_store'])->name('loans.enhance.store');
        Route::resource('/pawning_product', ProductController::class)->names('pawning.pawning_product');
        Route::get('/get_customers_all', [LoanController::class, 'get_customers_all']);

        Route::get('/pawninig_loans/pawninig_loan_create', [LoanController::class, 'create'])->name('pawning.pawninig_loans.pawninig_loan_create');
        Route::resource('/pawninig_loans', LoanController::class)->names('pawning.pawninig_loans');
        Route::resource('/temp_loan_request', TempLoanRequestController::class)->names('pawning.temp_loan_request');
        Route::post('/loans_approval_reject', [LoanApprovalController::class, 'loans_approval_reject'])->name('pawning.loans_approval_reject');
        Route::post('/loans/cancel_approve', [LoanCancelController::class, 'cancel_approve'])->name('pawning.loan_cancel_approve');
        Route::resource('/loan_approval', LoanApprovalController::class)->names('pawning.loan_approval');
        Route::resource('/pawning_loan_cash_out', LoanChashOutController::class)->names('pawning.pawning_loan_cash_out');
        Route::resource('/loan_payment', LoanPaymentController::class)->names('pawning.loan_payment');
        Route::resource('/loan_part_payment', LoanPartPaymentController::class)->names('pawning.loan_part_payment');
        Route::post('/pawning_approve_payment_cancel', [LoanPaymentCancelController::class, 'pawning_approve_payment_cancel'])->name('pawning.pawning_approve_payment_cancel');
        Route::get('/payment_cancel_approvel', [LoanPaymentCancelController::class, 'payment_cancel_approvel'])->name('pawning.payment_cancel_approvel');
        Route::resource('/loan_payment_cancel', LoanPaymentCancelController::class)->names('pawning.pawning_payment_cancel');
        Route::get('/pawning_payment/wave_off_approvel', [PawningPaymentDiscountController::class, 'wave_off_approvel'])->name('pawning.wave_off_approvel');
        Route::post('/pawning_payment/wave_off_approved', [PawningPaymentDiscountController::class, 'wave_off_approved'])->name('pawning.wave_off_approved');
        Route::resource('/pawning_payment_discount', PawningPaymentDiscountController::class)->names('pawning.pawning_payment_discount');
        Route::get('/pawning_get_loan_cancel_list', [LoanCancelController::class, 'pawning_get_loan_cancel_list'])->name('pawning.pawning_get_loan_cancel_list');
        Route::resource('/pawning_loan_cancel', LoanCancelController::class)->names('pawning.pawning_loan_cancel');
        Route::get('/follow_ups', [ScreenController::class, 'follow_ups'])->name('pawning.follow_ups');
        Route::get('/enhancement', [ScreenController::class, 'enhancement'])->name('pawning.enhancement');
        Route::get('/receipt_print', [ScreenController::class, 'receipt_print'])->name('pawning.receipt_print');
        Route::get('/reminder_letters', [ScreenController::class, 'reminder_letters'])->name('pawning.reminder_letters');
        Route::get('/customers', [ScreenController::class, 'customers'])->name('pawning.customers');
        Route::get('/loans', [ScreenController::class, 'loans'])->name('pawning.loans');
        Route::get('/loan_charges', [ScreenController::class, 'loan_charges'])->name('pawning.loan_charges');

        Route::get('/daily_summary', [ScreenController::class, 'daily_summary'])->name('pawning.daily_summary');
        Route::get('/customer_fulldetails', [ScreenController::class, 'customer_fulldetails'])->name('pawning.customer_fulldetails');
        Route::get('/article_registers', [ScreenController::class, 'article_registers'])->name('pawning.article_registers');
        Route::get('/redemption', [ScreenController::class, 'redemption'])->name('pawning.redemption');
        Route::get('/daily_receipt', [ScreenController::class, 'daily_receipt'])->name('pawning.daily_receipt');
        Route::get('/receipt_cancel', [ScreenController::class, 'receipt_cancel'])->name('pawning.receipt_cancel');
        Route::get('/ticket_cancel', [ScreenController::class, 'ticket_cancel'])->name('pawning.ticket_cancel');
        Route::get('/portfolio', [ScreenController::class, 'portfolio'])->name('pawning.portfolio');
        Route::get('/customerlist', [ReportController::class, 'customerlist'])->name('pawning.pawning_customerlist');
        Route::get('/ticket_print/without_layout/{id}', [PawningTicketPrintController::class, 'without_layout']);
        Route::get('/ticket_print/with_layout/{id}', [PawningTicketPrintController::class, 'with_layout']);
        Route::resource('/ticket_print', PawningTicketPrintController::class)->names('pawning.ticket_print');
    });
    Route::prefix('reports')->group(function () {
        Route::get('/pawning_loan_details', [ReportController::class, 'loanDetailsReport'])->name('pawning.pawning_loan_details');
        Route::get('/pawning_customer_details', [ReportController::class, 'customerDetails'])->name('pawning.pawning_customer_details');
        Route::get('/pawning_receipt_summary', [ReportController::class, 'receiptSummay'])->name('pawning.pawning_receipt_summary');
        Route::get('/pawning_daily_summary', [ReportController::class, 'dailySummay'])->name('pawning.pawning_daily_summary');
        Route::get('/pawning_monthly_summary', [ReportController::class, 'monthlySummay'])->name('pawning.pawning_monthly_summary');
        Route::get('/pawning_fulldetails', [ReportController::class, 'fulldetails'])->name('pawning.pawning_fulldetails');
        Route::get('/search_receipt_details', [ReportController::class, 'search_receipt_details'])->name('pawning.reports.search_receipt_details');
        Route::get('/pawning_article_register', [ReportController::class, 'article_register'])->name('pawning.pawning_article_register');
        Route::get('/redemption_report', [ReportController::class, 'redemption_report'])->name('pawning.reports.redemption_report');
        Route::get('/daily_receipt', [ReportController::class, 'daily_receipt'])->name('pawning.reports.daily_receipt');
        Route::get('/daily_settlement_report', [ReportController::class, 'daily_settlement_report'])->name('pawning.reports.daily_settlement_report');
        Route::get('/pawning_receiptCancellation', [ReportController::class, 'receiptCancellation'])->name('pawning.pawning_receiptCancellation');
        Route::get('/pawning_ticketCancellation', [ReportController::class, 'ticketCancellation'])->name('pawning.pawning_ticketCancellation');
        Route::get('/pawning_portfolio', [ReportController::class, 'portfolio_report'])->name('pawning.pawning_portfolio');
        Route::get('/pawning_follow_ups', [ReportController::class, 'follow_ups'])->name('pawning.reports.pawning_follow_ups');
        Route::post('/follow_up_save', [ReportController::class, 'follow_up_save'])->name('pawning.reports.follow_up_save');
        Route::get('/search_follow_up_details', [ReportController::class, 'search_follow_up_details'])->name('pawning.reports.search_follow_up_details');
        Route::get('/credit_debit_note', [ReportController::class, 'credit_debit_note'])->name('pawning.reports.credit_debit_note');
        Route::get('/customer_list', [ReportController::class, 'credit_debicustomer_listt_note'])->name('pawning.reports.customer_list');
    });
});
