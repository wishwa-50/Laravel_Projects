<?php

namespace App\Models\Api\V1;

use App\Enums\ProvincesStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Province extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'status'];

    protected $casts = [
        'status' => ProvincesStatus::class,
    ];

    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', ProvincesStatus::ACTIVE);
    }
}
