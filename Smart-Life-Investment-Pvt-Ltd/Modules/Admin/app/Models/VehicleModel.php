<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\VehicleModelFactory;

class VehicleModel extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['vehicle_model','vehicle_make_id', 'vehicle_type_id'];
    protected $table = 'vehicle_models';

//    protected static function newFactory(): VehicleModelFactory
//    {
        //return VehicleModelFactory::new();
//    }
    public function make()
    {
        return $this->belongsTo(VehicleMake::class, 'vehicle_make_id', 'id');
    }

    public function vehicleType(){
        return $this->belongsTo(VehicleType::class);
    }
}
