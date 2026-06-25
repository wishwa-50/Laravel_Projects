<?php

namespace App\Models\Api\V1;

use App\Enums\FactoryStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Factory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'village_id',
        'address',
        'telephone',
        'contact_person',
        'email',
        'status',
    ];

    protected $casts = [
        'status' => FactoryStatus::class,
    ];

    /**
     * Get the user that owns the Factory
     */
    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', FactoryStatus::ACTIVE);
    }
}
