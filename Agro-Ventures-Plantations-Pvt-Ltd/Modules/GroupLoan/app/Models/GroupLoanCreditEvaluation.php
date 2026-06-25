<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Admin\app\Models\BusinessCategories;
use Modules\Admin\app\Models\Sector;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\Database\factories\GroupLoanCreditEvaluationFactory;

class GroupLoanCreditEvaluation extends Model
{
    use UserActivityLogger, HasFactory;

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

    protected $table = 'group_loan_credit_evaluations';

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
    public function facility(): BelongsTo
    {
        return $this->belongsTo(GroupLoanLoanCode::class, 'facility_code_id',);
    }

    /**
     * Get all of the comments for the GroupLoanCreditEvaluation
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function other_incomes(): HasMany
    {
        return $this->hasMany(GroupLoanCustomerOtherIncome::class, 'evaluation_id');
    }

    /**
     * Get all of the comments for the GroupLoanCreditEvaluation
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function credit_cards(): HasMany
    {
        return $this->hasMany(GroupLoanCutomerCreditCardDetails::class, 'evaluation_id');
    }

    /**
     * Get all of the comments for the GroupLoanCreditEvaluation
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function laon_details(): HasMany
    {
        return $this->hasMany(GroupLoanCutomerLoanDetails::class, 'evaluation_id');
    }

    public function other_expenses(): HasMany
    {
        return $this->hasMany(GroupLoanCutomerOtherExpenses::class, 'evaluation_id');
    }

    public function sector()
    {
        return $this->hasOne(Sector::class,'id');
    }
}
