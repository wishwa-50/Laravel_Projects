<?php

use App\Enums\BankAccountType;
use App\Enums\ComissionMethods;
use App\Enums\PaymentMethods;
use App\Enums\PaymentTypes;
use App\Enums\Relationships;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BranchController;
use App\Http\Controllers\Api\V1\CashierController;
use App\Http\Controllers\Api\V1\CashierDelimitationController;
use App\Http\Controllers\Api\V1\CashInBankController;
use App\Http\Controllers\Api\V1\CashRegisterController;
use App\Http\Controllers\Api\V1\ChargeController;
use App\Http\Controllers\Api\V1\ChequeBankController;
use App\Http\Controllers\Api\V1\CollectionController;
use App\Http\Controllers\Api\V1\CommissionRateController;
use App\Http\Controllers\Api\V1\CommissionReportController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\PlantController;
use App\Http\Controllers\Api\V1\PlantPlanController;
use App\Http\Controllers\Api\V1\PlantStateController;
use App\Http\Controllers\Api\V1\PolicyController;
use App\Http\Controllers\Api\V1\ProposalController;
use App\Http\Controllers\Api\V1\SalesPersonController;
use App\Http\Controllers\Api\V1\SalesPersonHasHierarchyController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\CityController;
use App\Http\Controllers\Api\V1\DistrictController;
use App\Http\Controllers\Api\V1\ProvinceController;
use App\Http\Controllers\Api\V1\VillageController;
use App\Http\Controllers\Api\V1\RoleController;
use App\Http\Controllers\Api\V1\BankController;
use App\Http\Controllers\Api\V1\BankBranchController;
use App\Http\Controllers\Api\V1\BankAccountController;
use App\Http\Controllers\Api\V1\GnDivisionController;
use App\Models\BranchManager;
use App\Enums\Titles;
use App\Models\Hierarchy;
use App\Models\PlantBulk;
use App\Models\PlantPlan;
use App\Models\PlantType;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//HRM
use App\Http\Controllers\Api\V1\HRM\AppliedCandidateController;
use App\Http\Controllers\Api\V1\HRM\AttendanceController;
use App\Http\Controllers\Api\V1\HRM\CategoryController;
use App\Http\Controllers\Api\V1\HRM\CommisionTypeController;
use App\Http\Controllers\Api\V1\HRM\CommissionForPeriodController;
use App\Http\Controllers\Api\V1\HRM\CommonController;
use App\Http\Controllers\Api\V1\HRM\EmployeeAddressController;
use App\Http\Controllers\Api\V1\HRM\EmployeeBankAccountController;
use App\Http\Controllers\Api\V1\HRM\EmployeeController;
use App\Http\Controllers\Api\V1\HRM\EmployeeDocumentController;
use App\Http\Controllers\Api\V1\HRM\EmployeeEducationController;
use App\Http\Controllers\Api\V1\HRM\EmployeeEmergencyPersonController;
use App\Http\Controllers\Api\V1\HRM\EmployeeExperienceController;
use App\Http\Controllers\Api\V1\HRM\EmployeeFacilitateController;
use App\Http\Controllers\Api\V1\HRM\EmployeeFacilityController;
use App\Http\Controllers\Api\V1\HRM\EmployeeSalaryAdditionController;
use App\Http\Controllers\Api\V1\HRM\EmployeeSalaryController;
use App\Http\Controllers\Api\V1\HRM\EmployeeSalaryDeductionController;
use App\Http\Controllers\Api\V1\HRM\EventTypeController;
use App\Http\Controllers\Api\V1\HRM\GradeController;
use App\Http\Controllers\Api\V1\HRM\HolidayCalendarController;
use App\Http\Controllers\Api\V1\HRM\HrController;
use App\Http\Controllers\Api\V1\HRM\InterviewController;
use App\Http\Controllers\Api\V1\HRM\LeaveAllocationController;
use App\Http\Controllers\Api\V1\HRM\LeaveApplicationController;
use App\Http\Controllers\Api\V1\HRM\LeaveTypeController;
use App\Http\Controllers\Api\V1\HRM\LifeCycleEventController;
use App\Http\Controllers\Api\V1\HRM\NoticeController;
use App\Http\Controllers\Api\V1\HRM\QuestionnaireController;
use App\Http\Controllers\Api\V1\HRM\ReportController;
use App\Http\Controllers\Api\V1\HRM\RescheduledInterviewController;
use App\Http\Controllers\Api\V1\HRM\SalaryAdditionController;
use App\Http\Controllers\Api\V1\HRM\SalaryChangeForPeriodController;
use App\Http\Controllers\Api\V1\HRM\SalaryController;
use App\Http\Controllers\Api\V1\HRM\SalaryTypeController;
use App\Http\Controllers\Api\V1\HRM\SettingController;
use App\Http\Controllers\Api\V1\HRM\ShiftController;
use App\Http\Controllers\Api\V1\HRM\VacancyController;


Route::post('login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {

    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', function (Request $request) {
        return $request->user();
    });

    //single sign-on SSO to finance
    Route::get('get_sso_link', [AuthController::class, 'generateSSOToken']);

    //single sign-on SSO to HRM

    //get routes
    Route::get('/branch_managers', function () {
        return BranchManager::all(); });
    Route::get('/permissions', function () {
        return Permission::all(); });
    Route::get('/positions', function () {
        return Hierarchy::all(); });
    Route::get('/bank_account_types', function () {
        return response()->json(['bank_account_types' => BankAccountType::options()]); });
    Route::get('/titles', function () {
        return response()->json(['titles' => Titles::options()]); });
    Route::get('/payment_types', function () {
        return response()->json(['payment_types' => PaymentTypes::options()]); });
    Route::get('/relationships', function () {
        return response()->json(['relationships' => Relationships::options()]); });
    Route::get('/comission_methods', function () {
        return response()->json(['comission_methods' => ComissionMethods::options()]); });
    Route::get('/payment_methods', function () {
        return response()->json(['payment_methods' => PaymentMethods::options()]); });
    Route::get('users/get_status', [UserController::class, 'get_status']);
    Route::get('sales_persons/branchwise/{id}', [SalesPersonController::class, 'get_sales_person_branchwise']);
    Route::get('sales_persons/sales_codewise/{id}', [SalesPersonController::class, 'get_sales_person_codewise']);
    Route::get('persons_hierarchies/orderwise/{id}', [SalesPersonHasHierarchyController::class, 'get_persons_hierarchies_orderwise']);
    Route::get('persons_hierarchies/branchwise/{id}', [SalesPersonHasHierarchyController::class, 'get_persons_hierarchies_branchwise']);
    Route::get('/plant_types', function () {
        return PlantType::all(); });
    Route::get('/plant_bulks', function () {
        return PlantBulk::all(); });
    Route::get('plants/owned', [PlantController::class, 'owned_trees']);
    Route::get('plants/not_owned', [PlantController::class, 'not_owned_trees']);
    Route::get('plants/plant_owner/{id}', [PlantController::class, 'get_plant_owner']);
    Route::get('plants/plants_by_owner/{id}', [PlantController::class, 'get_plants_by_owner']);
    Route::get('commission_reports/proposalwise/{id}', [CommissionReportController::class, 'get_commissions_proposalwise']);
    Route::get('commission_reports/sales_personwise/{id}', [CommissionReportController::class, 'get_commissions_salespersonwise']);
    Route::get('commission_rate/commission_types', [CommissionRateController::class, 'get_commissions_types']);
    Route::get('commission_rate/rates_by_commission_types/{id}', [CommissionRateController::class, 'get_rates_by_commissions_types']);
    Route::get('collections/reports', [CollectionController::class, 'getCollectionsSummary']);
    Route::get('collections/reports_byuser/{id}', [CollectionController::class, 'getCollections_by_user']);
    Route::get('cashiers/get_gls', [CashierController::class, 'get_gls']);
    Route::get('cashiers/get_cashier_topups', [CashierController::class, 'get_cashier_topup']);
    Route::get('cashiers/get_active_users/{id}', [CashierController::class, 'get_cashier_active_users']);
    Route::get('cashiers/delete_cashier/{id}', [CashierController::class, 'delete_cashier']);
    Route::get('policies/get_120_completed_policies', [PolicyController::class, 'get_120_completed_policies']);
    Route::get('charges/get_pending', [ChargeController::class, 'get_pending']);
    Route::get('charges/get_payments', [ChargeController::class, 'get_payments']);
    Route::get('cashier/status', [CashierController::class, 'check_status']);
    Route::get('cashier/get_cash_in_hand', [CashierController::class, 'get_cash_in_hand']);
    Route::get('cashier/get_cheque_in_hand', [CashierController::class, 'get_cheque_in_hand']);
    Route::get('cashier_delimitation/get_date', [CashierDelimitationController::class, 'get_date']);
    Route::get('cashier_delimitation/get_collection_data', [CashierDelimitationController::class, 'get_all_collection_data']);
    Route::get('cheque_bank/get_cheques', [ChequeBankController::class, 'get_cheques']);


    //resource routes
    Route::apiResource('users', UserController::class)->except(['destroy']);
    //approve/reject users
        Route::post('users/approve/{id}', [UserController::class, 'approve_user']);
        Route::post('users/reject/{id}', [UserController::class, 'reject_user']);
        Route::post('users/delete_user/{id}', [UserController::class, 'delete_user']);

    Route::apiResource('sales_persons', SalesPersonController::class)->except(['destroy']);
    //approve/reject sales persons
        Route::post('sales_persons/approve/{id}', [SalesPersonController::class, 'approve_sales_person']);
        Route::post('sales_persons/reject/{id}', [SalesPersonController::class, 'reject_sales_person']);
        Route::post('sales_persons/delete_sales_person/{id}', [SalesPersonController::class, 'delete_sales_person']);

    Route::apiResource('roles', RoleController::class)->except(['destroy']);
        Route::post('roles/delete_role/{id}', [RoleController::class, 'delete_role']);

    Route::apiResource('branches', BranchController::class)->except(['destroy']);
        Route::post('branches/delete_branch/{id}', [BranchController::class, 'delete_branch']);

    Route::apiResource('banks', BankController::class)->except(['destroy']);
        Route::post('banks/delete_bank/{id}', [BankController::class, 'delete_bank']);

    Route::apiResource('plant_plans', PlantPlanController::class)->except(['destroy']);

    Route::apiResource('bankbranches', BankBranchController::class)->except(['destroy']);
        Route::post('bankbranches/delete_bankbranch/{id}', [BankBranchController::class, 'delete_bankbranch']);

    Route::apiResource('bankaccounts', BankAccountController::class)->except(['destroy']);
    Route::apiResource('provinces', ProvinceController::class)->except(['destroy']);
    Route::apiResource('districts', DistrictController::class)->except(['destroy']);
    Route::get('districts/get_by_province/{id}', [DistrictController::class, 'get_by_province']);
    Route::apiResource('cities', CityController::class)->except(['destroy']);
    Route::get('cities/get_by_district/{id}', [CityController::class, 'get_by_district']);
    Route::apiResource('grama_niladhari_devisions', GnDivisionController::class)->except(['destroy']);
    Route::apiResource('hierarchies', SalesPersonHasHierarchyController::class)->except(['destroy']);
    Route::apiResource('plant_states', PlantStateController::class)->except(['destroy']);
    Route::apiResource('villages', VillageController::class)->except(['destroy']);
    Route::apiResource('customers', CustomerController::class)->except(['destroy']);

    Route::apiResource('plants', PlantController::class)->except(['destroy']);
        Route::post('plants/delete_plant/{id}', [PlantController::class, 'delete_plant']);

    Route::apiResource('proposals', ProposalController::class)->except(['destroy']);
    //approve/reject proposals
        Route::post('proposals/approve/{id}', [ProposalController::class, 'approve_proposal']);
        Route::post('proposals/reject/{id}', [ProposalController::class, 'reject_proposal']);

    Route::apiResource('commission_rates', CommissionRateController::class)->except(['destroy']);
    Route::apiResource('commission_reports', CommissionReportController::class)->except(['destroy']);
    Route::apiResource('policies', PolicyController::class)->except(['destroy']);
        Route::post('policies/issue_agreement/{id}', [PolicyController::class, 'issue_agreement']);
        Route::post('policies/approve_agreement/{id}', [PolicyController::class, 'approve_agreement']);
        Route::post('policies/issue_ownership/{id}', [PolicyController::class, 'issue_ownership_certificate']);
        Route::post('policies/approve_ownership/{id}', [PolicyController::class, 'approve_ownership_certificate']);
        Route::post('policies/reject_policy/{id}', [PolicyController::class, 'reject_policy']);

    Route::apiResource('charges', ChargeController::class)->except(['destroy']);
        Route::post('charges/pay_charge/{id}', [ChargeController::class, 'pay_charge']);


    Route::apiResource('collections', CollectionController::class)->except(['destroy']);
        Route::post('collections/delete_collection/{id}', [CollectionController::class, 'delete_collection']);

    Route::apiResource('cashiers', CashierController::class)->except(['destroy']);
    Route::post('cashiers/store_topup_transaction', [CashierController::class, 'transaction_store']);

    Route::apiResource('cash_registers', CashRegisterController::class)->except(['destroy']);
    Route::apiResource('cash_in_bank', CashInBankController::class)->except(['destroy']);
    Route::apiResource('cheque_bank', ChequeBankController::class)->except(['destroy']);
    Route::apiResource('cashier_delimitation', CashierDelimitationController::class)->except(['destroy']);

    //HRM
    Route::get('roles', [CommonController::class, 'roles']);

    Route::prefix('hr')->group(function () {
        Route::get('dashboard', [HrController::class, 'dashboard'])->name('hr.dashboard');

        Route::apiResource('employee_facilities', EmployeeFacilityController::class)->names('hr.employee_facilities');
        Route::apiResource('shifts', ShiftController::class)->names('hr.shifts');
        Route::apiResource('salary_additions', SalaryAdditionController::class)->names('hr.salary_additions');
        Route::apiResource('commision_types', CommisionTypeController::class)->names('hr.commision_types');
        Route::apiResource('event_types', EventTypeController::class)->names('hr.event_types');
        Route::apiResource('grades', GradeController::class)->names('hr.grades');
        Route::apiResource('categories', CategoryController::class)->names('hr.categories');

        Route::apiResource('employees', EmployeeController::class)->names('hr.employees');
        Route::get('employee-basic-details-dropdowns', [EmployeeController::class, 'employeeBasicDetailsDropdowns'])->name('hr.employee_basic_details_dropdowns');
        Route::get('employee-bank-details-dropdowns', [EmployeeController::class, 'employeeBankDetailsDropdowns'])->name('hr.employee_bank_details_dropdowns');
        Route::get('emp_no', [EmployeeController::class, 'emp_no'])->name('hr.emp_no');
        Route::get('branch_managers', [EmployeeController::class, 'branchManagers'])->name('hr.branch_managers');
        Route::apiResource('employee_addresses', EmployeeAddressController::class)->names('hr.employee_addresses');
        Route::apiResource('employees/education', EmployeeEducationController::class)->names('hr.employees.educations');
        Route::apiResource('employees/experience', EmployeeExperienceController::class)->names('hr.employees.experiences');
        Route::apiResource('employees/bank_account', EmployeeBankAccountController::class)->names('hr.employees.bank_accounts');
        Route::get('banks', [BankController::class, 'index'])->name('hr.banks');
        Route::get('bank_branches', [BankBranchController::class, 'index'])->name('hr.bank_branches');

        Route::apiResource('employees/document', EmployeeDocumentController::class)->names('hr.employees.documents');
        Route::get('employee_document/{employee_id}', [EmployeeDocumentController::class, 'employee_document'])->name('hr.employee_document');
        Route::get('file_types', [CommonController::class, 'file_types'])->name('hr.file_types');
        Route::get('salary_types', [CommonController::class, 'salary_types'])->name('hr.salary_types');
        Route::get('salary_addition_types', [SalaryAdditionController::class, 'salary_addition_types'])->name('hr.salary_addition_types');
        Route::get('salary_deduction_types', [SalaryAdditionController::class, 'salary_deduction_types'])->name('hr.salary_deduction_types');
        Route::apiResource('employees/salary', EmployeeSalaryController::class)->names('hr.employees.salaries');
        Route::apiResource('employees/salary_addition', EmployeeSalaryAdditionController::class)->names('hr.employees.salary_additions');
        Route::get('employees_salary_addition/{employee_id}', [EmployeeSalaryAdditionController::class, 'salary_addition'])->name('hr.employees.salary_addition');
        Route::apiResource('employees/salary_deduction', EmployeeSalaryDeductionController::class)->names('hr.employees.salary_deductions');
        Route::get('employees_salary_deduction/{employee_id}', [EmployeeSalaryDeductionController::class, 'salary_deduction'])->name('hr.employees.salary_deduction');
        Route::get('relationships', [CommonController::class, 'relationships'])->name('hr.relationships');
        Route::apiResource('employees/emergency_person', EmployeeEmergencyPersonController::class)->names('hr.employees.emergency_people');
        Route::put('employees/change_password/{id}', [EmployeeController::class, 'change_password'])->name('hr.employees.change_password');
        Route::apiResource('employees/facilitate', EmployeeFacilitateController::class)->names('hr.employees.facilitates');
        Route::get('facilitates', [EmployeeFacilityController::class, 'index'])->name('hr.facilitates');

        Route::get('event_types', [CommonController::class, 'eventTypes'])->name('hr.event_types');
        Route::apiResource('life_cycle_events', LifeCycleEventController::class)->names('hr.life_cycle_events');
        Route::post('life_cycle_events/approve/{life_cycle_event}', [LifeCycleEventController::class, 'approve'])->name('hr.life_cycle_events.approve');
        Route::post('life_cycle_events/reject/{life_cycle_event}', [LifeCycleEventController::class, 'reject'])->name('hr.life_cycle_events.reject');

        Route::apiResource('attendances', AttendanceController::class)->names('hr.attendances');
        Route::post('attendances/approve/{attendance}', [AttendanceController::class, 'approve'])->name('hr.attendances.approve');
        Route::post('attendances/reject/{attendance}', [AttendanceController::class, 'reject'])->name('hr.attendances.reject');
        Route::post('attendances/bulk_approve', [AttendanceController::class, 'bulkApprove'])->name('hr.attendances.bulk_approve');
        Route::get('attendance/download-sample-file', [AttendanceController::class, 'downloadSampleFile'])->name('hr.attendances.download-sample-file');
        Route::post('attendances/import', [AttendanceController::class, 'import'])->name('hr.attendances.import');

        Route::apiResource('leave/types', LeaveTypeController::class)->names('hr.leave.types');
        Route::apiResource('leave/allocations', LeaveAllocationController::class)->names('hr.leave.allocations');
        Route::get('holiday_types', [CommonController::class, 'holiday_types'])->name('hr.holiday_types');
        Route::apiResource('leave/holiday_calendar', HolidayCalendarController::class)->names('hr.leave.holiday_calendar');
        Route::apiResource('leave/applications', LeaveApplicationController::class)->names('hr.leave.applications');
        Route::post('leave/applications/approve/{application}', [LeaveApplicationController::class, 'approve'])->name('hr.leave.applications.approve');
        Route::post('leave/applications/reject/{application}', [LeaveApplicationController::class, 'reject'])->name('hr.leave.applications.reject');
        Route::post('leave/applications/cancel/{application}', [LeaveApplicationController::class, 'cancel'])->name('hr.leave.applications.cancel');
        Route::post('leave/applications/cancel/approve/{application}', [LeaveApplicationController::class, 'cancel_approve'])->name('hr.leave.applications.cancel_approve');
        Route::post('leave/applications/cancel/reject/{application}', [LeaveApplicationController::class, 'cancel_reject'])->name('hr.leave.applications.cancel_reject');

        Route::prefix('recruitment')->group(function () {
            Route::apiResource('vacancies', VacancyController::class)->names('hr.recruitment.vacancies');
            Route::apiResource('questionnaires', QuestionnaireController::class)->names('hr.recruitment.questionnaires');
            Route::get('applied_candidates', [AppliedCandidateController::class, 'index'])->name('hr.recruitment.applied_candidates.index');
            Route::get('applied_candidates/{applied_candidate}', [AppliedCandidateController::class, 'show'])->name('hr.recruitment.applied_candidates.show');
            Route::match(['put', 'patch'], 'applied_candidates/{applied_candidate}', [AppliedCandidateController::class, 'update'])->name('hr.recruitment.applied_candidates.update');
            Route::delete('applied_candidates/{applied_candidate}', [AppliedCandidateController::class, 'destroy'])->name('hr.recruitment.applied_candidates.destroy');
            Route::post('applied_candidates/shortlist/{applied_candidate}', [AppliedCandidateController::class, 'shortlist'])->name('hr.recruitment.applied_candidates.shortlist');
            Route::post('applied_candidates/reject/{applied_candidate}', [AppliedCandidateController::class, 'reject'])->name('hr.recruitment.applied_candidates.reject');
            Route::post('applied_candidates/schedule_interview/{applied_candidate}', [AppliedCandidateController::class, 'scheduleInterview'])->name('hr.recruitment.applied_candidates.schedule_interview');
            Route::post('applied_candidates/hire/{applied_candidate}', [AppliedCandidateController::class, 'hire'])->name('hr.recruitment.applied_candidates.hire');
            Route::get('interview_types', [CommonController::class, 'interview_types'])->name('hr.interview_types');
            Route::get('interviewers', [InterviewController::class, 'interviewers'])->name('hr.interviewers');
            Route::apiResource('interviews', InterviewController::class)->names('hr.recruitment.interviews');
            Route::post('interviews/attended/{interview}', [InterviewController::class, 'attended'])->name('hr.recruitment.interviews.attended');
            Route::post('interviews/cancelled/{interview}', [InterviewController::class, 'cancelled'])->name('hr.recruitment.interviews.cancelled');
            Route::post('interviews/passed/{interview}', [InterviewController::class, 'passed'])->name('hr.recruitment.interviews.passed');
            Route::post('interviews/failed/{interview}', [InterviewController::class, 'failed'])->name('hr.recruitment.interviews.failed');
            Route::apiResource('rescheduled_interviews', RescheduledInterviewController::class)->names('hr.recruitment.rescheduled_interviews');
            Route::post('rescheduled_interviews/approve/{rescheduled_interview}', [RescheduledInterviewController::class, 'approve'])->name('hr.recruitment.rescheduled_interviews.approve');
            Route::post('rescheduled_interviews/reject/{rescheduled_interview}', [RescheduledInterviewController::class, 'reject'])->name('hr.recruitment.rescheduled_interviews.reject');
        });

        Route::prefix('payroll')->group(function () {
            Route::apiResource('salary_types', SalaryTypeController::class)->names('hr.payroll.salary_types');
            Route::get('payroll-list', [SalaryController::class, 'payrollList'])->name('hr.payroll.payroll-list');
            Route::get('payroll-data', [SalaryController::class, 'payrollData'])->name('hr.payroll.payroll-data');
            Route::apiResource('salaries', SalaryController::class)->names('hr.payroll.salaries');
            Route::get('salary-sheets/{id}/download', [SalaryController::class, 'generateSalarySheet'])->name('hr.payroll.salary-sheets');
            Route::apiResource('commissions_for_the_periods', CommissionForPeriodController::class)->names('hr.payroll.commissions_for_the_periods');
            Route::apiResource('salary_changes_for_the_periods', SalaryChangeForPeriodController::class)->names('hr.payroll.salary_changes_for_the_periods');
            Route::get('final-salary-report', [SalaryController::class, 'finalSalaryReport'])->name('hr.payroll.final-salary-report');
        });

        Route::apiResource('notices', NoticeController::class)->names('hr.notices');

        Route::prefix('reports')->group(function () {
            Route::get('leave-report', [ReportController::class, 'leaveReport'])->name('hr.reports.leave-report');
            Route::get('employee-basic-details-report', [ReportController::class, 'employeeBasicDetailsReport'])->name('hr.reports.employee-basic-details-report');
            Route::get('employee-contact-details-report', [ReportController::class, 'employeeContactDetailsReport'])->name('hr.reports.employee-contact-details-report');
            Route::get('birthday-lists-report', [ReportController::class, 'birthdayListsReport'])->name('hr.reports.birthday-lists-report');
            Route::get('daily-attendance-report', [ReportController::class, 'dailyAttendanceReport'])->name('hr.reports.daily-attendance-report');
            Route::get('daily-late-report', [ReportController::class, 'dailyLateReport'])->name('hr.reports.daily-late-report');
            Route::get('employment-category-report', [ReportController::class, 'employmentCategoryReport'])->name('hr.reports.employment-category-report');
            Route::get('employee-salary-details-report', [ReportController::class, 'employeeSalaryDetailsReport'])->name('hr.reports.employee-salary-details-report');
            Route::get('overtime-report', [ReportController::class, 'overtimeReport'])->name('hr.reports.overtime-report');
            Route::get('no-pay-report', [ReportController::class, 'noPayReport'])->name('hr.reports.no-pay-report');
            Route::get('recruitment-details-report', [ReportController::class, 'recruitmentDetailsReport'])->name('hr.reports.recruitment-details-report');
            Route::get('resignation-details-report', [ReportController::class, 'resignationDetailsReport'])->name('hr.reports.resignation-details-report');
            Route::get('age-analysis-report', [ReportController::class, 'ageAnalysisReport'])->name('hr.reports.age-analysis-report');
            Route::get('service-analysis-report', [ReportController::class, 'serviceAnalysisReport'])->name('hr.reports.service-analysis-report');
            Route::get('approved-leave-breakdown-report', [ReportController::class, 'approvedLeaveBreakdownReport'])->name('hr.reports.approved-leave-breakdown-report');
            Route::get('leave-breakdown-report', [ReportController::class, 'leaveBreakdownReport'])->name('hr.reports.leave-breakdown-report');
            Route::get('compulsory-leave-summary-report', [ReportController::class, 'compulsoryLeaveSummaryReport'])->name('hr.reports.compulsory-leave-summary-report');
            Route::prefix('recruitments')->group(function () {
                Route::get('interview-counts-report', [ReportController::class, 'interviewCountReport'])->name('hr.reports.recruitments.interview-counts-report');
                Route::get('recruited-candidates-report', [ReportController::class, 'recruitedCandidatesReport'])->name('hr.reports.recruitments.recruited-candidates-report');
                Route::get('rejected-candidates-report', [ReportController::class, 'rejectedCandidatesReport'])->name('hr.reports.recruitments.rejected-candidates-report');
                Route::get('interviews-report', [ReportController::class, 'interviewsReport'])->name('hr.reports.recruitments.interviews-report');
                Route::get('canceled-interviews-report', [ReportController::class, 'cancelledInterviewsReport'])->name('hr.reports.recruitments.cancelled-interviews-report');
                Route::get('rescheduled-interviews-report', [ReportController::class, 'rescheduledInterviewsReport'])->name('hr.reports.recruitments.rescheduled-interviews-report');
            });
        });

        Route::apiResource('settings', SettingController::class)->names('hr.settings');
    });

    Route::get('companies', [CommonController::class, 'companies'])->name('hr.companies');
    Route::get('qualification_types', [CommonController::class, 'qualification_types']);
    Route::get('bank_account_types', [CommonController::class, 'bank_account_types']);
    Route::get('places', [CommonController::class, 'places']);
    Route::get('locations', [CommonController::class, 'locations']);
    Route::get('provinces', [CommonController::class, 'provinces']);
    Route::get('districts', [CommonController::class, 'districts']);
    Route::get('cities', [CommonController::class, 'cities']);
    Route::get('departments', [CommonController::class, 'departments']);


});

Route::post('/send-email', [\App\Http\Controllers\EmailController::class, 'send']);

Route::post('/auth-user-details', [AuthController::class, 'authUserDetails']);
Route::get('vacancies', [VacancyController::class, 'vacancies'])->name('vacancies');
Route::post('hr/recruitment/applied_candidates', [AppliedCandidateController::class, 'store'])->name('hr.recruitment.applied_candidates.store');




