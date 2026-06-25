<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\HolidayCalender;
use Modules\Finance\app\Services\InterBranchCreateService;
use Modules\GroupLoan\app\Jobs\GroupLoanDayEndJob;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanOverPayment;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;
use Modules\GroupLoan\app\Traits\AmortizationScheduleTrait;
use Modules\GroupLoan\app\Traits\CalulateDebitRundOverPayment;
use Modules\GroupLoan\app\Traits\CompulsorySavings;
use Modules\GroupLoan\app\Traits\DefaultCalculationTrait;
use Modules\GroupLoan\app\Traits\GetLoanDueBlance;
use Modules\GroupLoan\app\Traits\GetLoanScheduleForMigration;
use Modules\GroupLoan\app\Traits\PaymentTransaction;
use Modules\GroupLoan\app\Traits\PaymnetCalaculation;
use Modules\GroupLoan\app\Traits\PaymnetMigrationTrait;

class InterBranchCreate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:create-inter_branch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Starting Create Inter Branch GL Accounts...........';

    /**
     * Execute the console command.
     */
    protected $InterBranchCreateService;

    public function __construct(InterBranchCreateService $InterBranchCreateService)
    {
        parent::__construct();
        $this->InterBranchCreateService = $InterBranchCreateService;
    }

    public function handle()
    {
        try {
            $branches = Branch::all();
            foreach ($branches as $branch) {
                $interBranchCreateService = $this->InterBranchCreateService->create($branch->id);
            }
            $this->info('Inter-branch GL accounts created successfully.');
        } catch (\Throwable $th) {
            Log::error('Error creating Inter-Branch GL accounts: ' . $th->getMessage());
            $this->error('Failed to create Inter-Branch GL accounts.');
        }
    }
}
