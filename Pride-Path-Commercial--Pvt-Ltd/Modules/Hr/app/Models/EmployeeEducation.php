<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Education;
use Modules\Hr\Database\Factories\EmployeeEducationFactory;

class EmployeeEducation extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    
    protected $fillable = [
        'employee_id',
        'qualification_type',
        'institute_name',
        'course_name',
        'completed_year',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function education()
    {
        return $this->belongsTo(Education::class, 'qualification_type');
    }
}
