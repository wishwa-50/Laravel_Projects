<?php

namespace App\Models\Api\V1;

use App\Enums\VehicleStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'vehile_type_id',
        'capacity',
        'status',
        'vehicle_status',
        'description',
    ];

    protected $casts = [
        'status' => VehicleStatus::class,
    ];

    /**
     * Get the user that owns the Vehicle
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function vehile_type(): BelongsTo
    {
        return $this->belongsTo(VehicleType::class);
    }
  
}
