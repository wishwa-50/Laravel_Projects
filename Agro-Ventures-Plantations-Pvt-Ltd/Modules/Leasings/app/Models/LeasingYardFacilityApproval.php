<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingYardFacilityApprovalFactory;

class LeasingYardFacilityApproval extends Model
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

    protected $table = 'leasing_yard_facility_approvals';
}
