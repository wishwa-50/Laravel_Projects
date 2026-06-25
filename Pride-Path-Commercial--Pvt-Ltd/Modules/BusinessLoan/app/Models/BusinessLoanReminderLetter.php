<?php

namespace Modules\BusinessLoan\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BusinessLoan\Database\factories\BusinessLoanReminderLetterFactory;

class BusinessLoanReminderLetter extends Model
{
    use HasFactory;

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
        return $this->belongsTo(BusinessLoanFacilityDetails::class, 'facility_id');
    }
}
