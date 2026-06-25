<?php

namespace App\Models\Api\V1;

use App\Enums\ExpenseTypeStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpensesType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
    ];

    protected $casts = [
        'status' => ExpenseTypeStatus::class,
    ];
}
