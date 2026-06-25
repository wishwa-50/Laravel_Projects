<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\PersonalLoan\Database\factories\PersonalLoanPaymentCancelFactory;

class PersonalLoanPaymentCancel extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'receipt_no_id',
        'receipt_amount',
        'status',
        'request_user_remark',
        'request_user_id',
        'request_ip',
        'approved_user_remark',
        'approved_user_id',
        'approved_ip',
        'reject_ip',
        'reject_user_id',
        'reject_user_remark',
    ];
    protected $table = 'personal_loan_payment_cancels';

    public function facility(): BelongsTo
    {
        return $this->belongsTo(PersonalLoanFacilityDetails::class,'facility_id');
    }
    public function payment(): BelongsTo
    {
        return $this->belongsTo(PersonalLoanPayment::class,'receipt_no_id');
    }
    /**
     * Get the user that owns the GroupLoanPaymtCancel
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function request_user(): BelongsTo
    {
        return $this->belongsTo(User::class,'request_user_id');
    }
}
