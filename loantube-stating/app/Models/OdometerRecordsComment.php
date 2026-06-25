<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OdometerRecordsComment extends Model
{

    protected $fillable = [
        'odometer_record_id',
        'user_id',
        'comment'
    ];

    public function odometerRecord()
    {
        return $this->belongsTo(OdometerRecord::class, 'odometer_record_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
