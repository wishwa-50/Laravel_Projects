<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\GroupLoan\Database\factories\SavingAccountDailyIntrestFactory;

class SavingAccountDailyIntrest extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'transaction_code',
        'account_id',
        'date',
        'interest_amount',
        'current_balance',
    ];
    protected $table = 'saving_account_daily_intrests';
    public static function boot()
    {
        parent::boot();
        static::creating(function ($transaction) {
            $latestTransaction = SavingAccountDailyIntrest::latest('id')->first();
            if ($latestTransaction) {
                $latestTransactionId = $latestTransaction->id + 1;
            } else {
                $latestTransactionId = 1;
            }
            $transaction->transaction_code = 'TRINTCODE-' . str_pad($latestTransactionId, 3, '0', STR_PAD_LEFT) . '-' . now()->format('YmdHis');
        });
    }
    public function account(): BelongsTo
    {
        return $this->belongsTo(SavingAccount::class, 'account_id', 'id');
    }
}
