<?php

namespace App\Models\Api\V1;

use Illuminate\Database\Eloquent\Model;

class WarehouseUnLoading extends Model
{

    protected $fillable = [
        'warehouse_id',
        'vehicle_session_id',
        'unloaded_at',
        'bags_count',
        'bags_weight',
        'total_weight',
        'total_wet_weight',
        'matured_leaf_weight',
        'net_weight'
    ];

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function vehicleSession()
    {
        return $this->belongsTo(VehicleSession::class);
    }
}


