<?php

namespace App\Models\Api\V1;

use App\Enums\UserDeviceStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDevice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'device_id',
        'device_type',
        'status',
    ];

    protected $casts = [
        'status' => UserDeviceStatus::class,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', UserDeviceStatus::ACTIVE);
    }
}
