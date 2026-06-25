<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Relationship;
use Modules\Hr\Database\Factories\EmployeeEmergencyPersonFactory;

class EmployeeEmergencyPerson extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    
    protected $fillable = [
        'employee_id',
        'name',
        'relationship_id',
        'mobile_no',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function relationship()
    {
        return $this->belongsTo(Relationship::class, 'relationship_id');
    }

}
