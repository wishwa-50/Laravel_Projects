<?php

namespace App\Models\Api\V1;

use App\Enums\ExpenseStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'expense_type_id',
        'amount',
        'date',
        'remarks',
        'status',
    ];

    protected $casts = [
        'status' => ExpenseStatus::class,
    ];

    /**
     * Get the user that owns the Expense
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(ExpensesType::class);
    }
}
