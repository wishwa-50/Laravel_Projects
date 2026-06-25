<?php

namespace App\Console\Commands;

use App\Jobs\ClearActivityLogHistoryJob;
use Illuminate\Console\Command;
use Modules\GroupLoan\app\Jobs\GroupLoanDayEndJob;

class ClearActivityLogHistoryCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:clear-activity-log-history';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear activity log history';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        dispatch_sync(new ClearActivityLogHistoryJob());
    }
}
