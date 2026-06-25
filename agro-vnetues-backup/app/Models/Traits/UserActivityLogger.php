<?php

namespace App\Models\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

trait UserActivityLogger
{
    public static function bootUserActivityLogger()
    {
        foreach (static::getLoggableEvents() as $event) {
            static::$event(function ($model) use ($event) {
                $model->logUserActivity($event);
            });
        }
    }

    protected static function getLoggableEvents()
    {
        return ['created', 'updated', 'deleted'];
    }

    public function logUserActivity($event)
    {
        try {
            $changes = $this->getDirty();
            $newData = [];
            if (!empty($changes)) {
                $newData = Arr::only($this->getAttributes(), array_keys($changes));
            }
            $data = [
                'user_id' => auth()->user() ? auth()->user()->id : null,
                'model_id' => $this->id ? $this->id : $this->getKey(),
                'model_type' => get_class($this),
                'action' => $event,
                'old_data' => json_encode($this->getOriginal()),
                'new_data' => json_encode($newData),
                'created_at' => now(),
                'updated_at' => now(),
            ];
            ActivityLog::create($data);
        } catch (\Throwable $th) {
            dd($th);
        }
    }
}
