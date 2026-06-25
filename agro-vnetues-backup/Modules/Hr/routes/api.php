<?php

use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;
use Modules\Admin\app\Http\Controllers\BankBranchController;
use Modules\Admin\app\Http\Controllers\BankController;
use Modules\Admin\app\Http\Controllers\BranchController;
use Modules\Admin\app\Http\Controllers\DepartmentController;
use Modules\Admin\app\Http\Controllers\DesignationController;
use Modules\Hr\app\Http\Controllers\AppliedCandidateController;
use Modules\Hr\app\Http\Controllers\AttendanceController;
use Modules\Hr\app\Http\Controllers\CategoryController;
use Modules\Hr\app\Http\Controllers\CommisionTypeController;
use Modules\Hr\app\Http\Controllers\CommissionForPeriodController;
use Modules\Hr\app\Http\Controllers\CommonController;
use Modules\Hr\app\Http\Controllers\EmployeeAddressController;
use Modules\Hr\app\Http\Controllers\EmployeeBankAccountController;
use Modules\Hr\app\Http\Controllers\EmployeeController;
use Modules\Hr\app\Http\Controllers\EmployeeDocumentController;
use Modules\Hr\app\Http\Controllers\EmployeeEducationController;
use Modules\Hr\app\Http\Controllers\EmployeeEmergencyPersonController;
use Modules\Hr\app\Http\Controllers\EmployeeExperienceController;
use Modules\Hr\app\Http\Controllers\EmployeeFacilitateController;
use Modules\Hr\app\Http\Controllers\EmployeeFacilityController;
use Modules\Hr\app\Http\Controllers\EmployeeSalaryAdditionController;
use Modules\Hr\app\Http\Controllers\EmployeeSalaryController;
use Modules\Hr\app\Http\Controllers\EmployeeSalaryDeductionController;
use Modules\Hr\app\Http\Controllers\EventTypeController;
use Modules\Hr\app\Http\Controllers\GradeController;
use Modules\Hr\app\Http\Controllers\HolidayCalendarController;
use Modules\Hr\app\Http\Controllers\HrController;
use Modules\Hr\app\Http\Controllers\InterviewController;
use Modules\Hr\app\Http\Controllers\LeaveAllocationController;
use Modules\Hr\app\Http\Controllers\LeaveApplicationController;
use Modules\Hr\app\Http\Controllers\LeaveTypeController;
use Modules\Hr\app\Http\Controllers\LifeCycleEventController;
use Modules\Hr\app\Http\Controllers\NoticeController;
use Modules\Hr\app\Http\Controllers\QuestionnaireController;
use Modules\Hr\app\Http\Controllers\ReportController;
use Modules\Hr\app\Http\Controllers\RescheduledInterviewController;
use Modules\Hr\app\Http\Controllers\SalaryAdditionController;
use Modules\Hr\app\Http\Controllers\SalaryChangeForPeriodController;
use Modules\Hr\app\Http\Controllers\SalaryController;
use Modules\Hr\app\Http\Controllers\SalaryTypeController;
use Modules\Hr\app\Http\Controllers\SettingController;
use Modules\Hr\app\Http\Controllers\ShiftController;
use Modules\Hr\app\Http\Controllers\VacancyController;






/*
 *--------------------------------------------------------------------------
 * API Routes
 *--------------------------------------------------------------------------
 *
 * Here is where you can register API routes for your application. These
 * routes are loaded by the RouteServiceProvider within a group which
 * is assigned the "api" middleware group. Enjoy building your API!
 *
*/

Route::middleware(['auth:sanctum'])->group(function () {
    // Route::apiResource('roles', RoleController::class)->names('roles');
    // Route::apiResource('permissions', PermissionController::class)->names('permissions');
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
Route::get('vacancies', [VacancyController::class, 'vacancies'])->name('vacancies');
Route::post('hr/recruitment/applied_candidates', [AppliedCandidateController::class, 'store'])->name('hr.recruitment.applied_candidates.store');
