<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\GroupLoan\app\Jobs\CalculateDailySavingAccountInterest;
use Modules\GroupLoan\app\Jobs\GroupLoanDayEndJob;

class DailySavingAccountInterestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:saving-account-interest';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Start the daily saving account interest calculation job';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        dispatch_sync(new CalculateDailySavingAccountInterest());
    }
}
