<?php

namespace App\Models\Api\V1;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FarmerLocation extends Model
{
    use LogsActivity;

    protected $fillable = [
        'acre',
        'village_id',
        'longitude',
        'latitude',
        'farmer_id'
    ];

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }

    public function collections()
    {
        return $this->hasMany(FarmerCollection::class, 'farmer_location_id');
    }
}
