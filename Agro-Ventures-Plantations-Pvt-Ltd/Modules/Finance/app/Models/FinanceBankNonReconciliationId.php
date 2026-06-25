<?php

namespace Modules\Finance\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Finance\Database\factories\FinanceBankNonReconciliationIdFactory;

class FinanceBankNonReconciliationId extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'reconciliation_id',
        'gl_transaction_id',
    ];
    
}
