<?php

namespace App\Models\Api\V1;

use App\Enums\FarmerStatus;
use App\Enums\PaymentMethod;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farmer extends Model
{
    use LogsActivity;

    protected $fillable = [
        'code',
        'first_name',
        'last_name',
        'nic',
        'mobile',
        'email',
        'payment_method',
        'nic_copy',
        'status',
    ];

    protected $casts = [
        'payment_method' => PaymentMethod::class,
        'status' => FarmerStatus::class,
    ];

    public function nicCopy(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? asset('storage/'.$value) : null,
        );
    }

    public function locations(): HasMany
    {
        return $this->hasMany(FarmerLocation::class);
    }
}
