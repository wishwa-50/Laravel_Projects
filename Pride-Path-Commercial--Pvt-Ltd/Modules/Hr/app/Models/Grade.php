<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Hr\Database\Factories\GradeFactory;

class Grade extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'name',
        'company_id',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

}
