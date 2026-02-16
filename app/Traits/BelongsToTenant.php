<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToTenant
{
    /**
     * The "booted" method of the model.
     */
    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (Auth::check()) {
                if (Auth::user()->current_business_id) {
                    $builder->where($builder->getModel()->getTable() . '.business_id', Auth::user()->current_business_id);
                } else {
                    // Safety: if logged in but no business context, show nothing for tenant-scoped resources
                    $builder->whereNull('id'); 
                }
            }
        });

        static::creating(function ($model) {
            if (Auth::check() && Auth::user()->current_business_id && !isset($model->business_id)) {
                $model->business_id = Auth::user()->current_business_id;
                
                // Set user_id if column exists (audit trail)
                if (\Illuminate\Support\Facades\Schema::hasColumn($model->getTable(), 'user_id')) {
                     $model->user_id = Auth::id();
                }
            }
        });
    }

    public function business(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Business::class);
    }

    /**
     * Get the user that created the resource.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
