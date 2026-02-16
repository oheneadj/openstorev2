<?php

namespace App\Models\Traits;

use Illuminate\Support\Str;

trait HasRouteUlid
{
    protected static function bootHasRouteUlid()
    {
        static::creating(function ($model) {
            if (empty($model->ulid)) {
                $model->ulid = (string) strtolower(Str::ulid());
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'ulid';
    }
}
