<?php

namespace App\Models\Api\V1;

use App\Enums\DistrictStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class District extends Model
{
    use HasFactory;

    protected $fillable = [
        'province_id',
        'name',
        'status',
    ];

    protected $casts = [
        'status' => DistrictStatus::class,
    ];

    /**
     * Get the user that owns the Distric
     */
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }
    public function scopeActive($query)
    {
        return $query->where('status', DistrictStatus::ACTIVE);
    }
}
