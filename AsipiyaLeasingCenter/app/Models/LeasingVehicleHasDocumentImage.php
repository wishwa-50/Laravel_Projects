<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeasingVehicleHasDocumentImage extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'leasing_vehicle_has_document_images';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'leasing_vehicle_has_document_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'leasing_vehicle_id',
        'image_type',
        'image_url',
    ];

    /**
     * Relationships
     */
    public function leasingVehicle()
    {
        return $this->belongsTo(LeasingVehicle::class, 'leasing_vehicle_id');
    }
}
