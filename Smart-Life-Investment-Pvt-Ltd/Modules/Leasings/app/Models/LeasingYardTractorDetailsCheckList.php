<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingYardTractorDetailsCheckListFactory;

class LeasingYardTractorDetailsCheckList extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'tractor_rotary',
        'tractor_rotary_remark',
        'tractor_mud_wheel',
        'tractor_mud_wheel_remark',
        'tractor_rear_wheel',
        'tractor_rear_wheel_remark',
        'tractor_rear_seat',
        'tractor_rear_seat_remark',
        'tractor_bonnet',
        'tractor_bonnet_remark',
        'tractor_belt',
        'tractor_belt_remark',
        'tractor_belt_guard',
        'tractor_belt_guard_remark',
        'tractor_accelerator_adjustment',
        'tractor_accelerator_adjustment_remark',
        'tractor_gear_oil_cap',
        'tractor_gear_oil_cap_remark',
        'tractor_gear_ball',
        'tractor_gear_ball_remark',
        'tractor_mud_wheel_cover',
        'tractor_mud_wheel_cover_remark',
    ];

    protected $table = 'leasing_yard_tractor_details_check_lists';

}
