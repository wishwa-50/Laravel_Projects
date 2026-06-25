<?php

namespace Modules\Customer\app\Models;
use App\Models\Traits\BranchFilterTrait;
use App\Models\User;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cities;
use Modules\Admin\app\Models\Titles;
use Modules\Admin\app\Models\AdminGS;
use Modules\Admin\app\Models\District;
use Modules\Admin\app\Models\Province;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Leasings\app\Models\LeasingFamilyDetail;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Leasings\app\Models\LeasingVehicleDetail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BusinessLoan\app\Models\BusinessLoanCreditEvaluation;
use Modules\Leasings\app\Models\LeasingFacilityDetail;
use Modules\Customer\Database\factories\CustomerFactory;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\PersonalLoan\app\Models\PersonalLoanFamilyDetail;
use Modules\BusinessLoan\app\Models\BusinessLoanFamilyDetails;
use Modules\PersonalLoan\app\Models\PersonalLoanFamilyDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityCharge;
use Modules\GroupLoan\app\Models\GroupLoanCustomerFamilyDetail;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\GroupLoan\app\Models\GroupLoanCreditEvaluation;
use Modules\Leasings\app\Models\LeasingCreditEvaluation;
use Modules\PersonalLoan\app\Models\PersonalLoanCreditEvaluation;

class Customer extends Model
{
    use UserActivityLogger, HasFactory, BranchFilterTrait;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'branch_id',
        'province_id',
        'district_id',
        'city_id',
        'postal_code',
        'g_s_division_name_id',
        'title_id',
        'code',
        'nic',
        'full_name',
        'name_with_initial',
        'gender',
        'dob',
        'religion',
        'nationality',
        'permanent_address',
        'residential',
        'marital_status',
        'mobile_no',
        'land_line',
        'image',
        'nic_front_side',
        'nic_back_side',
        'status',
        'joining_fee',
        'joining_date',
        'created_by',
        'updated_by',
        'deleted_by',
        'meber_fee_user'
    ];

    protected $appends = ['last_group_loan_family_detail'];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }
    /**
     * Get all of the comments for the Customer
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function family_details(): HasMany
    {
        return $this->hasMany(GroupLoanCustomerFamilyDetail::class, 'customer_id');
    }
    public function pl_family_details(): HasMany
    {
        return $this->hasMany(PersonalLoanFamilyDetail::class, 'customer_id');
    }

    public function leasing_family_details(): HasMany
    {
        return $this->hasMany(LeasingFamilyDetail::class, 'customer_id');
    }
    public function bl_family_details(): HasMany
    {
        return $this->hasMany(BusinessLoanFamilyDetails::class, 'customer_id');
    }
    /**
     * Get the user that owns the Customer
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'province_id', 'id');
    }

    public function gsd(): HasOne
    {
        return $this->hasOne(AdminGS::class, 'id', 'g_s_division_name_id');
    }

    public function title(): HasOne
    {
        return $this->hasOne(Titles::class, 'id', 'title_id');
    }
    /**
     * Get the user that owns the Customer
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(Cities::class, 'city_id', 'id');
    }
    public function dsd(): BelongsTo
    {
        return $this->belongsTo(Cities::class, 'city_id', 'id');
    }

    public function vehicle_detail()
    {
        return $this->hasOne(LeasingVehicleDetail::class, 'customer_id', 'id');
    }
    /**
     * Get the user that owns the Customer
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all of the comments for the Customer
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function group_loans(): HasMany
    {
        return $this->hasMany(GroupLoanFacilityDetail::class, 'customer_id');
    }
    public function business_loans(): HasMany
    {
        return $this->hasMany(BusinessLoanFacilityDetails::class, 'customer_id');
    }
    public function personal_loans(): HasMany
    {
        return $this->hasMany(PersonalLoanFamilyDetails::class, 'customer_id');
    }
    public function leasings(): HasMany
    {
        return $this->hasMany(LeasingFacilityDetail::class, 'customer_id');
    }
    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }
    public function group_loan_credit_evaluation()
    {
        return $this->hasOne(GroupLoanCreditEvaluation::class, 'id');
    }
    public function business_loan_credit_evaluation()
    {
        return $this->hasOne(BusinessLoanCreditEvaluation::class, 'id');
    }
    public function personal_loan_credit_evaluation()
    {
        return $this->hasOne(PersonalLoanCreditEvaluation::class, 'id');
    }
    public function leasing_credit_evaluation()
    {
        return $this->hasOne(LeasingCreditEvaluation::class, 'id');
    }

    public function getLastGroupLoanFamilyDetailAttribute()
    {
        return $this->family_details()->where('status', 'active')->latest('id')->first();
    }

    public function last_family_detail_micro()
    {
    return $this->hasOne(GroupLoanCustomerFamilyDetail::class, 'customer_id')
            ->where('status', 'active')
            ->latest('id');
    }

    public function last_family_detail_business()
    {
        return $this->hasOne(BusinessLoanFamilyDetails::class, 'customer_id')
            ->where('status', 'active')
            ->latest('id');
    }
}
