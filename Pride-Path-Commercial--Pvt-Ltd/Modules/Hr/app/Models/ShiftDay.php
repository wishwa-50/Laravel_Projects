<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShiftDay extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'shift_id',
        'day',
        'start_time',
        'end_time',
        'work_hours',
        'ot_hours',
    ];

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

}
