<?php

namespace Modules\Hr\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Modules\Hr\app\Http\Requests\SalaryRequest;
use Modules\Hr\app\Models\Employee;
use Modules\Hr\app\Models\EpfRate;
use Modules\Hr\app\Models\HrSetting;
use Modules\Hr\app\Models\LeaveAllocation;
use Modules\Hr\app\Models\LeaveApplication;
use Modules\Hr\app\Models\PayrollList;
use Modules\Hr\app\Models\Salary;
use Modules\Hr\app\Models\SalaryTransaction;
use Modules\Hr\app\Services\HRConfigService;
use PhpOffice\PhpSpreadsheet\Writer\Pdf as WriterPdf;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SalaryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:hr-payroll-generate_payroll-create', ['only' => ['store']]);
        $this->middleware('permission:hr-payroll-salary_list-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:hr-payroll-salary_list-edit', ['only' => ['update']]);
        $this->middleware('permission:hr-payroll-final_salary_report-view', ['only' => ['finalSalaryReport']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return Salary::with('employee', 'company', 'salaryTransactions')->get();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('hr::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SalaryRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['created_by'] = Auth::id();

            $totals = [
                'fixed_additions' => 0,
                'variable_additions' => 0,
                'fixed_deductions' => 0,
                'variable_deductions' => 0,
            ];

            $transactionTypes = [
                'fixedAdditions' => 'fixed_additions',
                'variableAdditions' => 'variable_additions',
                'fixedDeductions' => 'fixed_deductions',
                'variableDeductions' => 'variable_deductions',
            ];

            $transactionsData = [];

            foreach ($transactionTypes as $key => $transactionType) {
                if ($request->has($key) && is_array($request->{$key})) {
                    $transactions = collect($request->{$key})->map(function ($item) use ($transactionType, &$totals) {
                        $amount = $item['value'] ?? 0;
                        $totals[$transactionType] += $amount;

                        return [
                            'transaction_type' => $transactionType,
                            'salary_addition_id' => $item['type_id'] ?? null,
                            'name' => $item['label'] ?? '',
                            'amount' => $amount,
                            'created_by' => Auth::id(),
                        ];
                    })->toArray();

                    if (!empty($transactions)) {
                        $transactionsData = array_merge($transactionsData, $transactions);
                    }

                }
            }

            $data['fixed_additions_total'] = $totals['fixed_additions'];
            $data['variable_additions_total'] = $totals['variable_additions'];
            $data['fixed_deductions_total'] = $totals['fixed_deductions'];
            $data['variable_deductions_total'] = $totals['variable_deductions'];

            $salary = Salary::create($data);

            foreach ($transactionsData as &$transaction) {
                $transaction['salary_id'] = $salary->id;
            }
            SalaryTransaction::insert($transactionsData);

            $payroll = PayrollList::find($request->payroll_id);
            if ($payroll) {
                $payroll->update([
                    'salary_id' => $salary->id,
                    'salary_generated_date' => now(),
                ]);
            }

            if ($salary->status == 'paid') {
                $incomeTax = SalaryTransaction::where('salary_id', $salary->id)->where('transaction_type', 'variable_deductions')->where('name', 'LIKE', '%ncome tax%')->first();
    
                Http::post(config('services.crm') . '/admin/salary_gl_transaction', [
                    'total' => (float) $salary->net_salary + (float) $salary->epf_contribution_employee + (float) $salary->epf_contribution_employer + (float) $salary->etf_contribution_employer + (float) $incomeTax?->amount,
                    'net_salary' => (float) $salary->net_salary,
                    'epf' => (float) $salary->epf_contribution_employee + (float) $salary->epf_contribution_employer,
                    'etf' => (float) $salary->etf_contribution_employer,
                    'income_tax' => (float) $incomeTax?->amount,
                    'loan' => (float) $salary->loan,
                ]);
            }

            DB::commit();
            return response()->json($salary, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(Salary $salary)
    {
        return $salary->load('employee', 'company', 'salaryTransactions');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('hr::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SalaryRequest $request, Salary $salary)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['updated_by'] = Auth::id();

            $salary->update($data);

            $transactionTypes = [
                'fixedAdditions' => 'fixed_additions',
                'variableAdditions' => 'variable_additions',
                'fixedDeductions' => 'fixed_deductions',
                'variableDeductions' => 'variable_deductions',
            ];

            foreach ($transactionTypes as $key => $transactionType) {
                if ($request->has($key) && is_array($request->{$key})) {
                    $requestItems = collect($request->{$key});

                    $existingTransactions = SalaryTransaction::where('salary_id', $salary->id)
                        ->where('transaction_type', $transactionType)
                        ->get()
                        ->keyBy('salary_addition_id');

                    $requestItems->each(function ($item) use ($salary, $transactionType, $existingTransactions) {
                        $transactionId = $item['type_id'] ?? null;

                        if ($transactionId && $existingTransactions->has($transactionId)) {
                            $existingTransactions[$transactionId]->update([
                                'amount' => $item['value'] ?? 0,
                                'updated_by' => Auth::id(),
                            ]);
                        } else {
                            SalaryTransaction::create([
                                'salary_id' => $salary->id,
                                'transaction_type' => $transactionType,
                                'salary_addition_id' => $item['type_id'] ?? null,
                                'name' => $item['label'] ?? '',
                                'amount' => $item['value'] ?? 0,
                                'created_by' => Auth::id(),
                                'updated_by' => Auth::id(),
                            ]);
                        }
                    });

                    $requestTypeIds = $requestItems->pluck('type_id')->filter()->toArray();
                    $salaryTransaction = SalaryTransaction::where('salary_id', $salary->id)
                        ->where('transaction_type', $transactionType)
                        ->whereNotIn('salary_addition_id', $requestTypeIds);

                    if ($salaryTransaction->exists()) {
                        $salaryTransaction->update(['deleted_by' => Auth::id()]);
                        $salaryTransaction->delete();
                    }
                }
            }

            if ($salary->status == 'paid') {
                $incomeTax = SalaryTransaction::where('salary_id', $salary->id)->where('transaction_type', 'variable_deductions')->where('name', 'LIKE', '%ncome tax%')->first();
    
                // Http::post(config('services.crm') . '/admin/salary_gl_transaction', [
                //     'total' => (float) $salary->net_salary + (float) $salary->epf_contribution_employee + (float) $salary->epf_contribution_employer + (float) $salary->etf_contribution_employer + (float) $incomeTax?->amount,
                //     'net_salary' => (float) $salary->net_salary,
                //     'epf' => (float) $salary->epf_contribution_employee + (float) $salary->epf_contribution_employer,
                //     'etf' => (float) $salary->etf_contribution_employer,
                //     'income_tax' => (float) $incomeTax?->amount,
                //     'loan' => (float) $salary->loan,
                // ]);
            }

            DB::commit();
            return response()->json($salary, 201);
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return response()->json($th->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Salary $salary)
    {
        try {
            $salary->update(['deleted_by' => Auth::id()]);
            $salary->delete();

            return response()->json(null, 204);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function payrollList(Request $request)
    {
        try {
            $month = date('m', strtotime($request->month));
            $month = ltrim($month, '0');
            $year = date('Y', strtotime($request->month));

            $payroll = PayrollList::with('employee.department')
                ->where('month', $month)
                ->where('year', $year)
                ->when($request->department_id, function ($query) use ($request) {
                    $query->whereHas('employee.department', function ($query) use ($request) {
                        $query->where('id', $request->department_id);
                    });
                })
                ->get();

            return response()->json($payroll, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function payrollData(Request $request)
    {
        try {
            $payroll = PayrollList::findOrFail($request->payroll_id);
            $employee = Employee::with([
                'company', 
                'salary', 
                'salary_additions.salary_addition_type', 
                'salary_deductions.salary_deduction_type', 
                'attendance'
            ])->findOrFail($payroll->employee_id);
            $hrSetting = HrSetting::where('company_id', $employee->company_id)->first();
            $salaryCalDate = $hrSetting ? $hrSetting->salary_cal_date : 1;
            $salaryPeriod = $this->getSalaryPeriod($salaryCalDate, $request->year, $request->month);

            $firstDayOfMonth = $salaryPeriod['start_date'];
            $lastDayOfMonth = $salaryPeriod['end_date'];

            $attendanceRecords = $employee->attendance
                ->whereBetween('attendance_date', [$firstDayOfMonth, $lastDayOfMonth]);

            $data = $this->generateEmployeeSalary($employee, $attendanceRecords, $request->year, $request->month);

            if (array_key_exists('success', $data) && !$data['success']) {
                return response()->json([
                    'errors' => [
                        'basic_salary' => [$data['message'] ?? 'Unable to generate salary.']
                    ]
                ], 422);
            }
            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    function getSalaryPeriod($salary_cal_date, $year, $month) {
        $firstDayOfMonth = Carbon::parse("{$year}-{$month}-01");
        if ($salary_cal_date == 1) {
            $start = $firstDayOfMonth->startOfMonth();
            $end = $firstDayOfMonth->copy()->endOfMonth();
        } else {
            $start = Carbon::parse("{$year}-{$month}-01")->subMonth()->setDay($salary_cal_date);
            $end = Carbon::parse("{$year}-{$month}-01")->setDay($salary_cal_date - 1);
        }
    
        return [
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
        ];
    }

    function generateEmployeeSalary($employee, $attendanceRecords, $year, $month) {
        if (!$employee->salary) {
            return ['success' => false, 'message' => 'Employee Basic salary not found'];
        }
        $basicSalary = $employee->salary->total_salary;
        $joiningDate = Carbon::parse($employee->doj);
        $isMidMonthJoin = $joiningDate->month == $month && $joiningDate->year == $year;
        
        $firstDayOfMonth = Carbon::parse("{$year}-{$month}-01");
        $lastDayOfMonth = $firstDayOfMonth->copy()->endOfMonth();
    
        // Calculate working hours and pro-rate salary if necessary.
        $hrSetting = HrSetting::where('company_id', $employee->company_id)->first();
        $daysInMonth = $hrSetting ? $hrSetting->monthly_working_days : 24;
        $workingHours = $hrSetting ? $hrSetting->month_working_hours : 192;
        $workedDays = $attendanceRecords->where('status', 'approved')->unique('attendance_date')->count();
        $workedHours = $attendanceRecords->where('status', 'approved')->sum('work_hours');
    
        $proRatedSalary = $isMidMonthJoin
            ? $this->calculateProRatedSalary($basicSalary, $daysInMonth, $workedDays)
            : $basicSalary;
    
        // Attendance data
        $lateHours = $attendanceRecords->where('status', 'approved')->sum('late_minutes') / 60;
        $earlyLeavingHours = $attendanceRecords->where('status', 'approved')->sum('early_leaving') / 60;
        $noPayHours = $attendanceRecords->where('status', 'no_pay')->sum('no_pay_hours');
        $overtimeHours = $attendanceRecords->where('status', 'approved')->sum('overtime');
        $holidayHours = $attendanceRecords->where('status', 'approved')->sum('holiday_hours');
        $offdayHours = $attendanceRecords->where('status', 'approved')->sum('offday_hours');

        // Leave deduction
        $leaveRemaining = LeaveAllocation::with('leaveAllocationDetails')
            ->where('employee_id', $employee->id)
            ->where('year', $year)
            ->where('company_id', $employee->company_id)
            ->first();

        $tookLeaveHours = LeaveApplication::where('employee_id', $employee->id)
            ->where('from_date', '>=', $firstDayOfMonth)
            ->where('to_date', '<=', $lastDayOfMonth)
            ->where('status', 'approved')
            ->groupBy('leave_type_id')
            ->selectRaw('leave_type_id, SUM(leave_hours) as total_hours')
            ->pluck('total_hours', 'leave_type_id');

        $excessLeaveHours = [];
        $totalExcessLeaveHours = 0;

        if ($leaveRemaining && $leaveRemaining->leaveAllocationDetails) {
            foreach ($leaveRemaining->leaveAllocationDetails as $allocation) {
                $leaveTypeId = $allocation->leave_type_id;
                $remainingLeaveHours = $allocation->remaining_leave * 8;
    
                $takenHours = $tookLeaveHours[$leaveTypeId] ?? 0;
                $excessLeave = max(0, $takenHours - $remainingLeaveHours);
    
                $excessLeaveHours[$leaveTypeId] = $excessLeave;
                $totalExcessLeaveHours += $excessLeave;
            }
        }

        // Calculate leave deduction
        $leaveDeduction = $this->calculateLeaveDeduction($basicSalary, $workingHours, $totalExcessLeaveHours);
    
        // Calculate no pay deduction
        $noPayDeduction = $this->calculateNoPayDeduction($basicSalary, $workingHours, $noPayHours);

        // Attendance penalties
        $attendancePenalty = $this->calculateAttendancePenalty($basicSalary, $workingHours, $lateHours, $earlyLeavingHours);
    
        // Overtime pay
        $hourlyRate = $basicSalary / $workingHours;
        $otRate = $hrSetting ? $hrSetting->overtime_rate : 1.5;
        $overtimePay = $this->calculateOvertimePay($hourlyRate, $overtimeHours, $otRate);

        // Holiday pay
        $holidayRate = $hrSetting ? $hrSetting->holiday_rate : 2;
        $holidayPay = $this->calculateHolidayPay($holidayHours, $hourlyRate, $holidayRate);
    
        // Offday pay
        $offdayRate = $hrSetting ? $hrSetting->offday_rate : 2;
        $offdayPay = $this->calculateOffdayPay($offdayHours, $hourlyRate, $offdayRate);

        // Attendance Bonus
        $attendanceBonus = $hrSetting ? $hrSetting->attendance_bonus : true;
        if ($attendanceBonus) {
            $compulsoryAttendaceDates = $employee->salary->compulsory_attendance_days;
            if ($workedDays >= $compulsoryAttendaceDates) {
                $attendanceBonusAmountPerDay = $employee->salary->attendance_allowance_per_day;
                $attendanceBonusAmount = $attendanceBonusAmountPerDay * $workedDays;
            } else {
                $attendanceBonusAmount = 0;
            }
        }
    
        // Final salary
        $workedSalary = $basicSalary - $leaveDeduction - $noPayDeduction - $attendancePenalty + $overtimePay + $holidayPay + $offdayPay;
    
        return [
            'employee' => $employee,
            'month' => (int)$month,
            'year' => (int)$year,
            'working_hours' => $workingHours,
            'work_hours' => $workedHours,
            'no_pay_hours' => $noPayHours,
            'basic_salary' => (float)$basicSalary,
            'pro_rated_salary' => $proRatedSalary,
            'leave_deduction' => (float) number_format($leaveDeduction, 2, '.', ''),
            'no_pay' => (float) number_format($noPayDeduction, 2, '.', ''),
            'attendance_penalty' => (float) number_format($attendancePenalty, 2, '.', ''),
            'overtime_pay' => (float) number_format($overtimePay, 2, '.', ''),
            'holiday_pay' => (float) number_format($holidayPay, 2, '.', ''),
            'offday_pay' => (float) number_format($offdayPay, 2, '.', ''),
            'worked_salary' => (float) number_format($workedSalary, 2, '.', ''),
            'epf_rates' => $employee->salary->epf_etf_liable ? EpfRate::all() : [],
            'attendance_bonus' => (float) number_format($attendanceBonusAmount, 2, '.', ''),
        ];

    }

    function calculateProRatedSalary($basicSalary, $daysInMonth, $workingDays) {
        return ($basicSalary / $daysInMonth) * $workingDays;
    }
    
    function calculateLeaveDeduction($basicSalary, $workingHours, $totalExcessLeaveHours) {
        $hourlyRate = $basicSalary / $workingHours;
        return $hourlyRate * $totalExcessLeaveHours;
    }

    function calculateNoPayDeduction($basicSalary, $workingHours, $noPayHours) {
        $hourlyRate = $basicSalary / $workingHours;
        return $hourlyRate * $noPayHours;
    }
    
    function calculateAttendancePenalty($basicSalary, $workingHours, $lateHours, $earlyLeavingHours) {
        $hourlyRate = $basicSalary / $workingHours;
        return $hourlyRate * ($lateHours + $earlyLeavingHours);
    }

    function calculateOvertimePay($hourlyRate, $overtimeHours, $otRate) {
        return $hourlyRate * $overtimeHours * $otRate;
    }

    function calculateHolidayPay($holidayHours, $hourlyRate, $holidayRate) {
        return $holidayHours * $hourlyRate * $holidayRate;
    }

    function calculateOffdayPay($offdayHours, $hourlyRate, $offdayRate) {
        return $offdayHours * $hourlyRate * $offdayRate;
    }

    public function generateSalarySheet($id): BinaryFileResponse
    {
        try {
            $salary = Salary::with('payroll', 'employee.company', 'employee.department', 'employee.designation', 'employee.salary', 'employee.salary_additions.salary_addition_type', 'employee.salary_deductions.salary_deduction_type', 'employee.attendance')->find($id);
            
            $startOfMonth = Carbon::createFromDate($salary->payroll->year, $salary->payroll->month, 1)->startOfMonth();
            $endOfMonth = Carbon::createFromDate($salary->payroll->year, $salary->payroll->month, 1)->endOfMonth();
            $employee_details = [
                'emp_no' => $salary->employee->emp_no,
                'name' => $salary->employee->name_with_initials,
                'department' => $salary->employee->department?->name,
                'designation' => $salary->employee->designation?->name,
                'pay_date' => $salary->pay_date,
                'joining_date' => $salary->employee->doj,
                'days_worked' => $salary->employee->attendance->whereBetween('attendance_date', [$startOfMonth, $endOfMonth])->where('status', 'approved')->count(),
                'bank' => $salary->employee->bank_account?->bank->name,
                'account_name' => $salary->employee->bank_account?->bank_holder_name,
                'account_number' => $salary->employee->bank_account?->bank_account_number,
            ];
    
            $items = [
                ['description' => 'Basic Salary', 'earnings' => $salary->basic_salary, 'deductions' => null],
                ['description' => 'Fixed Additions', 'earnings' => $salary->fixed_additions_total, 'deductions' => null],
                ['description' => 'Variable Additions', 'earnings' => $salary->variable_additions_total, 'deductions' => null],
                ['description' => 'Overtime', 'earnings' => $salary->overtime_pay, 'deductions' => null],
                ['description' => 'Fixed Deductions', 'earnings' => null, 'deductions' => $salary->fixed_deductions_total],
                ['description' => 'Variable Deductions', 'earnings' => null, 'deductions' => $salary->variable_deductions_total],
                ['description' => 'No Pay', 'earnings' => null, 'deductions' => $salary->no_pay],
                ['description' => 'Loan', 'earnings' => null, 'deductions' => $salary->loan],
                ['description' => 'EPF 8%', 'earnings' => null, 'deductions' => $salary->epf_contribution_employee],
            ];
    
            $gross_earnings = collect($items)->whereNotNull('earnings')->sum('earnings');
            $total_deductions = collect($items)->whereNotNull('deductions')->sum('deductions');
            $home_taken_salary = $salary->net_salary;
            $epf_employer = $salary->epf_contribution_employer;
            $etf_employer = $salary->etf_contribution_employer;
            $total_pay = $home_taken_salary + $epf_employer + $etf_employer;
            $month = Carbon::createFromDate($salary->payroll->year, $salary->payroll->month, 1)->format('F Y');
    
            $pdf = Pdf::loadView('hr::payroll.salary-sheet.template', compact(
                'employee_details', 'items', 'gross_earnings', 'total_deductions', 
                'home_taken_salary', 'epf_employer', 'etf_employer', 'total_pay', 'month'
            ));
    
            $directory = storage_path('app/public/hr/salary_sheets');

            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $filePath = $directory . "/salary_sheet_{$id}.pdf";
            $pdf->save($filePath);
    
            // return $pdf->download("salary_sheet_{$id}.pdf");
            if (!file_exists($filePath)) {
                abort(404, 'Salary sheet not found');
            }
    
            return response()->file($filePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="salary_sheet_' . $id . '.pdf"',
            ]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function finalSalaryReport(Request $request)
    {
        try {
            $salary = Salary::with('employee.bank_account.bank', 'employee.bank_account.bank_branch', 'company', 'salaryTransactions')
                ->when($request->has('company_id'), function ($query) use ($request) {
                    $query->whereHas('employee', function ($query) use ($request) {
                        $query->where('company_id', $request->company_id);
                    });
                })
                ->when($request->has('month'), function ($query) use ($request) {
                    $query->where('month', $request->month);
                })
                ->when($request->has('year') && $request->year != '', function ($query) use ($request) {
                    $query->where('year', $request->year);
                })
                ->where('status', 'paid')
                ->get();

            $finalSalary = [];
            foreach ($salary as $item) {
                $finalSalary[] = [
                    'employee' => $item->employee,
                    'period' => Carbon::create()->month($item->month)->format('F') . ' ' . $item->year,
                    'paid_types' => $item->paid_types,
                    'bank_code' => $item->paid_types == 'bank' ? $item->employee->bank_account?->bank->code : '-',
                    'bank' => $item->paid_types == 'bank' ? $item->employee->bank_account?->bank->name : '-',
                    'branch_code' => $item->paid_types == 'bank' ? $item->employee->bank_account?->bank_branch->code : '-',
                    'branch' => $item->paid_types == 'bank' ? $item->employee->bank_account?->bank_branch->name : '-',
                    'account_no' => $item->paid_types == 'bank' ? $item->employee->bank_account?->bank_account_number : '-',
                    'gross_salary' => number_format($item->gross_salary,2),
                    'net_salary' => number_format($item->net_salary,2),
                    'epf_contribution_employer' => $item->epf_contribution_employer,
                    'etf_contribution_employer' => $item->etf_contribution_employer,
                    'total_salary' => number_format(($item->net_salary + $item->epf_contribution_employer + $item->etf_contribution_employer),2),
                ];
            }

            return response()->json($finalSalary, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
