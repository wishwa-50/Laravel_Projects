<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Pawning\Database\factories\LoanEnhanceRequestFactory;

class LoanEnhanceRequest extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'loan_id',
        'product_id',
        'period_id',
    ];

    /**
     * Get the user that owns the LoanEnhanceRequest
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function loan(): BelongsTo
    {
        return $this->belongsTo(PawningLoan::class, 'loan_id');
    }
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'loan_id');
    }
}
