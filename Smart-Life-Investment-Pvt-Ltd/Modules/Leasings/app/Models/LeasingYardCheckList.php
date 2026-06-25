<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingYardCheckListFactory;

class LeasingYardCheckList extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'yard_lights_check_list_id',
        'yard_devices_check_list_id',
        'yard_wheels_check_list_id',
        'yard_tools_check_list_id',
        'yard_fittings_check_list_id',
        'yard_tractor_check_list_id',
        'others_note',
        'key',
        'key_remark',
        'insurance',
        'insurance_remark',
    ];

    protected $table = 'leasing_yard_check_lists';

    public function yard_lights_check_list(){
        return $this->belongsTo(LeasingYardLightsCheckList::class, 'yard_lights_check_list_id');
    }

    public function yard_devices_check_list(){
        return $this->belongsTo(LeasingYardDevicesCheckList::class, 'yard_devices_check_list_id');
    }

    public function yard_wheels_check_list(){
        return $this->belongsTo(LeasingYardWheelsCheckList::class, 'yard_wheels_check_list_id');
    }

    public function yard_tools_check_list(){
        return $this->belongsTo(LeasingYardToolsCheckList::class, 'yard_tools_check_list_id');
    }

    public function yard_fittings_check_list(){
        return $this->belongsTo(LeasingYardFittingsCheckList::class, 'yard_fittings_check_list_id');
    }

    public function yard_tractor_check_list(){
        return $this->belongsTo(LeasingYardTractorDetailsCheckList::class, 'yard_tractor_check_list_id');
    }


}
