<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingFacilityCancelFactory;

class LeasingFacilityCancel extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'status',
        'request_user',
        'request_user_remark',
        'approved_user',
        'approved_user_remark',
        'request_date',
        'approved_date',
        'reject_user_remark',
        'reject_user',
    ];
    protected $table = 'leasing_facility_cancels';

    public function facility()
    {
        return $this->belongsTo(LeasingFacilityDetail::class, 'facility_id');
    }
    public function request_user()
    {
        return $this->belongsTo(User::class, 'request_user');
    }
    public function approved_user_name()
    {
        return $this->belongsTo(User::class, 'approved_user');
    }
    public function reject_user_name()
    {
        return $this->belongsTo(User::class, 'reject_user');
    }
}
