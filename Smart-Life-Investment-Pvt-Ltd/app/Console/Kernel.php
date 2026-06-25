<?php

namespace App\Console;

use App\Jobs\ClearActivityLogHistoryJob;
use App\Services\CronJobLogService;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;
use Modules\Admin\app\Jobs\CalculateDailyCompulsorySavingInterest;
use Modules\Admin\app\Jobs\PostMonthlyCompulsorySavingInterest;
use Modules\BusinessLoan\app\Jobs\BusinessLoanDayEndJob;
use Modules\BusinessLoan\app\Models\BusinessLoanDayEnd;
use Modules\GroupLoan\app\Jobs\CalculateDailySavingAccountInterest;
use Modules\GroupLoan\app\Jobs\GroupLoanDayEndJob;
use Modules\GroupLoan\app\Jobs\PostMonthlySavingAccountInterest;
use Modules\GroupLoan\app\Models\GroupLoanDayEnd;
use Modules\Hr\app\Models\MonthEnd;
use Modules\Leasings\app\Jobs\LeasingDayEndJob;
use Modules\Leasings\app\Models\LeasingDayEnd;
use Modules\PersonalLoan\app\Jobs\PersonalLoanDayEndJob;
use Modules\PersonalLoan\app\Models\PersonalLoanDayEnd;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param \Illuminate\Console\Scheduling\Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $micro_day_end = GroupLoanDayEnd::where('date', date("Y-m-d"))->whereNull('error_message')->exists();
        $business_day_end = BusinessLoanDayEnd::where('date', date("Y-m-d"))->whereNull('error_message')->exists();
        // $personal_day_end = PersonalLoanDayEnd::where('date', date("Y-m-d"))->whereNull('error_message')->exists();
        // $leasing_day_end = LeasingDayEnd::where('date', date("Y-m-d"))->whereNull('error_message')->exists();

        // $schedule->job(new CalculateDailyCompulsorySavingInterest)->dailyAt('22:00');
        // $schedule->job(new PostMonthlyCompulsorySavingInterest)->lastDayOfMonth('22:00');
        $schedule->command('run:saving-account-interest')->dailyAt('20:00');
        $schedule->command('run:monthly-saving-account-interest')->lastDayOfMonth('22:30');
        $schedule->command('run:clear-activity-log-history')->monthlyOn(1, '00:00');
        $schedule->command('fixed-asset:depreciation')->dailyAt('02:15')
            ->before(fn () => app(CronJobLogService::class)->start('fixed-asset:depreciation'))
            ->after(fn () => app(CronJobLogService::class)->success('fixed-asset:depreciation'))
            ->onFailure(fn () => app(CronJobLogService::class)->fail('fixed-asset:depreciation'));
        $schedule->command('process:scheduled-payments')->dailyAt('05:30');
        if (!$micro_day_end) {
            $schedule->command('run:day-end-job')->dailyAt('23:00');
        }
        if(!$business_day_end){
             $schedule->command('run:day-end-business-job')->dailyAt('23:20');
            // $schedule->job(new BusinessLoanDayEndJob(date("Y-m-d")))->dailyAt('23:20');
        }
        // if(!$personal_day_end){
        //     $schedule->job(new PersonalLoanDayEndJob(date("Y-m-d")))->dailyAt('23:30');
        // }
        // if(!$leasing_day_end){
        //     $schedule->job(new LeasingDayEndJob(date("Y-m-d")))->dailyAt('23:40');
        // }
        $month_end = MonthEnd::where('schedule_date', date("Y-m-d"))->where('status', 'pending')->exists();
        if ($month_end) {
            $schedule->command('attendance:month-end')->dailyAt('00:30');
        }
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
