<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use App\Models\Traits\BranchFilterTrait;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Maatwebsite\Excel\Files\Disk;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\Designation;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Occupation;
use Modules\Admin\app\Models\Province;
use Modules\Admin\app\Models\Relationship;
use Modules\BusinessLoan\Database\factories\BusinessLoanFacilityHasGuarantorFactory;
use Modules\Customer\app\Models\Customer;

class BusinessLoanFacilityHasGuarantor extends Model
{
    use UserActivityLogger, HasFactory,BranchFilterTrait;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_code',
        'customer_code',
        'customer_id',
        'gurantor',
        'branch_id',
        'nic',
        'title_id',
        'full_name',
        'name_with_initial',
        'marital_status',
        'gender',
        'relationship_id',
        'dob',
        'mobile_no',
        'landline_no',
        'province_id',
        'district_id',
        'city_id',
        'occupation_id',
        'permanent_address',
        'additional_address',
        'office_business_name',
        'office_contact_no',
        'office_business_address',
        'basic_income',
        'other_income',
        'expenses',
        'net_income',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $table = 'business_loan_facility_has_guarantors';
    public function relationship(): BelongsTo
    {
        return $this->belongsTo(Relationship::class, 'relationship_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'province_id', 'id');
    }
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'district_id', 'id');
    }
    public function city(): BelongsTo
    {
        return $this->belongsTo(Cities::class, 'city_id', 'id');
    }
    public function occupation(): BelongsTo
    {
        return $this->belongsTo(Occupation::class, 'occupation_id', 'id');
    }

    /**
     * Get the user that owns the BusinessLoanFacilityHasGuarantor
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    
}
