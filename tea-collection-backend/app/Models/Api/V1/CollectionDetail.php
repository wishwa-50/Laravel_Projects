<?php

namespace App\Models\Api\V1;

use App\Http\Resources\Api\V1\FarmerCollection;
use Illuminate\Database\Eloquent\Model;

class CollectionDetail extends Model
{
    protected $fillable = [
        'farmer_collection_id',
        'weight',
        'is_wet',
        'wet_weight',
        'bags_count',
        'bags_weight',
        'image',
    ];

    /**
     * Get the Collection that owns the CollectionDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function collection()
    {
        return $this->belongsTo(FarmerCollection::class);
    }
}
