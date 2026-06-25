<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\{AuthController, LoanDisbursementController, SavingTransactionController, CustomerPaymentApiController};

Route::post('/login', [AuthController::class, 'apiLogin']);
Route::get('/loans/for-disbursement', [LoanDisbursementController::class, 'forDisbursement']);
Route::post('/loans/disburse-callback', [LoanDisbursementController::class, 'disburseCallback']);
// Account Center Callbacks
Route::post('/customer/create-from-approval', [\App\Http\Controllers\CustomerController::class, 'createFromApproval']);
Route::post('/universal-approval/callback', [\App\Http\Controllers\UniversalApprovalController::class, 'handleCallback']);
Route::post('/route/create-from-approval', [\App\Http\Controllers\RouteController::class, 'createFromApproval']);
Route::post('/route/update-from-approval', [\App\Http\Controllers\RouteController::class, 'updateFromApproval']);
Route::post('/customer/customer-updated-after-approval', [\App\Http\Controllers\CustomerController::class, 'customerUpdatedAfterApproval']);
Route::post('/microfinance/savings/transaction', [SavingTransactionController::class, 'store']);
Route::post('/payments/by-user-date', [CustomerPaymentApiController::class, 'getPaymentsByUserAndDate']);

Route::get('/customer/{id}/full-data', [\App\Http\Controllers\API\CustomersController::class, 'fullData']);
Route::get('/customer/{id}/active-profile', [\App\Http\Controllers\API\CustomersController::class, 'activeProfile']);
Route::get('/loan/{id}/view-loan-np', [\App\Http\Controllers\CustomerLoanController::class, 'loanViewNp']);