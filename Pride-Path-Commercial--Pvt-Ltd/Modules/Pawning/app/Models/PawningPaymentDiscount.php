<?php

namespace Modules\Pawning\app\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Pawning\Database\factories\PawningPaymentDiscountFactory;

class PawningPaymentDiscount extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'loan_id',
        'discount_amount',
        'interest_discount_amount',
        'od_discount_amount',
        'status',
        'created_date',
        'created_user_id',
        'discount_status',
        'remark',
        'approved_remark',
        'approved_user',
        'reject_user',
        'loan_id',
    ];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(PawningLoan::class, 'loan_id');
    }


    /**
     * Get the user that owns the PawningPaymentDiscount
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_user_id', 'id');
    }

    /**
     * Get the user that owns the PawningPaymentDiscount
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function approved_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_user', 'id');
    }
    /**
     * Get the user that owns the PawningPaymentDiscount
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */    public function rejected_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reject_user', 'id');
    }

}
