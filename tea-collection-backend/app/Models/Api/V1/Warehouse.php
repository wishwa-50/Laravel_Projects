<?php

namespace App\Models\Api\V1;

use App\Enums\WarehouseStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'village_id',
        'telephone',
        'status',
    ];

    protected $casts = [
        'status' => WarehouseStatus::class,
    ];

    /**
     * Get the user that owns the Warehouse
     */
    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }
    public function scopeActive($query)
    {
        return $query->where('status', WarehouseStatus::ACTIVE);
    }
}
