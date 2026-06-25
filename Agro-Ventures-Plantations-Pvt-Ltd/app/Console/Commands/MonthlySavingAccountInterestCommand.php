<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\GroupLoan\app\Jobs\GroupLoanDayEndJob;
use Modules\GroupLoan\app\Jobs\PostMonthlySavingAccountInterest;

class MonthlySavingAccountInterestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:monthly-saving-account-interest';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Start the monthly saving account interest calculation job';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        dispatch_sync(new PostMonthlySavingAccountInterest());
    }
}
