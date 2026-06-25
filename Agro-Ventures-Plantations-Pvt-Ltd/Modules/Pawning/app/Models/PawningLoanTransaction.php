<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Pawning\Database\factories\PawningLoanTransactionFactory;

class PawningLoanTransaction extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
       'loan_id',
        'transaction_amount',
        'capital_amount',
        'interest_amount',
        'default_amount',
        'od_amount',
        'early_settlement_fee',
        'receipt_no',
        'transaction_type',
        'created_date',
        'created_user_id',
        'transaction_status',
        'remark',
        'receipt_status',
        'latter_charge',
        'other_charge',
        'remaining_od',
        'remaining_intrest',
        'over_payments',
    ];
    public function loan(): BelongsTo
    {
        return $this->belongsTo(PawningLoan::class, 'loan_id');
    }

    public function created_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_user_id');
    }
    public function payment(): BelongsTo
    {
        return $this->belongsTo(PawningPayment::class, 'receipt_no','id');
    }
}
