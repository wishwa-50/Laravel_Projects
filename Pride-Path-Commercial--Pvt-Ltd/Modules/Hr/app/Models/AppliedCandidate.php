<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppliedCandidate extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'vacancy_id',
        'name',
        'nic',
        'address',
        'phone_no',
        'email',
        'cv',
        'cover_letter',
        'applied_date',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class, 'vacancy_id');
    }
}
