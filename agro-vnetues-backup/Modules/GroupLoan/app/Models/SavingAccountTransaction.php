<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\GroupLoan\Database\factories\SavingAccountTransactionFactory;

class SavingAccountTransaction extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'source',
        'transaction_code',
        'account_id',
        'date',
        'type',
        'credit',
        'debit',
        'description',
        'amount',
        'balance',
        'ref_no',
        'created_by',
        'cash_register_id',
    ];

    protected $table = 'saving_account_transactions';
    public static function boot()
    {
        parent::boot();
        static::creating(function ($transaction) {
            $latestTransaction = SavingAccountTransaction::latest('id')->first();
            if ($latestTransaction) {
                $latestTransactionId = $latestTransaction->id + 1;
            } else {
                $latestTransactionId = 1;
            }
            $transaction->transaction_code = 'TRCODE-' . str_pad($latestTransactionId, 3, '0', STR_PAD_LEFT) . '-' . now()->format('YmdHis');
        });
    }
    /**
     * Get the user that owns the SavingAccountTransaction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(SavingAccount::class, 'account_id', 'id');
    }

    /**
     * Get the user that owns the SavingAccountTransaction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function created_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
