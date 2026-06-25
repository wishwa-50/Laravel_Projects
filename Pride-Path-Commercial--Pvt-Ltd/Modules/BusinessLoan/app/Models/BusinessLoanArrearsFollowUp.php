<?php

namespace Modules\BusinessLoan\app\Models;

use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User;
use Modules\BusinessLoan\Database\factories\BusinessLoanCustomerFollowUpFactory;

class BusinessLoanArrearsFollowUp extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'reminder_date',
        'comment',
        'recOff_id',
        'created_by',
        'updated_by',
        'next_follw_date',
    ];

    protected $table = 'business_loan_arrears_follow_ups';

    /**
     * Get the user that owns the BusinessLoanCustomerFollowUp
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(BusinessLoanFacilityDetails::class, 'facility_id', 'id');
    }

    /**
     * Get the user that owns the BusinessLoanCustomerFollowUp
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function offzrec()
    {
        return $this->belongsTo(User::class, 'recOff_id');
    }
}
