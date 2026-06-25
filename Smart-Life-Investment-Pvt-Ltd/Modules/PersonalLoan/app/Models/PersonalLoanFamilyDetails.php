<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\app\Models\Education;
use Modules\Admin\app\Models\Occupation;
use Modules\Admin\app\Models\Relationship;
use Modules\Customer\app\Models\Customer;
use Modules\PersonalLoan\Database\factories\PersonalLoanFamilyDetailsFactory;

class PersonalLoanFamilyDetails extends Model
{
    use UserActivityLogger, HasFactory;

    protected $table = 'personal_loan_family_details';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'spouse_nic',
        'spouse_name',
        'relationship_id',
        'dob',
        'no_of_family_members',
        'no_of_dependents',
        'mobile_no',
        'education_id',
        'occupation',
        'other_income',
        'moveable_property',
        'immovable_property',
        'created_by',
        'updated_by',
        'deleted_by',
        'saving',
        'facility_code_id',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id',);
    }

    /**
     * Get the user that owns the GroupLoanCustomerFamilyDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function relationship(): BelongsTo
    {
        return $this->belongsTo(Relationship::class, 'relationship_id');
    }

    /**
     * Get the user that owns the GroupLoanCustomerFamilyDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(PersonalLoanLoanCode::class, 'facility_code_id',);
    }

    public function occupation(): BelongsTo
    {
        return $this->belongsTo(Occupation::class, 'occupation',);
    }

    public function education(): BelongsTo
    {
        return $this->belongsTo(Education::class, 'education_id',);
    }
}
