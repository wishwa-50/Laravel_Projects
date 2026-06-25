<?php

namespace App\Models\HRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\HRM\Employee;
use Modules\Hr\Database\Factories\EmployeeFacilitateFactory;

class EmployeeFacilitate extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'employee_id',
        'facilitate_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function facilitate()
    {
        return $this->belongsTo(EmployeeFacility::class, 'facilitate_id');
    }

}
