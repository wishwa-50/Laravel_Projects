<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\GroupLoan\Database\factories\GroupLoanOverPaymentFactory;

class GroupLoanOverPayment extends Model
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
    protected $table = 'group_loan_over_payments';

    /**
     * Get the user that owns the GroupLoanOverPayment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id');
    }

}
