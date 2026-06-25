<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingYardFittingsCheckListFactory;

class LeasingYardFittingsCheckList extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'wiper_motor',
        'wiper_motor_remark',
        'front_wiper',
        'front_wiper_remark',
        'rear_wiper',
        'rear_wiper_remark',
        'wiper_washer_nozzle',
        'wiper_washer_nozzle_remark',
        'number_plates',
        'number_plates_remark',
        'sun_visor',
        'sun_visor_remark',
        'fuel_caps',
        'fuel_caps_remark',
        'brake_oil_cap',
        'brake_oil_cap_remark',
        'gear_knob',
        'gear_knob_remark',
        'radiator_cap',
        'radiator_cap_remark',
        'oil_cap',
        'oil_cap_remark',
        'ashtray',
        'ashtray_remark',
        'hub_caps',
        'hub_caps_remark',
        'fire_extinguishers',
        'fire_extinguishers_remark',
        'side_mirror',
        'side_mirror_remark',
        'aerial',
        'aerial_remark',
        'door_handles',
        'door_handles_remark',
        'door_visor_right',
        'door_visor_right_remark',
        'door_visor_left',
        'door_visor_left_remark',
        'mud_covers',
        'mud_covers_remark',
        'tire_spoilers',
        'tire_spoilers_remark',
        'roller_bar',
        'roller_bar_remark',
        'hood_light_wiper',
        'hood_light_wiper_remark',
        'front_buffer',
        'front_buffer_remark',
        'rear_buffer',
        'rear_buffer_remark',
        'room_mirror',
        'room_mirror_remark',
        'seats',
        'seats_remark',
        'headrests',
        'headrests_remark',
        'carpets',
        'carpets_remark',
        'hood_racks',
        'hood_racks_remark',
        'ladders',
        'ladders_remark',
        'safe_belts',
        'safe_belts_remark',
        'door_locks',
        'door_locks_remark',
        'windscreen_front',
        'windscreen_front_remark',
        'windscreen_back',
        'windscreen_back_remark',
    ];

    protected $table = 'leasing_yard_fittings_check_lists';

}
