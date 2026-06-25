<?php

namespace App\Models\Api\V1;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FarmerCollection extends Model
{
    protected $fillable = [
        'farmer_location_id',
        'vehicle_session_id',
        'number',
        'total_bags',
        'total_weight',
        'total_wet_weight',
        'total_wet_bags',
        'date_time',
        'image',
        'bag_weight',
    ];


    protected static function booted()
    {
        static::creating(function ($collection) {
            $date = now()->format('Ymd'); // Format: 20250714

            // Count collections created today
            $count = static::whereDate('created_at', now()->toDateString())->count() + 1;

            // Format number with leading zeros (e.g., 001)
            $sequence = str_pad($count, 3, '0', STR_PAD_LEFT);

            $collection->number = 'COLL-' . $date . '-' . $sequence;
        });
    }


    /**
     * Get the Farmer Location that created the collection
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function farmer_location()
    {
        return $this->belongsTo(FarmerLocation::class);
    }

    /**
     * Get the Vehicle Session that created the collection
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function vehicle_session()
    {
            return $this->belongsTo(VehicleSession::class);
    }


    /**
     * Get all of the comments for the FarmerCollection
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function collectionDetails(): HasMany
    {
        return $this->hasMany(CollectionDetail::class);
    }
}
