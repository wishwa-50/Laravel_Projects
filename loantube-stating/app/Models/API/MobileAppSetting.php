<?php

namespace App\Models\API;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobileAppSetting extends Model
{
    use HasFactory;

    protected $table = 'mobile_app_settings';

    protected $fillable = [
        'ENABLE_ODOMETER_DATA_COLLECTION',
        'ENABLE_LOCATION_TRACKING',
        'ENABLE_CENTER_DROPDOWN_IN_PAYMENTS',
        'ENABLE_LEAD_MANAGEMENT',
        'ENABLE_RECEIPT_PRINTING',
        'DISPLAY_STATS_CARD_ON_DASHBOARD',
    ];

    protected $casts = [
        'ENABLE_ODOMETER_DATA_COLLECTION' => 'boolean',
        'ENABLE_LOCATION_TRACKING' => 'boolean',
        'ENABLE_CENTER_DROPDOWN_IN_PAYMENTS' => 'boolean',
        'ENABLE_LEAD_MANAGEMENT' => 'boolean',
        'ENABLE_RECEIPT_PRINTING' => 'boolean',
        'DISPLAY_STATS_CARD_ON_DASHBOARD' => 'boolean',
    ];
}
