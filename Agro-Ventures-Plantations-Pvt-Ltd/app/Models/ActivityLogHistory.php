<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLogHistory extends Model
{
    use HasFactory;
    protected $connection = 'second_db';
    protected $table = 'activity_log_histories';

    protected $fillable = [
        'user_id',
        'model_id',
        'model_type',
        'action',
        'old_data',
        'new_data',
        'history_created_at',
        'history_updated_at',
        
    ];
}
