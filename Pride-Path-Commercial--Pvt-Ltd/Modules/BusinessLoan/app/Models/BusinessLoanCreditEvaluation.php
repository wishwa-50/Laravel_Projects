<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\app\Models\Sector;
use Modules\BusinessLoan\Database\factories\BusinessLoanCreditEvalutionFactory;
use Modules\Customer\app\Models\Customer;

class BusinessLoanCreditEvaluation extends Model
{
    use UserActivityLogger, HasFactory;

    protected $table = 'business_loan_credit_evaluations';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'business_place_name',
        'business_contact_no',
        'business_address',
        'business_category_id',
        'duration_of_business',
        'net_salary',
        'profit_of_business',
        'other_income_total',
        'total_income',
        'family_expenses',
        'total_expenses',
        'total_credit_card',
        'total_existing_loan',
        'total_monthly_income',
        'total_monthly_expenses',
        'net_cash_in_hand',
        'created_by',
        'updated_by',
        'deleted_by',
        'facility_code_id',
    ];

    /**
     * Get the user that owns the GroupLoanCustomerFamilyDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id',);
    }

    /**
     * Get the user that owns the GroupLoanCustomerFamilyDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility()
    {
        return $this->belongsTo(BusinessLoanLoanCode::class,'facility_code_id',);
    }
    /**
     * Get all of the comments for the GroupLoanCreditEvaluation
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function other_incomes()
    {
        return $this->hasMany(BusinessLoanCustomerOtherIncome::class, 'evaluation_id');
    }
    /**
     * Get all of the comments for the GroupLoanCreditEvaluation
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function credit_cards()
    {
        return $this->hasMany(BusinessLoanCustomerCreditCardDetail::class, 'evaluation_id');
    }
    /**
     * Get all of the comments for the GroupLoanCreditEvaluation
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function loan_details()
    {
        return $this->hasMany(BusinessLoanCustomerLoanDetail::class, 'evaluation_id');
    }

    public function other_expenses()
    {
        return $this->hasMany(BusinessLoanCustomerOtherExpenses::class, 'evaluation_id');
    }

    public function sector()
    {
        return $this->hasOne(Sector::class,'id','business_category_id');
    }
}
