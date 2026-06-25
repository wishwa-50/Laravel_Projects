<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OdometerRecord extends Model
{
    use HasFactory;

    protected $table = 'daily_odometer_verifications';

    protected $fillable = [
        'collector_id',
        'collector_name',
        'date',
        'start_location',
        'start_reading_value',
        'start_photo',
        'start_upload_time',
        'end_location',
        'end_photo',
        'end_reading_value',
        'end_upload_time',
        'manager_id',
        'manager_name',
        'manager_comment',
        'verified_status',
        'verified_user_id',
    ];

    protected $casts = [
        'date' => 'date',
        'start_reading_value' => 'double',
        'end_reading_value' => 'double',
        'verified_user_id' => 'integer',
        'verified_status' => 'integer',
        'collector_id' => 'integer',
        'manager_id' => 'integer',
    ];

    public function collector()
    {
        return $this->belongsTo(User::class, 'collector_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function verifiedUser()
    {
        return $this->belongsTo(User::class, 'verified_user_id');
    }

    public function comments()
    {
        return $this->hasMany(OdometerRecordsComment::class, 'odometer_record_id');
    }
}
