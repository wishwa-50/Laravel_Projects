<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\ActivityLogHistory;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Modules\GroupLoan\app\Models\SavingAccountDailyIntrest;
use Modules\GroupLoan\app\Models\SavingAccountTransaction;

class ClearActivityLogHistory extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:activity-log';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync activity logs to history and clear old records.';
    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $this->info('Starting activity log synchronization...');
            $this->info($this->description);
            DB::beginTransaction();
            $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
            $endOfMonth = Carbon::now()->endOfMonth()->toDateString();
            $data = ActivityLog::whereBetween('created_at',[$startOfMonth, $endOfMonth])->get();
            $this->output->progressStart(count($data));
            $totalLogs =  $data->count();
            if (count($data) === 0) {
                $this->info('No activity logs found for this month.');
                DB::rollBack();
                return;
            }
            foreach ($data as $log) {
                ActivityLogHistory::create([
                    'user_id' => $log->user_id,
                    'model_id' => $log->model_id,
                    'model_type' => $log->model_type,
                    'action' => $log->action,
                    'old_data' => $log->old_data,
                    'new_data' => $log->new_data,
                    'history_created_at' => $log->created_at,
                    'history_updated_at' => $log->updated_at,
                ]);
                $this->output->progressAdvance();
                $log->delete();
            }
            $this->output->progressFinish();
            DB::commit();
            $this->info("Successfully synchronized {$totalLogs} activity logs.");
        } catch (\Throwable $th) {
            $this->error($th->getMessage());
            DB::rollBack();
        }
    }
}
