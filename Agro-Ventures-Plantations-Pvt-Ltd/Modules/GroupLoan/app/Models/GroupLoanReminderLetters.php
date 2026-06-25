<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupLoanReminderLetters extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'total_arrears_amount',
        'default_arrears_amount',
        'loan_balance',
        'issue_date',
        'inactive_date',
        'status',
        'reminder_type',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function facility(): BelongsTo
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id');
    }

}
