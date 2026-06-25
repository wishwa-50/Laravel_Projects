<?php

namespace App\Models\Api\V1;

use App\Enums\VehicleSessionStatus;
use App\Enums\VehicleSessionType;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleSession extends Model
{
    protected $table = 'vehicle_sessions';

    protected $fillable = ['vehicle_id','user_id','type','reason','start_at','start_mileage','end_at','end_mileage','status'];

    protected $casts = [
        'type' => VehicleSessionType::class,
        'status' => VehicleSessionStatus::class,
    ];

    
    /**
     * Get the user that owns the VehicleSession
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the Vehicle that owns the VehicleSession
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
