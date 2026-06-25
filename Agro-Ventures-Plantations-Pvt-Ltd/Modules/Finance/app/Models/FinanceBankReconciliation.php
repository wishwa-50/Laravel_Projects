<?php

namespace Modules\Finance\app\Models;

use App\Models\Traits\UserActivityLogger;
use Database\factories\FinanceBankReconciliationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinanceBankReconciliation extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'branch_id',
        // 'from_date',
        'to_date',
        'bank_id',
        'bank_account_id',
        'ledger_balance',
        'system_bank_balance',
        'statement_balance',
        'difference',
        'previous_reconcilied',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function bank_account()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function transactions()
    {
        return $this->hasMany(FinanceBankReconciliationId::class, 'reconciliation_id');
    }

    public function nonReconciledTransactions()
    {
        return $this->hasMany(FinanceBankNonReconciliationId::class, 'reconciliation_id');
    }
}
