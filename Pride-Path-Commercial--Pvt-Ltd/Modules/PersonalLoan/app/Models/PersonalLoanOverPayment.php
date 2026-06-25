<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\PersonalLoan\Database\factories\PersonalLoanOverPaymentFactory;

class PersonalLoanOverPayment extends Model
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
    protected $table = 'personal_loan_over_payments';

    /**
     * Get the user that owns the GroupLoanOverPayment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(PersonalLoanFacilityDetails::class, 'facility_id');
    }
}
