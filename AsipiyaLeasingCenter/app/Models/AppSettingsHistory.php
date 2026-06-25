<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSettingsHistory extends Model
{
    protected $table = 'app_settings_histories';

    protected $fillable = [
        'date_time',
        'action_title',
        'previous_data',
        'new_data',
        'app_settings_id',
        'user_id',
    ];

    protected $casts = [
        'previous_data' => 'array',
        'new_data' => 'array',
    ];

}
