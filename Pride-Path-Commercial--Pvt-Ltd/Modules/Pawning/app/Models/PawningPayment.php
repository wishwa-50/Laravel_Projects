<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Pawning\Database\factories\PawningPaymentFactory;

class PawningPayment extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
    'loan_id',
    'payment_amount',
    'created_date',
    'created_user_id',
    'payment_status',
    'remark',
    'cancel_reason',
    'cancel_approved_user',
    'cancel_user',
    'cancel_approved_user_comment',
    'receipt_status',
    'cash_register_id',
    'receipt_no'
    ];

    protected $table = 'pawning_payments';
    public function loan(): BelongsTo
    {
        return $this->belongsTo(PawningLoan::class, 'loan_id');
    }
    /**
     * Get the user that owns the Payment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function cancel_user_name(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancel_user', 'id');
    }
    public function cancel_approved_user_name(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancel_approved_user', 'id');
    }
}
