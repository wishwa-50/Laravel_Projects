<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\app\Models\Occupation;
use Modules\Admin\app\Models\Relationship;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\Database\factories\GroupLoanCustomerFamilyDetailFactory;

class GroupLoanCustomerFamilyDetail extends Model
{
    use UserActivityLogger, HasFactory;

    protected $fillable = [
        'customer_id',
        'spouce_nic',
        'spouce_name',
        'relationship_id',
        'dob',
        'no_of_family_members',
        'no_of_dependents',
        'mobile_no',
        'education',
        'occupation',
        'other_income',
        'moveable_property',
        'immovable_property',
        'saving',
        'created_by',
        'updated_by',
        'deleted_by',
        'facility_code_id',
        'center_id',
        'status'
    ];
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'group_loan_customer_family_details';

    /**
     * Get the user that owns the GroupLoanCustomerFamilyDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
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
        return $this->belongsTo(GroupLoanLoanCode::class, 'facility_code_id',);
    }

    /**
     * Get the user that owns the GroupLoanCustomerFamilyDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function center(): BelongsTo
    {
        return $this->belongsTo(GroupLoanCenter::class, 'center_id',);
    }
    public function occupation(): BelongsTo
    {
        return $this->belongsTo(Occupation::class, 'occupation',);
    }


}
