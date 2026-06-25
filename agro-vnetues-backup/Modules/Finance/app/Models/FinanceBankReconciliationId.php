<?php

namespace Modules\Finance\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Finance\Database\factories\FinanceBankReconciliationIdFactory;

class FinanceBankReconciliationId extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'reconciliation_id',
        'gl_transaction_id',
    ];
    
    public function reconciliation()
    {
        return $this->belongsTo(FinanceBankReconciliation::class, 'reconciliation_id');
    }

    public function gl_transaction_ids()
    {
        return $this->belongsTo(FinanceGlTransaction::class, 'gl_transaction_id');
    }
}
