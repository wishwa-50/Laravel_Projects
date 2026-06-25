<?php

use Illuminate\Support\Facades\Route;
use Modules\Hr\app\Http\Controllers\HrController;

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

Route::prefix('hr')->group(function () {
    Route::resource('hr', HrController::class)->names('hr');
    Route::get('redirect-to-hr', [HrController::class, 'redirectToHr'])->name('redirectToHr');
});
