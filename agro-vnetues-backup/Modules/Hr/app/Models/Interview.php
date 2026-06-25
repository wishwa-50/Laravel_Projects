<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Interview extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'applied_candidate_id',
        'vacancy_id',
        'interview_date',
        'interview_time',
        'interview_location',
        'interview_type_id',
        'status',
        'interview_remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $appends = ['interview_datetime'];

    public function applied_candidate()
    {
        return $this->belongsTo(AppliedCandidate::class, 'applied_candidate_id');
    }

    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class, 'vacancy_id');
    }

    public function interview_type()
    {
        return $this->belongsTo(InterviewType::class, 'interview_type_id');
    }

    public function interviewers()
    {
        return $this->hasMany(Interviewer::class, 'interview_id');
    }

    public function rescheduled_interviews()
    {
        return $this->hasMany(RescheduledInterview::class, 'interview_id');
    }

    public function getInterviewDatetimeAttribute()
    {
        return $this->interview_date . ' ' . $this->interview_time;
    }
}
