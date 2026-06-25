<?php

namespace Modules\Finance\app\Traits;

use Modules\Finance\app\Models\FinanceAuditTrail;

trait Auditable
{
    public static function bootAuditable()
    {
        foreach (['created', 'updated', 'deleted'] as $event) {
            static::$event(function ($model) use ($event) {
                $changes = [
                    'event' => $event,
                    'model' => get_class($model),
                    'model_id' => $model->id,
                    'user_id' => auth()->id(),
                    'ip_address' => request()->ip(),
                    'old_values' => $event === 'updated' ? json_encode($model->getOriginal()) : null,
                    'new_values' => $event !== 'deleted' ? json_encode($model->getDirty()) : null,
                ];

                FinanceAuditTrail::create($changes);
            });
        }
    }
}
