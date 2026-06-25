<?php

namespace App\Models\Api\V1;

use App\Enums\CityStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'district_id',
        'name',
        'status',
    ];

    protected $casts = [
        'status' => CityStatus::class,
    ];


    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', CityStatus::ACTIVE);
    }
}
