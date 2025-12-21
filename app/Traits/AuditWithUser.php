<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait AuditWithUser
{
    public static function bootAuditWithUser()
    {
        static::creating(function ($model) {
            if (Auth::check() && $model->isFillable('created_by')) {
                $model->created_by = Auth::user()->id;
            }
            if (Auth::check() && $model->isFillable('updated_by')) {
                $model->updated_by = Auth::user()->id;
            }
        });

        static::updating(function ($model) {
            if (Auth::check() && $model->isFillable('updated_by')) {
                $model->updated_by = Auth::user()->id;
            }
        });

        static::deleting(function ($model) {
            if (method_exists($model, 'isForceDeleting') && !$model->isForceDeleting()) {
                if (Auth::check() && $model->isFillable('deleted_by')) {
                    $model->deleted_by = Auth::user()->id;
                    $model->save();
                }
            }
        });
    }
}
