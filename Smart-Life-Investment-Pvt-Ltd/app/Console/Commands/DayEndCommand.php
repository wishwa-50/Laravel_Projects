<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\GroupLoan\app\Jobs\GroupLoanDayEndJob;

class DayEndCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:day-end-job';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Start the day end job for group loan module';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        dispatch_sync(new GroupLoanDayEndJob(date("Y-m-d")));
    }
}
