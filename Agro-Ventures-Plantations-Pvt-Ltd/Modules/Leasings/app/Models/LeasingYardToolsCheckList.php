<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingYardToolsCheckListFactory;

class LeasingYardToolsCheckList extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'jacks_handles',
        'jacks_handles_remark',
        'wheel_brush',
        'wheel_brush_remark',
        'screwdrivers',
        'screwdrivers_remark',
        'plug_box_spanner',
        'plug_box_spanner_remark',
        'mifters',
        'mifters_remark',
    ];

    protected $table = 'leasing_yard_tools_check_lists';

}
