<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Hr\app\Services\MonthEndService;

class AttendanceMonthEnd extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:month-end';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark leave attendance for employees with missing attendance records for the previous month';

    protected MonthEndService $attendanceService;
    /**
     * Execute the console command.
     */

    public function __construct(MonthEndService $attendanceService)
    {
        parent::__construct();
        $this->attendanceService = $attendanceService;
    }

    public function handle()
    {
        $this->attendanceService->markLeaveForMissingAttendance();
        $this->info('Leaves marked for employees with missing attendance.');
    }
}
