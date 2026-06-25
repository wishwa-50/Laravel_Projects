<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\PersonalLoan\Database\factories\PersonalLoanFacilityApprovalFactory;

class PersonalLoanFacilityApproval extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'approved_user_id',
        'ip',
        'date_time',
        'comment',
        'approved_status',
    ];

    protected $table = 'personal_loan_facility_approvals';

    public function facility_detail()
    {
        return $this->belongsTo(PersonalLoanFacilityDetails::class, 'facility_id', 'id');
    }

}
