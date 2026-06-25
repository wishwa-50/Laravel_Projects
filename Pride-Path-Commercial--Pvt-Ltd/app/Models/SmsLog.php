<?php

namespace App\Models;

use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    use HasFactory,UserActivityLogger;
    protected $fillable = [
        'number',
        'sms_body',
        'response',
    ];

    protected $table = 'sms_logs';
}
