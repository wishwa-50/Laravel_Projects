<?php

namespace Modules\BusinessLoan\app\Models;

use App\Models\Traits\UserActivityLogger;

use App\Models\Traits\BranchFilterTrait;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Customer\app\Models\Customer;

class BusinessLoanFacilityDetails extends Model
{
    use UserActivityLogger, HasFactory, BranchFilterTrait;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_code',
        'customer_id',
        'product_id',
        'period',
        'facility_amount',
        'agreed_amount',
        'interest_amount',
        'interest_rate',
        'no_installment',
        'capital_balance',
        'current_balance',
        'interest_balance',
        'installment',
        'repayment_type',
        'arrears_amount',
        'default_arrears',
        'due_date',
        'inspection_date',
        'maturity_date',
        'grunting_date',
        'settled_date',
        'od_rate',
        'over_payment',
        'due_installment_count',
        'grace_period_arrears',
        'arrears_count',
        'facility_charges_status',
        'facility_status',
        'approved_status',
        'created_by',
        'updated_by',
        'deleted_by',
        'route_id',
        'period_id',
        'agreement_status',
        'issue_date',
        'reminder_type',
        'sync_status',
    ];

    protected $appends = ['branch', 'total_paid_capital', 'total_paid_interest',];

    public function getBranchAttribute()
    {
        $branch = BusinessLoanLoanCode::with('branch')->where('facility_code', $this->facility_code)->get()->first();

        if (!$branch) {
            return null;
        }

        return $branch->branch;
    }

    protected $table = 'business_loan_facility_details';

    public function products()
    {
        return $this->belongsTo(BusinessLoanProduct::class, 'product_id', 'id');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'id', 'customer_id');
    }

    public function bank_details()
    {
        return $this->HasOne(BusinessLoanFacilityHasBankDetails::class, 'facility_id');
    }


    public function charges()
    {
        return $this->hasMany(BussinessLoanFacilityHasCharge::class, 'facility_id', 'id');
    }
    public function loan_code()
    {
        return $this->hasOne(BusinessLoanLoanCode::class, 'facility_code', 'facility_code');
    }

    /**
     * Get the user that owns the BusinessLoanFacilityDetails
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function route(): BelongsTo
    {
        return $this->belongsTo(BusinessLoanRoute::class, 'route_id', 'id');
    }

    /**
     * Get all of the comments for the GroupLoanFacilityDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function approvals(): HasMany
    {
        return $this->hasMany(BusinessLoanFacilityApproval::class, 'facility_id');
    }

    // public function has_cancel()
    // {
    //     return $this->HasOne(FacilityHasCancellation::class,'facility_id');
    // }

    public function has_reminder_letter()
    {
        return $this->hasMany(BusinessLoanReminderLetter::class,'facility_id','id');
    }
    /**
     * Get the user that owns the GroupLoanFacilityDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    /**
     * Get all of the comments for the GroupLoanFacilityDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(BusinessLoanPayment::class, 'facility_id');
    }

    public function paid_capital_interests(): HasMany
    {
        return $this->hasMany(BusinessLoanPaidCapitalInterest::class, 'facility_id');
    }
    public function payment_transaction_summaries(): HasMany
    {
        return $this->hasMany(BusinessLoanPaymentTransactionSummery::class, 'facility_id');
    }
    public function getTotalPaymentsAttribute(): float
    {
        return $this->payments->where('status', 'confirm')->sum('paid_amount') ?? 0.00;
    }
    public function getTotalPaidCapitalAttribute(): float
    {
        return $this->paid_capital_interests->where('status', 'paid')->sum('paid_capital') ?? 0.00;
    }
    public function getTotalPaidInterestAttribute(): float
    {
        return $this->paid_capital_interests->where('status', 'paid')->sum('paid_interest') ?? 0.00;
    }
    public function getTotalPaidDefaultAttribute(): float
    {
        return $this->paid_capital_interests->where('status', 'paid')->sum('paid_default') ?? 0.00;
    }
    public function getTotalDueInterestAttribute(): float
    {
        return $this->payment_transaction_summaries->where('status', 'confirm')->where('credit', '0')->sum('interest') ?? 0.00;
    }
    public function facility_cancel()
    {
        return $this->hasMany(BusinessLoanFacilityCancel::class, 'facility_id');
    }

    public function facility_has_guarantees()
    {
        return $this->hasMany(BusinessLoanFacilityHasGuarantor::class, 'facility_code','facility_code');
    }
}
