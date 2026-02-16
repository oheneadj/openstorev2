<?php

namespace App\Observers;

use App\Models\Business;
use App\Models\Category;

class BusinessObserver
{
    /**
     * Handle the Business "created" event.
     */
    public function created(Business $business): void
    {
        Category::withoutGlobalScope('tenant')->firstOrCreate(
            [
                'business_id' => $business->id,
                'name' => 'Uncategorized',
            ],
            [
                'slug' => 'uncategorized-' . $business->id,
                'description' => 'Default category for products.',
                'user_id' => $business->owner_id,
                'is_default' => true,
            ]
        );
    }
}
