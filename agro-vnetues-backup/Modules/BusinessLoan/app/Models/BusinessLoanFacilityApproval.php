<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BusinessLoan\Database\factories\BusinessLoanFacilityApprovalFactory;

class BusinessLoanFacilityApproval extends Model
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

    protected $table = 'business_loan_facility_approvals';

    public function facility_detail()
    {
        return $this->belongsTo(BusinessLoanFacilityDetails::class, 'facility_id', 'id');
    }

}
