<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\BusinessLoan\Database\factories\BusinessLoanProductHasChargesFactory;

class BusinessLoanProductHasCharges extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'charge_id',
        'value',
        'value_type',
    ];
    protected $table = 'business_loan_product_has_charges';
    public function charge(): BelongsTo
    {
        return $this->belongsTo(LoanChargesType::class, 'charge_id', 'id');
    }
}
