<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Cities;
use Modules\Hr\app\Models\Employee;
use Modules\Hr\Database\Factories\EmployeeAddressFactory;

class EmployeeAddress extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    
    protected $fillable = [
        'employee_id',
        'permenent_address_1',
        'permenent_address_2',
        'permenent_address_3',
        'permenent_city_id',
        'permenent_country_id',
        'residential_address_1',
        'residential_address_2',
        'residential_address_3',
        'residential_city_id',
        'residential_country_id',
        'created_by',
    ];

    protected $appends = ['full_permenent_address', 'full_residential_address'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function residentialCity()
    {
        return $this->belongsTo(Cities::class, 'residential_city_id');
    }

    public function permenentCity()
    {
        return $this->belongsTo(Cities::class, 'permenent_city_id');
    }

    public function getFullPermenentAddressAttribute()
    {
        if ($this->permenent_address_1) {
            return $this->permenent_address_1 . ', ' . $this->permenent_address_2 . ', ' . $this->permenent_address_3 . ', ' . optional($this->permenentCity)->name . ', Sri Lanka';
        } else {
            return '-';
        }
    }

    public function getFullResidentialAddressAttribute()
    {
        if ($this->residential_address_1) {
            return $this->residential_address_1 . ', ' . $this->residential_address_2 . ', ' . $this->residential_address_3 . ', ' . optional($this->residentialCity)->name . ', Sri Lanka';
        } else {
            return '-';
        }
    }

}
