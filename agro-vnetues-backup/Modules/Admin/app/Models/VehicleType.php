<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\VehicleTypeFactory;

class VehicleType extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['vehicle_type'];
    protected $table = 'vehicle_types';

//    protected static function newFactory(): VehicleTypeFactory
//    {
        //return VehicleTypeFactory::new();
//    }
}
