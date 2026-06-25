<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\PersonalLoan\Database\factories\PersonalLoanCustomerFollowUpFactory;

class PersonalLoanCustomerFollowUp extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'reminder_date',
        'comment',
        'created_by',
        'updated_by',
        'next_follw_date',
    ];
    protected $table = 'personal_loan_customer_follow_ups';

    /**
     * Get the user that owns the PersonalLoanCustomerFollowUp
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user that owns the PersonalLoanCustomerFollowUp
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(PersonalLoanFacilityDetails::class, 'facility_id', 'id');
    }
}
