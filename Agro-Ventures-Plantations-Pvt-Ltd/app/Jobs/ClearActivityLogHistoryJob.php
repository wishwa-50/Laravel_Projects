<?php

namespace App\Jobs;

use App\Models\ActivityLog;
use App\Models\ActivityLogHistory;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ClearActivityLogHistoryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        DB::beginTransaction();

        try {
            $startOfMonth = Carbon::now()->subMonth()->startOfMonth()->toDateTimeString();
            $endOfMonth = Carbon::now()->subMonth()->endOfMonth()->toDateTimeString();
            $data = ActivityLog::whereBetween('created_at', [$startOfMonth, $endOfMonth])->get();
            if (count($data) === 0) {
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
                $log->delete();
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Failed to sync activity logs', ['error' => $th->getMessage()]);
        }
    }
}
