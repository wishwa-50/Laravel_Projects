<?php

namespace App\Traits;

use App\Models\Api\V1\ActionLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    public static function bootLogsActivity()
    {
        static::created(function ($model) {
            $model->logAction('created');
        });

        static::updated(function ($model) {
            $model->logAction('updated');
        });

        static::deleted(function ($model) {
            $model->logAction('deleted');
        });
    }

    public function logAction(string $action, ?string $customDescription = null)
    {

        $user = Auth::user();
        $description = $customDescription ?: ucfirst(class_basename($this))." was {$action}";

        if ($action === 'updated') {
            $changes = $this->getChanges();
            $description .= ' Changes: '.json_encode($changes);
        }

        $this->actionLogs()->create([
            'action' => $action,
            'description' => $description,
            'user_id' => $user->id ?? null,
            'ip_address' => Request::ip() ?? null,
            'device' => 'need to handle',
        ]);
    }

    public function actionLogs()
    {
        return $this->morphMany(ActionLog::class, 'loggable');
    }
}
