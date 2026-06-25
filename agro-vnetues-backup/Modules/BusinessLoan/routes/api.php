<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\BusinessLoan\app\Http\Controllers\Api\LoanController;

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
//     Route::get('businessloan', fn (Request $request) => $request->user())->name('businessloan');
// });

Route::group(['prefix' => 'v1'], function () {
    Route::group(['prefix' => 'business-loan', 'middleware' => 'auth:sanctum'], function () {
        Route::group(['prefix' => 'loans'], function () {
            Route::get('/', [LoanController::class, 'index']);
            Route::post('/payments', [LoanController::class, 'addPosPayments']);
        });

        Route::group(['prefix' => 'collection'], function () {
            Route::get('/summary', [LoanController::class, 'collectionSummary']);
        });
    });
});
