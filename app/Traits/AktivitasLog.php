<?php

namespace App\Traits;

use App\Services\AktivitasLogService;

trait AktivitasLog
{
    
    public static function bootAktivitasLog()
    {
        static::created(function ($model) {
            AktivitasLogService::log(
                'create',
                class_basename($model),
                $model->id,
                "Menambah " . strtolower(class_basename($model)) . " baru",
                null,
                $model->toArray()
            );
        });

        static::updated(function ($model) {
            $changes = $model->getChanges();
            if (!empty($changes)) {
                AktivitasLogService::log(
                    'update',
                    class_basename($model),
                    $model->id,
                    "Memperbarui " . strtolower(class_basename($model)),
                    $model->getOriginal(),
                    $model->toArray()
                );
            }
        });

        static::deleted(function ($model) {
            AktivitasLogService::log(
                'delete',
                class_basename($model),
                $model->id,
                "Menghapus " . strtolower(class_basename($model)),
                $model->toArray(),
                null
            );
        });
    }
}
