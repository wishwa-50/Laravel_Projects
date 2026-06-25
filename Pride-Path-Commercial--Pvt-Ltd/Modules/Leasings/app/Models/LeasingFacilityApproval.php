<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingFacilityApprovalFactory;

class LeasingFacilityApproval extends Model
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
        'approved_status'
    ];
    protected $table = 'leasing_facility_approvals';

    public function facility_detail()
    {
        return $this->belongsTo(LeasingFacilityDetail::class, 'facility_id', 'id');
    }

}
