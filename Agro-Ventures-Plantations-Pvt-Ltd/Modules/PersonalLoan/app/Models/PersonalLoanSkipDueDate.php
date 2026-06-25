<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\PersonalLoan\Database\factories\PersonalLoanSkipDueDateFactory;

class PersonalLoanSkipDueDate extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_code',
        'facility_id',
        'facility_amount',
        'current_due_date',
        'next_due_date',
        'reason',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_ip',
        'updated_ip',
    ];


    protected $table = 'personal_loan_skip_due_dates';

    public function facility()
    {
        return $this->belongsTo(PersonalLoanFacilityDetails::class, 'facility_id');
    }
}
