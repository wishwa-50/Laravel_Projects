<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingYardWheelsCheckListFactory;

class LeasingYardWheelsCheckList extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'front_leftside_wheel',
        'front_leftside_wheel_remark',
        'front_rightside_wheel',
        'front_rightside_wheel_remark',
        'rear_leftside_wheel',
        'rear_leftside_wheel_remark',
        'rear_rightside_wheel',
        'rear_rightside_wheel_remark',
        'spear_wheel',
        'spear_wheel_remark',
        'alloy_wheels_and_caps',
        'alloy_wheels_and_caps_remark',
    ];

    protected $table = 'leasing_yard_wheels_check_lists';
}
