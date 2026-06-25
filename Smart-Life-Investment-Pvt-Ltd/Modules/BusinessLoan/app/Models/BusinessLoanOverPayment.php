<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\BusinessLoan\Database\factories\BusinessLoanOverPaymentFactory;

class BusinessLoanOverPayment extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'amount',
        'receipt_no',
        'date',
    ];
    protected $table = 'business_loan_over_payments';

    /**
     * Get the user that owns the GroupLoanOverPayment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(BusinessLoanFacilityDetails::class, 'facility_id');
    }
}
