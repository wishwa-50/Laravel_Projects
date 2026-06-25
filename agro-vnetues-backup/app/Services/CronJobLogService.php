<?php

namespace App\Services;

use Carbon\Carbon;
use Modules\Admin\app\Models\CronJobLog;

class CronJobLogService
{
    public function start(string $jobName): void
    {
        CronJobLog::create([
            'job_name' => $jobName,
            'last_run_at' => Carbon::now(), 
            'last_status' => 'running'
        ]);
    }

    public function success(string $jobName): void
    {
        CronJobLog::where('job_name', $jobName)->latest()->update([
            'last_status' => 'success',
            'last_run_at' => Carbon::now(),
        ]);
    }

    public function fail(string $jobName): void
    {
        CronJobLog::where('job_name', $jobName)->latest()->update([
            'last_status' => 'failed',
            'last_run_at' => Carbon::now(),
        ]);
    }
}
