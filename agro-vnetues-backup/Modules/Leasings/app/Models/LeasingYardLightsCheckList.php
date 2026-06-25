<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingYardLightsCheckListFactory;

class LeasingYardLightsCheckList extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'hood_lamp',
        'hood_lamp_remark',
        'side_lamps',
        'side_lamps_remark',
        'indicator_lamps',
        'indicator_lamps_remark',
        'tail_lamp',
        'tail_lamp_remark',
        'parking_signals',
        'parking_signals_remark',
        'number_plate_light',
        'number_plate_light_remark',
        'dashboard_lights',
        'dashboard_lights_remark',
        'fog_lamps',
        'fog_lamps_remark',
        'head_lamps',
        'head_lamps_remark',
        'extra_brake_lights',
        'extra_brake_lights_remark',
        'other_lamps',
        'other_lamps_remark',
    ];

    protected $table = 'leasing_yard_lights_check_lists';
}
