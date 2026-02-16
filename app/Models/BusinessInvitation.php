<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessInvitation extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'email',
        'business_id',
        'role',
        'token',
        'status',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
