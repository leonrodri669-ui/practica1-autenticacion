<?php

namespace App\Traits;

use App\Models\Audit;

trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function ($model) {

            self::storeAudit(
                'create',
                $model,
                null,
                $model->toArray()
            );
        });

        static::updated(function ($model) {

            self::storeAudit(
                'update',
                $model,
                $model->getOriginal(),
                $model->getChanges()
            );
        });

        static::deleted(function ($model) {

            self::storeAudit(
                'delete',
                $model,
                $model->toArray(),
                null
            );
        });
    }

    private static function storeAudit(
        $action,
        $model,
        $oldValues,
        $newValues
    ) {

        Audit::create([

            'user_id' =>
                auth()->id(),

            'user_name' =>
                auth()->user()?->name
                ?? 'Sistema',

            'action' => $action,

            'model_type' =>
                class_basename($model),

            'model_id' =>
                $model->id,

            'old_values' =>
                $oldValues,

            'new_values' =>
                $newValues,

            'ip_address' =>
                request()->ip(),
        ]);
    }
}