<?php

namespace Modules\Hr\app\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Company;
use Modules\Admin\app\Models\Department;
use Modules\Admin\app\Models\Designation;
use Modules\Hr\app\Models\EmployeeAddress;
use Modules\Hr\Database\Factories\EmployeeFactory;
use Spatie\Permission\Models\Role;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'name',
        'name_with_initials',
        'first_name',
        'last_name',
        'emp_no',
        'name_with_emp_no',
        'department_id',
        'designation_id',
        'epf_no',
        'gender',
        'blood_group',
        'nic',
        'contact_no',
        'additional_contact_no',
        'dob',
        'doj',
        'email',
        'role_id',
        'supervisor_id',
        'branch_id',
        'category_id',
        'grade_id',
        'password',
        'shift_id',
        'image',
        'status',
        'isUser',
        'company_id',
        'module_id',
        'resign_date',
        'resign_reason',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $casts = ['isUser' => 'boolean'];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class, 'designation_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function supervisor()
    {
        return $this->belongsTo(Employee::class, 'supervisor_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    public static function emp_no()
    {
        $emp_no = self::latest()->first();
        if ($emp_no) {
            $emp_no = $emp_no->emp_no;
            $emp_no = explode('EMP', $emp_no);
            $emp_no = $emp_no[1] + 1;
            $emp_no = 'EMP' . str_pad($emp_no, 4, '0', STR_PAD_LEFT);
        } else {
            $emp_no = 'EMP0001';
        }
        return $emp_no;
    }

    public function address()
    {
        return $this->hasOne(EmployeeAddress::class, 'employee_id');
    }

    public function education()
    {
        return $this->hasMany(EmployeeEducation::class, 'employee_id');
    }

    public function experience()
    {
        return $this->hasMany(EmployeeExperience::class, 'employee_id');
    }

    public function bank_account()
    {
        return $this->hasOne(EmployeeBankAccount::class, 'employee_id');
    }

    public function document()
    {
        return $this->hasMany(EmployeeDocument::class, 'employee_id');
    }

    public function salary()
    {
        return $this->hasOne(EmployeeSalary::class, 'employee_id');
    }

    public function salary_additions()
    {
        return $this->hasMany(EmployeeSalaryAddition::class, 'employee_id');
    }

    public function salary_deductions()
    {
        return $this->hasMany(EmployeeSalaryDeduction::class, 'employee_id');
    }

    public function emergency_person()
    {
        return $this->hasMany(EmployeeEmergencyPerson::class, 'employee_id');
    }

    public function facilitate()
    {
        return $this->hasMany(EmployeeFacilitate::class, 'employee_id');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'employee_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class, 'employee_id');
    }

    public function life_cycle()
    {
        return $this->hasMany(LifeCycleEvent::class, 'employee_id');
    }

    public function leaves()
    {
        return $this->hasMany(LeaveAllocation::class, 'employee_id');
    }
}
