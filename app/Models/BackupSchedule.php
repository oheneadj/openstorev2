<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BackupSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'frequency',
        'scheduled_at',
        'time',
        'last_run_at',
        'is_active',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'last_run_at' => 'datetime',
        'is_active' => 'boolean',
    ];
}
