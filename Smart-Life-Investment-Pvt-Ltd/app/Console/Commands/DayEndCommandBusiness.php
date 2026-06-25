<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\BusinessLoan\app\Jobs\BusinessLoanDayEndJob;
use Modules\GroupLoan\app\Jobs\GroupLoanDayEndJob;

class DayEndCommandBusiness extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:day-end-business-job';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Start the day end job for Business  loan module';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        dispatch_sync(new BusinessLoanDayEndJob(date("Y-m-d")));
    }
}
