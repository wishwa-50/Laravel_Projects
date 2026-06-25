<?php

namespace App\Models\Api\V1;

use App\Enums\VillageStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Village extends Model
{
    use HasFactory;

    protected $fillable = [
        'city_id',
        'name',
        'status',
    ];

    protected $casts = [
        'status' => VillageStatus::class,
    ];

    /**
     * Get the user that owns the Village
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', VillageStatus::ACTIVE);
    }

}
