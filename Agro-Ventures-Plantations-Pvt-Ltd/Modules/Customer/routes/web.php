<?php

use Illuminate\Support\Facades\Route;
use Modules\Customer\app\Http\Controllers\CustomerController;
use Modules\Customer\app\Http\Controllers\CustomerFullDetailsController;
use Modules\Customer\app\Http\Controllers\CustomerInquiryController;
use Modules\Customer\app\Http\Controllers\CustomerMembershipController;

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
    Route::prefix('customer')->group(function () {
        //change ststus route
        Route::post('/change-status/{id}', [CustomerController::class, 'changeStatus'])->name('customer.changeStatus');

        Route::get('get-customers-view',[CustomerController::class,'get_customer_for_view'])->name('customer.get_customer_for_view');
        Route::post('/get_dob', [CustomerController::class, 'nic'])->name('customer.get_dob');
        Route::get('get-admin', [CustomerController::class, 'get_admin'])->name('customer.get_admin');
        Route::get('/get_name_withi_initial', [CustomerController::class, 'get_name_withi_initial']);
        Route::get('/family_details', [CustomerController::class, 'family_details'])->name('customer.family_details');
        Route::get('customers/getCustomer', [CustomerController::class, 'getCustomer'])->name('customer.customers.getCustomer');
        Route::get('/get_province', [CustomerController::class, 'get_province']);
        Route::get('/get_districts', [CustomerController::class, 'get_districts']);
        Route::get('/get_cities', [CustomerController::class, 'get_cities']);
        Route::get('/get_gnds', [CustomerController::class, 'get_gnds']);
        Route::resource('customers', CustomerController::class)->names('customer.customers');
        Route::resource('membership', CustomerMembershipController::class)->names('customer.membership');
        Route::get('/get_group_loans_by_customer/{id}', [CustomerFullDetailsController::class, 'get_group_loans_by_customer'])->name('get_group_loans_by_customer');
        Route::get('/get_busness_loans_by_customer/{id}', [CustomerFullDetailsController::class, 'get_busness_loans_by_customer'])->name('get_busness_loans_by_customer');
        Route::get('/get_personal_loans_by_customer/{id}', [CustomerFullDetailsController::class, 'get_personal_loans_by_customer'])->name('get_personal_loans_by_customer');
        Route::get('/get_lesing_loans_by_customer/{id}', [CustomerFullDetailsController::class, 'get_lesing_loans_by_customer'])->name('get_lesing_loans_by_customer');
        Route::get('/get_customers_all', [CustomerFullDetailsController::class, 'get_customers_all']);
        Route::get('/get_customers_product_counts/{id}', [CustomerFullDetailsController::class, 'get_customers_product_counts']);
        Route::resource('all_product_details', CustomerFullDetailsController::class)->names('customer.all_product_details');
        Route::get('/get_inquiry_master_data', [CustomerInquiryController::class, 'get_inquiry_master_data']);
        Route::get('/get_center_by_branch/{id}', [CustomerInquiryController::class, 'get_center_by_branch']);
        Route::post('/inquiry/approve', [CustomerInquiryController::class, 'approve'])->name('inquiry.approve');
        Route::post('/inquiry/reject', [CustomerInquiryController::class, 'reject'])->name('inquiry.reject');
        Route::get('/inquiry/get_inquiry_data', [CustomerInquiryController::class, 'get_inquiry_data'])->name('inquiry.get_inquiry_data');
        Route::get('/inquiry/customers', [CustomerInquiryController::class, 'customers'])->name('inquiry.customers');
        Route::get('/inquiry/get_customer_by_nic/{nic}', [CustomerInquiryController::class,'get_customer_by_nic']);
        Route::get('/inquiry/inquiry_deails', [CustomerInquiryController::class,'get_inquiry_deails'])->name('inquiry.inquiry_deails');
        Route::get('/inquiry/inquiry_reject', [CustomerInquiryController::class,'inquiry_reject'])->name('inquiry.inquiry_reject');
        Route::resource('inquiries',CustomerInquiryController::class)->names('customer.inquiries');
    });
});
