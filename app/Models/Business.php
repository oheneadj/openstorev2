<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Business extends Model
{
    use HasFactory, \App\Models\Traits\HasRouteUlid;

    protected $fillable = [
        'name',
        'slug',
        'owner_id',
        'address',
        'location',
        'phone_number',
        'phone_verified_at',
        'description',
        'document_path',
        'is_approved',
        'verification_code',
        'verification_code_expires_at',
        'is_suspended',
        'suspension_reason',
        'verified_at',
        'verification_status',
        'ulid',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'is_suspended' => 'boolean',
        'phone_verified_at' => 'datetime',
        'verification_code_expires_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    // Status Constants
    const STATUS_UNVERIFIED = 'unverified';
    const STATUS_PENDING = 'pending';
    const STATUS_VERIFIED = 'verified';
    const STATUS_REJECTED = 'rejected';
    const STATUS_SUSPENDED = 'suspended';

    // Relationships

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps();
    }

    // Resources

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(BusinessDocument::class);
    }

    // Scopes

    public function scopePendingVerification($query)
    {
        return $query->where('verification_status', self::STATUS_PENDING);
    }

    public function scopeActive($query)
    {
        return $query->where('verification_status', self::STATUS_VERIFIED);
    }

    public function scopeSuspended($query)
    {
        return $query->where('verification_status', self::STATUS_SUSPENDED);
    }
}
