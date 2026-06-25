<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Admin\app\Http\Controllers\UserDetailsController;
use Modules\Hr\app\Http\Controllers\VacancyController;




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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::group(['prefix' => 'v1'], function () {
    Route::group(['prefix' => 'auth'], function () {
        Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);
    });

    Route::group(['prefix' => 'account', 'middleware' => 'auth:sanctum'], function () {
        Route::get('/', [\App\Http\Controllers\Api\AuthController::class, 'account']);
    });
});

Route::post('/external-auth', [LoginController::class, 'externalAuth']);
Route::post('/auth-user-details', [LoginController::class, 'authUserDetails']);

Route::get('vacancies', [VacancyController::class, 'vacancies'])->name('vacancies');
