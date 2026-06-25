<?php

namespace Modules\GroupLoan\app\Models;

use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\GroupLoan\Database\factories\GroupLoanPosPaymentFactory;

class GroupLoanPosPayment extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'amount',
        'date_time',
        'remarks',
        'facility_id',
        'user_id',
        'status',
        'reject_request_reason',
        'reject_request_user',
        'request_approved_user',
        'request_approved_comment',
        'request_reject_user',
        'request_reject_comment',
        'request_date',
        'approved_date',
        'reject_date',
    ];
    protected $table = 'group_loan_pos_payments';

    public function facility()
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user that owns the GroupLoanPosPayment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function reject_request(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reject_request_user', 'id');
    }

    /**
     * Get the user that owns the GroupLoanPosPayment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */

     /**
      * Get the user that owns the GroupLoanPosPayment
      *
      * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
      */
     public function request_approved_user(): BelongsTo
     {
         return $this->belongsTo(User::class, 'request_approved_user', 'id');
     }
}
