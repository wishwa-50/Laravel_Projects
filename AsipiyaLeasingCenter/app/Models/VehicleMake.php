<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleMake extends Model
{
    /** @use HasFactory<\Database\Factories\VehicleTypeFactory> */
    use HasFactory;

    protected $fillable = [
        'vehicle_make', // Updated from vehicle_make_name
        'vehicle_type_id', // Foreign key for the relation
    ];

    /**
     * Get the parent vehicle type category.
     */
    public function parentType()
    {
        return $this->belongsTo(VehicleType::class , 'vehicle_type_id');
    }
}