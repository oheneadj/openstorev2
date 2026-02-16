<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'type',
        'path',
        'original_name',
        'mime_type',
        'size',
        'status',
        'feedback',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'size' => 'integer',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
