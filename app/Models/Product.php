<?php

namespace App\Models;

use App\Enums\ProductMaterial;
use App\Enums\ProductType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory, SoftDeletes, \Spatie\Activitylog\Traits\LogsActivity, \App\Traits\BelongsToTenant, \App\Models\Traits\HasRouteUlid;

    public function getActivitylogOptions(): \Spatie\Activitylog\LogOptions
    {
        return \Spatie\Activitylog\LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $fillable = [
        'name',
        'category_id',
        'type', // Keep for backward compatibility during migration, remove later
        'material',
        'description',
        'sku',
        'cost_price',
        'selling_price',
        'quantity_in_stock',
        'photo',
        'user_id',
        'ulid',
        'attributes',
    ];

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    protected $casts = [
        'type' => ProductType::class,
        'material' => ProductMaterial::class,
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'quantity_in_stock' => 'integer',
        'attributes' => 'array',
    ];

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function getProfitAttribute()
    {
        return $this->selling_price - $this->cost_price;
    }
}
