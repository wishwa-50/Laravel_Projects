<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Modules\Hr\app\Models\AppliedCandidate;
use Modules\Hr\app\Models\Attendance;
use Modules\Hr\app\Models\Category;
use Modules\Hr\app\Models\Employee;
use Modules\Hr\app\Models\Interview;
use Modules\Hr\app\Models\LeaveApplication;
use Modules\Hr\app\Models\Salary;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-reports-leave_report-view', ['only' => ['leaveReport']]);
        $this->middleware('permission:hr-reports-employee_basic_details_report-view', ['only' => ['employeeBasicDetailsReport']]);
        $this->middleware('permission:hr-reports-employee_contact_details_report-view', ['only' => ['employeeContactDetailsReport']]);
        $this->middleware('permission:hr-reports-birthday_lists_report-view', ['only' => ['birthdayListsReport']]);
        $this->middleware('permission:hr-reports-daily_attendance_report-view', ['only' => ['dailyAttendanceReport']]);
        $this->middleware('permission:hr-reports-daily_late_report-view', ['only' => ['dailyLateReport']]);
        $this->middleware('permission:hr-reports-employment_category_report-view', ['only' => ['employmentCategoryReport']]);
        $this->middleware('permission:hr-reports-employee_salary_details_report-view', ['only' => ['employeeSalaryDetailsReport']]);
        $this->middleware('permission:hr-reports-overtime_report-view', ['only' => ['overtimeReport']]);
        $this->middleware('permission:hr-reports-no_pay_report-view', ['only' => ['noPayReport']]);
        $this->middleware('permission:hr-reports-recruitment_details_report-view', ['only' => ['recruitmentDetailsReport']]);
        $this->middleware('permission:hr-reports-resignation_details_report-view', ['only' => ['resignationDetailsReport']]);
        $this->middleware('permission:hr-reports-age_analysis_report-view', ['only' => ['ageAnalysisReport']]);
        $this->middleware('permission:hr-reports-service_analysis_report-view', ['only' => ['serviceAnalysisReport']]);
        $this->middleware('permission:hr-reports-approved_leave_breakdown_report-view', ['only' => ['approvedLeaveBreakdownReport']]);
        $this->middleware('permission:hr-reports-leave_breakdown_report-view', ['only' => ['leaveBreakdownReport']]);
        $this->middleware('permission:hr-reports-compulsory_leave_summary_report-view', ['only' => ['compulsoryLeaveSummaryReport']]);
        $this->middleware('permission:hr-reports-interview_count_report-view', ['only' => ['interviewCountReport']]);
        $this->middleware('permission:hr-reports-recruited_candidates_report-view', ['only' => ['recruitedCandidatesReport']]);
        $this->middleware('permission:hr-reports-rejected_candidates_report-view', ['only' => ['rejectedCandidatesReport']]);
        $this->middleware('permission:hr-reports-interviews_report-view', ['only' => ['interviewsReport']]);
        $this->middleware('permission:hr-reports-cancelled_interviews_report-view', ['only' => ['cancelledInterviewsReport']]);
        $this->middleware('permission:hr-reports-rescheduled_interviews_report-view', ['only' => ['rescheduledInterviewsReport']]);
    }
    /**
     * Leave Report.
     */
    public function leaveReport(Request $request)
    {
        try {
            return LeaveApplication::with('company', 'employee', 'leaveType', 'coveringEmployee', 'approved_user', 'rejected_user')
                ->when($request->has('employee_id'), function ($query) use ($request) {
                    $query->where('employee_id', $request->employee_id);
                })
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function employeeBasicDetailsReport(Request $request)
    {
        try {
            return Employee::with('company', 'branch', 'department', 'designation', 'grade', 'category', 'address')
                ->when($request->has('branch_id'), function ($query) use ($request) {
                    $query->where('branch_id', $request->branch_id);
                })
                ->when($request->has('department_id'), function ($query) use ($request) {
                    $query->where('department_id', $request->department_id);
                })
                ->when($request->has('designation_id'), function ($query) use ($request) {
                    $query->where('designation_id', $request->designation_id);
                })
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->when($request->has('status'), function ($query) use ($request) {
                    $query->where('status', $request->status);
                })
                ->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function employeeContactDetailsReport(Request $request)
    {
        try {
            return Employee::with('company', 'branch', 'department', 'designation', 'address')
                ->when($request->has('branch_id'), function ($query) use ($request) {
                    $query->where('branch_id', $request->branch_id);
                })
                ->when($request->has('department_id'), function ($query) use ($request) {
                    $query->where('department_id', $request->department_id);
                })
                ->when($request->has('designation_id'), function ($query) use ($request) {
                    $query->where('designation_id', $request->designation_id);
                })
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function birthdayListsReport(Request $request)
    {
        try {
            return Employee::with('company', 'branch', 'department', 'designation')
                ->when($request->has('branch_id'), function ($query) use ($request) {
                    $query->where('branch_id', $request->branch_id);
                })
                ->when($request->has('department_id'), function ($query) use ($request) {
                    $query->where('department_id', $request->department_id);
                })
                ->when($request->has('designation_id'), function ($query) use ($request) {
                    $query->where('designation_id', $request->designation_id);
                })
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->when($request->has('month'), function ($query) use ($request) {
                    $query->whereMonth('dob', $request->month);
                })
                ->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function dailyAttendanceReport(Request $request)
    {
        try {
            return Attendance::with('employee', 'company', 'employee.branch', 'employee.department', 'employee.designation')
                ->whereHas('employee', function ($query) use ($request) {
                    $query->when($request->has('branch_id'), function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id);
                    })
                        ->when($request->has('department_id'), function ($query) use ($request) {
                            $query->where('department_id', $request->department_id);
                        })
                        ->when($request->has('designation_id'), function ($query) use ($request) {
                            $query->where('designation_id', $request->designation_id);
                        })
                        ->when($request->has('employee_id'), function ($query) use ($request) {
                            $query->where('id', $request->employee_id);
                        });
                })
                ->when($request->has('status'), function ($query) use ($request) {
                    $query->where('status', $request->status);
                })
                ->when($request->has('from_date') && $request->has('to_date'), function ($query) use ($request) {
                    $query->whereBetween('attendance_date', [$request->from_date, $request->to_date]);
                })
                ->whereNot('status', 'offday')
                ->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function dailyLateReport(Request $request)
    {
        try {
            return Attendance::with('employee', 'company', 'employee.branch', 'employee.department', 'employee.designation')
                ->whereHas('employee', function ($query) use ($request) {
                    $query->when($request->has('branch_id'), function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id);
                    })
                        ->when($request->has('department_id'), function ($query) use ($request) {
                            $query->where('department_id', $request->department_id);
                        })
                        ->when($request->has('designation_id'), function ($query) use ($request) {
                            $query->where('designation_id', $request->designation_id);
                        });
                })
                ->when($request->has('from_date') && $request->has('to_date'), function ($query) use ($request) {
                    $query->whereBetween('attendance_date', [$request->from_date, $request->to_date]);
                })
                ->where('late_status', 'late')
                ->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function employmentCategoryReport(Request $request)
    {
        try {
            $categories = Category::all();

            $employees = Employee::with('branch')
                ->when($request->has('branch_id'), function ($query) use ($request) {
                    $query->where('branch_id', $request->branch_id);
                })
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->groupBy('category_id', 'branch_id')
                ->select('branch_id', 'category_id', DB::raw('count(*) as total'))
                ->get();

            $response = [];
            foreach ($employees->groupBy('branch_id') as $branchId => $branchEmployees) {
                $branchName = $branchEmployees->first()->branch->name ?? 'Unknown Branch';
                $branchData = ['branch' => $branchName];

                foreach ($categories as $category) {
                    $branchData[strtolower($category->name)] = $branchEmployees
                        ->where('category_id', $category->id)
                        ->sum('total');
                }

                $response[] = $branchData;
            }

            return response()->json($response);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function employeeSalaryDetailsReport(Request $request)
    {
        try {
            return Salary::with('employee', 'employee.branch', 'employee.department', 'employee.designation', 'company')
                ->whereHas('employee', function ($query) use ($request) {
                    $query->when($request->has('branch_id'), function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id);
                    })
                        ->when($request->has('department_id'), function ($query) use ($request) {
                            $query->where('department_id', $request->department_id);
                        })
                        ->when($request->has('designation_id'), function ($query) use ($request) {
                            $query->where('designation_id', $request->designation_id);
                        });
                })
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function overtimeReport(Request $request)
    {
        try {
            return Attendance::with('employee', 'company', 'employee.department')
                ->whereHas('employee', function ($query) use ($request) {
                    $query->when($request->has('employee_id'), function ($query) use ($request) {
                        $query->where('id', $request->employee_id);
                    });
                })
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->when($request->has('from_date') && $request->has('to_date'), function ($query) use ($request) {
                    $query->whereBetween('attendance_date', [$request->from_date, $request->to_date]);
                })
                ->where('status', 'approved')
                ->whereNotNull('overtime')
                ->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function noPayReport(Request $request)
    {
        try {
            return Attendance::with(['employee', 'company', 'employee.department'])
                ->whereHas('employee', function ($query) use ($request) {
                    $query->when($request->has('employee_id'), function ($query) use ($request) {
                        $query->where('id', $request->employee_id);
                    })
                        ->when($request->has('branch_id'), function ($query) use ($request) {
                            $query->where('branch_id', $request->branch_id);
                        });
                })
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->when($request->has('from_date') && $request->has('to_date'), function ($query) use ($request) {
                    $query->whereBetween('attendance_date', [$request->from_date, $request->to_date]);
                })
                ->where('status', 'no_pay')
                ->select(
                    'employee_id',
                    DB::raw('COUNT(*) as no_pay_days'),
                    DB::raw('MONTH(attendance_date) as month'),
                    DB::raw('YEAR(attendance_date) as year')
                )
                ->groupBy('employee_id', 'month', 'year')
                ->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function recruitmentDetailsReport(Request $request)
    {
        try {
            $hired_candidates = AppliedCandidate::where('status', 'hired')->get();
            $hired_candidates_nics = $hired_candidates->pluck('nic')->toArray();
            return Employee::with('company', 'branch', 'department', 'designation')
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->when($request->has('branch_id'), function ($query) use ($request) {
                    $query->where('branch_id', $request->branch_id);
                })
                ->when($request->has('department_id'), function ($query) use ($request) {
                    $query->where('department_id', $request->department_id);
                })
                ->when($request->has('designation_id'), function ($query) use ($request) {
                    $query->where('designation_id', $request->designation_id);
                })
                ->whereIn('nic', $hired_candidates_nics)
                ->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function resignationDetailsReport(Request $request)
    {
        try {
            return Employee::with('company', 'branch', 'department', 'designation')
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->when($request->has('branch_id'), function ($query) use ($request) {
                    $query->where('branch_id', $request->branch_id);
                })
                ->when($request->has('department_id'), function ($query) use ($request) {
                    $query->where('department_id', $request->department_id);
                })
                ->when($request->has('designation_id'), function ($query) use ($request) {
                    $query->where('designation_id', $request->designation_id);
                })
                ->whereNotNull('resign_date')
                ->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function ageAnalysisReport(Request $request)
    {
        try {
            $employees = Employee::with('company', 'branch', 'department', 'designation', 'category')
                ->when($request->has('branch_id'), function ($query) use ($request) {
                    $query->where('branch_id', $request->branch_id);
                })
                ->when($request->has('department_id'), function ($query) use ($request) {
                    $query->where('department_id', $request->department_id);
                })
                ->when($request->has('designation_id'), function ($query) use ($request) {
                    $query->where('designation_id', $request->designation_id);
                })
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->get();

            foreach ($employees as $employee) {
                $employee->age = Carbon::parse($employee->dob)->age;
                $employee->years = Carbon::parse($employee->dob)->diff(Carbon::now())->y;
                $employee->months = Carbon::parse($employee->dob)->diff(Carbon::now())->m;
            }

            return $employees;
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function serviceAnalysisReport(Request $request)
    {
        try {
            $employees = Employee::with('company', 'branch', 'department', 'designation', 'category')
                ->when($request->has('branch_id'), function ($query) use ($request) {
                    $query->where('branch_id', $request->branch_id);
                })
                ->when($request->has('department_id'), function ($query) use ($request) {
                    $query->where('department_id', $request->department_id);
                })
                ->when($request->has('designation_id'), function ($query) use ($request) {
                    $query->where('designation_id', $request->designation_id);
                })
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->get();

            foreach ($employees as $employee) {
                $employee->age = Carbon::parse($employee->doj)->age;
                $employee->years = Carbon::parse($employee->doj)->diff(Carbon::now())->y;
                $employee->months = Carbon::parse($employee->doj)->diff(Carbon::now())->m;
            }

            return $employees;
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function approvedLeaveBreakdownReport(Request $request)
    {
        try {
            $leaves = LeaveApplication::with('company', 'employee.branch', 'employee.department', 'employee.designation', 'employee.category', 'leaveType')
                ->whereHas('employee', function ($query) use ($request) {
                    $query->when($request->has('branch_id'), function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id);
                    })
                        ->when($request->has('department_id'), function ($query) use ($request) {
                            $query->where('department_id', $request->department_id);
                        })
                        ->when($request->has('designation_id'), function ($query) use ($request) {
                            $query->where('designation_id', $request->designation_id);
                        });
                })
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->where('status', 'approved')
                ->get();

            foreach ($leaves as $leave) {
                $leave->duration = Carbon::parse($leave->from_date)->diffInDays(Carbon::parse($leave->to_date)) + 1;
            }
            return $leaves;
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function leaveBreakdownReport(Request $request)
    {
        try {
            $leaves = LeaveApplication::with('company', 'employee.branch', 'employee.department', 'employee.designation', 'employee.category', 'leaveType')
                ->whereHas('employee', function ($query) use ($request) {
                    $query->when($request->has('branch_id'), function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id);
                    })
                        ->when($request->has('department_id'), function ($query) use ($request) {
                            $query->where('department_id', $request->department_id);
                        })
                        ->when($request->has('designation_id'), function ($query) use ($request) {
                            $query->where('designation_id', $request->designation_id);
                        });
                })
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->get();

            foreach ($leaves as $leave) {
                $leave->duration = Carbon::parse($leave->from_date)->diffInDays(Carbon::parse($leave->to_date)) + 1;
            }
            return $leaves;
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function compulsoryLeaveSummaryReport(Request $request)
    {
        try {
            $leaves = LeaveApplication::with('company', 'employee.branch', 'employee.department', 'employee.designation', 'employee.category', 'leaveType')
                ->whereHas('employee', function ($query) use ($request) {
                    $query->when($request->has('branch_id'), function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id);
                    })
                        ->when($request->has('department_id'), function ($query) use ($request) {
                            $query->where('department_id', $request->department_id);
                        })
                        ->when($request->has('designation_id'), function ($query) use ($request) {
                            $query->where('designation_id', $request->designation_id);
                        });
                })
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->where('company_id', $request->company_id);
                })
                ->get();

            foreach ($leaves as $leave) {
                $leave->leave_dates = Carbon::parse($leave->from_date)->diffInDays(Carbon::parse($leave->to_date)) + 1;
            }
            return $leaves;
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function interviewCountReport(Request $request)
    {
        try {
            $interviews = Interview::with('vacancy')
                ->whereHas('vacancy', function ($query) use ($request) {
                    $query->when($request->has('vacancy_id'), function ($query) use ($request) {
                        $query->where('id', $request->vacancy_id);
                    })
                        ->when($request->has('company_id'), function ($query) use ($request) {
                            $query->where('company_id', $request->company_id);
                        });
                })
                ->when($request->has('from_date') && $request->has('to_date'), function ($query) use ($request) {
                    $query->whereBetween('interview_date', [$request->from_date, $request->to_date]);
                })
                ->select(
                    'vacancy_id',
                    DB::raw('COUNT(*) as count'),
                )
                ->groupBy('vacancy_id')
                ->get();

            return $interviews;
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function recruitedCandidatesReport(Request $request)
    {
        try {
            $candidates = AppliedCandidate::with('vacancy.location')
                ->whereHas('vacancy', function ($query) use ($request) {
                    $query->when($request->has('vacancy_id'), function ($query) use ($request) {
                        $query->where('id', $request->vacancy_id);
                    })
                        ->when($request->has('company_id'), function ($query) use ($request) {
                            $query->where('company_id', $request->company_id);
                        });
                })
                ->when($request->has('from_date') && $request->has('to_date'), function ($query) use ($request) {
                    $query->whereBetween('applied_date', [$request->from_date, $request->to_date]);
                })
                ->where('status', 'hired')
                ->get();

            return $candidates;
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function rejectedCandidatesReport(Request $request)
    {
        try {
            $candidates = AppliedCandidate::with('vacancy.location')
                ->whereHas('vacancy', function ($query) use ($request) {
                    $query->when($request->has('vacancy_id'), function ($query) use ($request) {
                        $query->where('id', $request->vacancy_id);
                    })
                        ->when($request->has('company_id'), function ($query) use ($request) {
                            $query->where('company_id', $request->company_id);
                        });
                })
                ->when($request->has('from_date') && $request->has('to_date'), function ($query) use ($request) {
                    $query->whereBetween('applied_date', [$request->from_date, $request->to_date]);
                })
                ->whereIn('status', ['not_shortlisted', 'no_show', 'interview_failed', 'offer_declined'])
                ->get();

            return $candidates;
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function interviewsReport(Request $request)
    {
        try {
            $interviews = Interview::with('applied_candidate', 'vacancy.location', 'interviewers.employee')
                ->whereHas('vacancy', function ($query) use ($request) {
                    $query->when($request->has('vacancy_id'), function ($query) use ($request) {
                        $query->where('id', $request->vacancy_id);
                    })
                        ->when($request->has('company_id'), function ($query) use ($request) {
                            $query->where('company_id', $request->company_id);
                        });
                })
                ->when($request->has('from_date') && $request->has('to_date'), function ($query) use ($request) {
                    $query->whereBetween('interview_date', [$request->from_date, $request->to_date]);
                })
                ->get()
                ->map(function ($interview) {
                    return [
                        'id' => $interview->id,
                        'interview_datetime' => $interview->interview_date . ' ' . $interview->interview_time,
                        'applied_candidate' => $interview->applied_candidate,
                        'vacancy' => $interview->vacancy,
                        'interviewers' => $interview->interviewers
                            ->map(fn ($i) => $i->employee->name_with_initials)
                            ->implode(', '),
                    ];
                });
            return $interviews;
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function cancelledInterviewsReport(Request $request)
    {
        try {
            $interviews = Interview::with('applied_candidate')
                ->whereHas('vacancy', function ($query) use ($request) {
                    $query->when($request->has('vacancy_id'), function ($query) use ($request) {
                        $query->where('id', $request->vacancy_id);
                    })
                        ->when($request->has('company_id'), function ($query) use ($request) {
                            $query->where('company_id', $request->company_id);
                        });
                })
                ->when($request->has('from_date') && $request->has('to_date'), function ($query) use ($request) {
                    $query->whereBetween('interview_date', [$request->from_date, $request->to_date]);
                })
                ->where('status', 'cancelled')
                ->get();
            return $interviews;
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function rescheduledInterviewsReport(Request $request)
    {
        try {
            $interviews = Interview::with('applied_candidate')
                ->whereHas('rescheduled_interviews')
                ->whereHas('vacancy', function ($query) use ($request) {
                    $query->when($request->has('vacancy_id'), function ($query) use ($request) {
                        $query->where('id', $request->vacancy_id);
                    })
                        ->when($request->has('company_id'), function ($query) use ($request) {
                            $query->where('company_id', $request->company_id);
                        });
                })
                ->when($request->has('from_date') && $request->has('to_date'), function ($query) use ($request) {
                    $query->whereBetween('interview_date', [$request->from_date, $request->to_date]);
                })
                ->whereNot('status', 'cancelled')
                ->get();
            return $interviews;
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
