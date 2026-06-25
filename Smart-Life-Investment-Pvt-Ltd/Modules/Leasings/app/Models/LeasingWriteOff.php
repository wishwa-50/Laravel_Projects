<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingWriteOffFactory;

class LeasingWriteOff extends Model
{
    use UserActivityLogger, HasFactory;

    protected $table = 'leasing_write_offs';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'total_default',
        'total_areas_amount',
        'write_off_amount',
        'interest_balance',
        'capital_balance',
        'over_payment',
        'status',
        'date',
        'request_user',
        'approved_user',
        'request_remark',
        'approved_remark',
        'request_ip',
        'approved_ip',
    ];

    public function facility()
    {
        return $this->belongsTo(LeasingFacilityDetail::class, 'facility_id');
    }

    public function request_user()
    {
        return $this->belongsTo(User::class, 'request_user');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_user');
    }

}
