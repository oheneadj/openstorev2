<?php

namespace App\Models;

use App\Enums\ExpenseCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory, SoftDeletes, \App\Traits\BelongsToTenant, \App\Models\Traits\HasRouteUlid;

    protected $fillable = [
        'category',
        'amount',
        'description',
        'expense_date',
        'receipt',
        'user_id',
        'ulid',
    ];

    protected $casts = [
        'category' => ExpenseCategory::class,
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];
}
