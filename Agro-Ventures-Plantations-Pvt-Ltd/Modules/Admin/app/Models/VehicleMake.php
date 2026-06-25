<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\VehicleMakeFactory;

class VehicleMake extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['vehicle_make', 'vehicle_type_id'];
    protected $table = 'vehicle_makes';

//    protected static function newFactory(): VehicleMakeFactory
//    {
        //return VehicleMakeFactory::new();
//    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class , 'vehicle_type_id');
    }
}
