<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingHasFDOsFactory;

class LeasingHasFDOs extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'fdo_id',
        'fdo_status',
        'active_date',
        'inactive_date',
    ];

    protected $table = 'leasing_has_f_d_os';

    public function fdo()
    {
        return $this->hasOne(User::class,'id','fdo_id');
    }
    public function facility()
    {
        return $this->hasOne(LeasingFacilityDetail::class,'id','facility_id');

    }
}
