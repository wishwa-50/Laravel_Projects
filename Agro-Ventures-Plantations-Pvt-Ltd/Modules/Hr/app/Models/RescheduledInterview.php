<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RescheduledInterview extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'interview_id',
        'old_interview_date',
        'old_interview_time',
        'old_interview_location',
        'rescheduled_date',
        'rescheduled_time',
        'rescheduled_location',
        'rescheduled_remarks',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function interview()
    {
        return $this->belongsTo(Interview::class, 'interview_id');
    }
}
