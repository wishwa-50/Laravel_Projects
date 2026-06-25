<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\GroupLoan\app\Http\Controllers\Api\LoanController;
use Modules\GroupLoan\app\Http\Controllers\Api\SavingAccountController;

/*
    |--------------------------------------------------------------------------
    | API Routes
    |--------------------------------------------------------------------------
    |
    | Here is where you can register API routes for your application. These
    | routes are loaded by the RouteServiceProvider within a group which
    | is assigned the "api" middleware group. Enjoy building your API!
    |
*/

// Route::middleware(['auth:sanctum'])->prefix('v1')->name('api.')->group(function () {
//     Route::get('grouploan', fn(Request $request) => $request->user())->name('grouploan');
// });

Route::group(['prefix' => 'v1'], function () {
    Route::group(['prefix' => 'group-loan', 'middleware' => 'auth:sanctum'], function () {
        Route::group(['prefix' => 'loans'], function () {
            Route::get('/', [LoanController::class, 'index']);
            Route::post('/payments', [LoanController::class, 'addPosPayments']);
        });

        Route::group(['prefix' => 'collection'], function () {
            Route::get('/summary', [LoanController::class, 'collectionSummary']);
        });
        Route::group(['prefix' => 'savings'], function () {
            Route::get('/get-saving-accounts/{customer_id}', [SavingAccountController::class, 'getSavingAccountsByCustomer']);
            Route::get('/get-saving-account-data/{account_id}', [SavingAccountController::class, 'getSavingAccountData']);
            Route::post('/store-saving-deposit', [SavingAccountController::class, 'storeSavingDeposit']);
            Route::post('/store-saving-withdrawal', [SavingAccountController::class, 'storeSavingWithdrawal']);
            Route::get('/get-saving-account-transaction', [SavingAccountController::class, 'getSavingAccoutTransaction']);
        });
    });
});
