<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingYardDevicesCheckListFactory;

class LeasingYardDevicesCheckList extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'horn',
        'horn_remark',
        'radio_gasset',
        'radio_gasset_remark',
        'cd_player',
        'cd_player_remark',
        'cd_changer',
        'cd_changer_remark',
        'tv',
        'tv_remark',
        'sub_woofer',
        'sub_woofer_remark',
        'rivers_camera',
        'rivers_camera_remark',
        'power_antenna',
        'power_antenna_remark',
        'speakers',
        'speakers_remark',
        'ac_unit',
        'ac_unit_remark',
        'cigarette_lighter',
        'cigarette_lighter_remark',
        'battery',
        'battery_remark',
        'clock',
        'clock_remark',
        'cool_boxes',
        'cool_boxes_remark',
        'alternator',
        'alternator_remark',
        'starter_motor',
        'starter_motor_remark',
    ];

    protected $table = 'leasing_yard_devices_check_lists';
}
