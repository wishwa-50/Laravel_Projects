<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\app\Http\Controllers\AdminGSController;
use Modules\Admin\app\Http\Controllers\AllocateAmountForChargesController;
use Modules\Admin\app\Http\Controllers\ApprovalLimitsController;
use Modules\Admin\app\Http\Controllers\ArticleConditionController;
use Modules\Admin\app\Http\Controllers\AuctionCompanyController;
use Modules\Admin\app\Http\Controllers\AuditLogController;
use Modules\Admin\app\Http\Controllers\BankAccountController;
use Modules\Admin\app\Http\Controllers\BankBranchController;
use Modules\Admin\app\Http\Controllers\BankController;
use Modules\Admin\app\Http\Controllers\BranchController;
use Modules\Admin\app\Http\Controllers\BusinessCategoriesController;
use Modules\Admin\app\Http\Controllers\BusinessSubCategoriesController;
use Modules\Admin\app\Http\Controllers\BusinessSubCategoryCategoryController;
use Modules\Admin\app\Http\Controllers\CashierController;
use Modules\Admin\app\Http\Controllers\CashierDelimitationController;
use Modules\Admin\app\Http\Controllers\CashInBankController;
use Modules\Admin\app\Http\Controllers\CashRegisterController;
use Modules\Admin\app\Http\Controllers\ChequeBankController;
use Modules\Admin\app\Http\Controllers\ChequeBookRegistryController;
use Modules\Admin\app\Http\Controllers\ChequeRemovalController;
use Modules\Admin\app\Http\Controllers\CitiesController;
use Modules\Admin\app\Http\Controllers\CompulsorySavingIntrestController;
use Modules\Admin\app\Http\Controllers\CreateUserRoleController;
use Modules\Admin\app\Http\Controllers\DepartmentController;
use Modules\Admin\app\Http\Controllers\DesignationController;
use Modules\Admin\app\Http\Controllers\DistrictController;
use Modules\Admin\app\Http\Controllers\EducationController;
use Modules\Admin\app\Http\Controllers\FinanceNoteController;
use Modules\Admin\app\Http\Controllers\FinanceReportDetailController;
use Modules\Admin\app\Http\Controllers\GoldPriceController;
use Modules\Admin\app\Http\Controllers\HolidayCalenderController;
use Modules\Admin\app\Http\Controllers\InsuranceCompanyController;
use Modules\Admin\app\Http\Controllers\LoanChargesTypeController;
use Modules\Admin\app\Http\Controllers\LoanPeriodsController;
use Modules\Admin\app\Http\Controllers\LoanTrialCalculationController;
use Modules\Admin\app\Http\Controllers\PawningCategoryController;
use Modules\Admin\app\Http\Controllers\PawningKTController;
use Modules\Admin\app\Http\Controllers\PawningSubCategoryController;
use Modules\Admin\app\Http\Controllers\PawningTypesController;
use Modules\Admin\app\Http\Controllers\ProvinceController;
use Modules\Admin\app\Http\Controllers\RelationshipController;
use Modules\Admin\app\Http\Controllers\RouteController;
use Modules\Admin\app\Http\Controllers\SectorController;
use Modules\Admin\app\Http\Controllers\SeizerController;
use Modules\Admin\app\Http\Controllers\TitlesController;
use Modules\Admin\app\Http\Controllers\TodayGoldPriceController;
use Modules\Admin\app\Http\Controllers\UserDetailsController;
use Modules\Admin\app\Http\Controllers\VehicleMakeController;
use Modules\Admin\app\Http\Controllers\VehicleModelController;
use Modules\Admin\app\Http\Controllers\VehicleTypeController;
use Modules\Admin\app\Http\Controllers\VehicleValuationCompaniesController;
use Modules\Admin\app\Http\Controllers\VehicleYardController;
use Modules\Admin\app\Http\Controllers\VillagesController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanCenterController;
use Modules\GroupLoan\app\Http\Controllers\GroupLoanDayEndController;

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
//Route::get('/', function () {
//    return view('admin::index');
//});

Route::group(['middleware' => 'auth'], function () {
    Route::prefix('admin')->group(function () {
        Route::get('/get_centers', [GroupLoanCenterController::class, 'get_centers']);
        Route::get('/get_branches', [BranchController::class, 'get_branches']);
        Route::prefix('common')->group(function () {
            Route::resource('gsd', AdminGSController::class)->names('admin.common.gs');
            Route::resource('departments', DepartmentController::class)->names('admin.departments');
            Route::resource('designations', DesignationController::class)->names('admin.designations');

            Route::resource('relationships', RelationshipController::class)->names('admin.relationships');

            Route::resource('education', EducationController::class)->names('admin.education');

            Route::resource('business_sub_categories', BusinessSubCategoriesController::class)->names('admin.business_sub_categories');

            Route::get('/get_business_sub_category/{id}', [SectorController::class, 'getSubSector']);
            Route::resource('sector', SectorController::class)->names('admin.sector');

            Route::resource('business_categories', BusinessCategoriesController::class)->names('admin.business_categories');

            Route::resource('title', TitlesController::class)->names('admin.title');

            Route::get('branches/getVillagesByCities/{id}', [BranchController::class, 'getVillagesByCities']);
            Route::get('branches/getOtherBranches/{id}', [BranchController::class, 'getOtherBranches']);
            Route::get('branches/getOtherBranchesNotInBranchWiseGlAccount/{id}', [BranchController::class, 'getOtherBranchesNotInBranchWiseGlAccount']);
            Route::resource('branches', BranchController::class)->names('admin.branches');

            Route::resource('province', ProvinceController::class)->names('admin.common.province');
            Route::post('province/{province}', [ProvinceController::class, 'update']);

            Route::resource('district', DistrictController::class)->names('admin.common.district');
            Route::post('district/{district}', [DistrictController::class, 'update']);
            Route::get('districts/getDistrictsByProvince/{id}', [DistrictController::class, 'getDistrictsByProvince']);

            Route::get('city/getBranches/{id}', [CitiesController::class, 'getBranches'])->name('admin.common.getBranches');
            Route::resource('cities', CitiesController::class)->names('admin.common.cities');
            Route::post('cities/{cities}', [CitiesController::class, 'update']);
            Route::get('cities/getCitiesByDistrict/{id}', [CitiesController::class, 'getCitiesByDistrict']);

            Route::resource('villages', VillagesController::class)->names('admin.common.villages');
            Route::post('villages/{villages}', [VillagesController::class, 'update']);
            Route::get('villages/getVillagesByCities/{id}', [VillagesController::class, 'getVillagesByCities']);

            Route::resource('user_roles', CreateUserRoleController::class)->names('admin.common.user_roles');
            Route::post('update-branch', [UserDetailsController::class, 'auth_user_branch'])->name('update.auth_branch');
            Route::resource('users', UserDetailsController::class)->names('admin.users');
            Route::get('cashier/assign', [CashierController::class, 'assign_users'])->name('cashier.assign');
            Route::get('cashier/getCashierByBranch/{id}', [CashierController::class, 'getCashierByBranch']);
            Route::get('cashier/getCashierCloseBalance/{id}', [CashierController::class, 'getCashierCloseBalance']);
            Route::get('cashier/top-up', [CashierController::class, 'cashierTopUp'])->name('admin.cashier.top-up');
            Route::get('cashier/getCashierActiveUsers/{id}', [CashierController::class, 'getCashierActiveUsers']);
            Route::post('cashier/transaction_store', [CashierController::class, 'transaction_store'])->name('admin.cashier.transaction_store');

            Route::resource('/cashier', CashierController::class)->names('admin.cashier');
        });

        Route::prefix('loan')->group(function () {
            Route::resource('loan_approval_limit', ApprovalLimitsController::class)->names('admin.loan_approval_limit');
            Route::resource('loan_charges_types', LoanChargesTypeController::class)->names('admin.loan_charges_types');
            Route::resource('loan_period', LoanPeriodsController::class)->names('admin.loan_period');
            Route::resource('holiday_calendar', HolidayCalenderController::class)->names('admin.holiday_calendar');
        });

        Route::resource('allocate_amount_for_charges', AllocateAmountForChargesController::class)->names('admin.allocate_amount_for_charges');
        Route::post('allocate_amount_for_charges/{allocate_amount_for_charges}', [AllocateAmountForChargesController::class, 'update']);

        Route::resource('cheque_reactive', ChequeRemovalController::class)->names('admin.cheque_reactive');
        Route::post('cheque_reactive/{cheque_reactive}', [ChequeRemovalController::class, 'update']);


        Route::resource('vehicle_valuation_companies', VehicleValuationCompaniesController::class)->names('admin.vehicle_valuation_companies');
        Route::post('vehicle_valuation_companies/{vehicle_valuation_companies}', [VehicleValuationCompaniesController::class, 'update']);

        Route::resource('auction_company', AuctionCompanyController::class)->names('admin.auction_company');

        Route::resource('vehicle_yards', VehicleYardController::class)->names('admin.vehicle_yards');

        Route::resource('seizers', SeizerController::class)->names('admin.seizers');
        Route::post('seizers/{seizers}', [SeizerController::class, 'update']);

        Route::resource('insurance_companies', InsuranceCompanyController::class)->names('admin.insurance_companies');
        Route::post('insurance_companies/{insurance_companies}', [InsuranceCompanyController::class, 'update']);

        Route::resource('vehicle_model', VehicleModelController::class)->names('admin.vehicle_model');
        Route::post('vehicle_model/{vehicle_model}', [VehicleModelController::class, 'update']);
        Route::get('get_make/{id}', [VehicleModelController::class, 'get_make_from_type'])->name('admin.leasing.get_make');

        Route::resource('vehicle_make', VehicleMakeController::class)->names('admin.vehicle_make');
        Route::post('vehicle_make/{vehicle_make}', [VehicleMakeController::class, 'update']);

        Route::resource('vehicle_type', VehicleTypeController::class)->names('admin.vehicle_type');
        Route::post('vehicle_type/{vehicle_type}', [VehicleTypeController::class, 'update']);

        Route::resource('today_gold_prices', TodayGoldPriceController::class)->names('admin.today_gold_prices');
        Route::post('today_gold_prices/{today_gold_prices}', [TodayGoldPriceController::class, 'update']);

        Route::resource('gold_prices', GoldPriceController::class)->names('admin.gold_prices');
        Route::post('gold_prices/{gold_prices}', [GoldPriceController::class, 'update']);

        Route::resource('article_condition', ArticleConditionController::class)->names('admin.article_condition');
        Route::post('article_condition/{article_condition}', [ArticleConditionController::class, 'update']);

        Route::resource('pawning_kts', PawningKTController::class)->names('admin.pawning_kts');

        Route::resource('pawning_sub_category', PawningSubCategoryController::class)->names('admin.pawning_sub_category');
        Route::post('pawning_sub_category/{pawning_sub_category}', [PawningSubCategoryController::class, 'update']);

        Route::resource('pawning_category', PawningCategoryController::class)->names('admin.pawning_category');
        Route::post('pawning_category/{pawning_category}', [PawningCategoryController::class, 'update']);

        Route::resource('pawning_types', PawningTypesController::class)->names('admin.pawning_types');
        Route::post('pawning_types/{pawning_types}', [PawningTypesController::class, 'update']);

        Route::resource('cheque_book_register', ChequeBookRegistryController::class)->names('admin.cheque_book_register');
        Route::get('/get_start_cheque_no', [ChequeBookRegistryController::class, 'get_start_cheque_no'])->name('admin.get_start_cheque_no');
        Route::post('cheque_book_register/{cheque_book_register}', [ChequeBookRegistryController::class, 'update']);
        Route::post('cheque_book_register/cheque/cancel', [ChequeBookRegistryController::class, 'cheque_cancel'])->name('admin.cheque_book_register.cheque_cancel');
        Route::get('get_cheque_no/{bank_account_id}', [ChequeBookRegistryController::class, 'get_cheque_no'])->name('admin.get_cheque_no');


        Route::resource('bank_accounts', BankAccountController::class)->names('admin.bank_accounts');
        Route::get('bank_accounts/getBankBranchesByBank/{id}', [BankAccountController::class, 'getBankBranchesByBank']);
        Route::get('bank_accounts/getActiveBankBranchesByBank/{id}', [BankAccountController::class, 'getActiveBankBranchesByBank']);
        Route::get('bank_accounts/getBankBranchCodeByBankBranch/{id}', [BankAccountController::class, 'getBankBranchCodeByBankBranch']);
        Route::get('bank_accounts/getBankAccountsByBank/{id}', [BankAccountController::class, 'getBankAccountsByBank']);
        Route::get('bank_accounts/getBankAccountsByBank2/{id}', [BankAccountController::class, 'getBankAccountsByBank2']);
        Route::get('bank_accounts/getBankAccountsByBankBranch/{id}', [BankAccountController::class, 'getBankAccountsByBankBranch']);
        Route::get('bank_accounts/getBankBalance/{id}', [BankAccountController::class, 'getBankBalance']);
        Route::get('bank_accounts/getGlAccount/{id}', [BankAccountController::class, 'getGlAccount']);
        Route::post('bank_accounts/getBankBalanceToDate', [BankAccountController::class, 'getBankBalanceToDate'])->name('admin.bank_accounts.getBankBalanceToDate');

        Route::resource('bank_branch', BankBranchController::class)->names('admin.bank_branch');
        Route::resource('bank', BankController::class)->names('admin.bank');
        Route::resource('cash_registers', CashRegisterController::class)->names('cashier.cash_registers');
        Route::get('get_all_collection_data', [CashierDelimitationController::class, 'get_all_collection_data']);
        Route::resource('cashier_delimitations', CashierDelimitationController::class)->names('cashier.cashier_delimitations');
        Route::resource('/cashier/cash_in_bank', CashInBankController::class)->names('cashier.cash_in_bank');
        Route::resource('/cashier/Cheques_bank', ChequeBankController::class)->names('cashier.Cheques_bank');
        Route::get('/loan_installment_schedule', [LoanTrialCalculationController::class, 'loan_installment_schedule']);
        Route::get('/leasing_installment', [LoanTrialCalculationController::class, 'leasing_installment']);
        Route::get('/get_product_details', [LoanTrialCalculationController::class, 'get_product_details']);
        Route::get('/get_product_period_details', [LoanTrialCalculationController::class, 'get_product_period_details']);


        Route::resource('/admin/loan_trial_calculation', LoanTrialCalculationController::class)->names('admin.loan_trial_calculation');

        Route::get('/compulsory_saving_interest', [CompulsorySavingIntrestController::class, 'compulsory_saving_interest']);
        Route::resource('/activity_log', AuditLogController::class)->names('admin.activity_log');

        Route::resource('/compulsory_interest', CompulsorySavingIntrestController::class)->names('admin.compulsory_interest');

        Route::resource('/notes', FinanceNoteController::class)->names('admin.notes');

        Route::resource('report_details', FinanceReportDetailController::class)->names('admin.report_details');
    });
});
