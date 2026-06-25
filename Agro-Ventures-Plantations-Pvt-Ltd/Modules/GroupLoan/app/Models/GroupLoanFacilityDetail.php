<?php

namespace Modules\GroupLoan\app\Models;

use Attribute;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BranchFilterTrait;
use App\Models\Traits\UserActivityLogger;
use Modules\Customer\app\Models\Customer;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\FacilityCashOut;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\GroupLoan\app\Models\CustomerFollwUps;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\BusinessLoan\app\Models\GroupLoanCharges;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GroupLoanFacilityDetail extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, BranchFilterTrait;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_code',
        'customer_id',
        'product_id',
        'period',
        'period_id',
        'facility_amount',
        'interest_rate',
        'no_installment',
        'capital_balance',
        'current_balance',
        'interest_balance',
        'installment',
        'arrears_amount',
        'default_arrears',
        'due_date',
        'inspection_date',
        'maturity_date',
        'settled_date',
        'grunting_date',
        'od_rate',
        'over_payment',
        'due_installment_count',
        'grace_period_arrears',
        'arrears_count',
        'facility_charges_status',
        'facility_status',
        'approved_status',
        'ref_no',
        'data_sheet_status',
        'created_by',
        'updated_by',
        'deleted_by',
        'repayment_type',
        'agreed_amount',
        'sync_status',
        'reminder_type',
        'transfer_to_final_approval',
        'attachment',
        'facility_type',
    ];

    protected $appends = ['center', 'total_paid_capital', 'total_paid_interest', 'document_fee', 'service_fee'];

    public function getApprovedStatusAttribute($value)
    {
        switch ($value) {
            case 'pm-approve':
                return 'head-office-approve';
            case 'hoo-approve':
                return 'final-approve';
            default:
                return $value;
        }
    }

    public function getCenterAttribute()
    {
        $center = GroupLoanLoanCode::with('center')->where('facility_code', $this->facility_code)->get()->first();

        if (!$center) {
            return null;
        }

        return $center->center;
    }

    protected $table = 'group_loan_facility_details';

    public function products()
    {
        return $this->belongsTo(GroupLoanProduct::class, 'product_id', 'id');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'id', 'customer_id');
    }

    public function charges()
    {
        return $this->hasMany(GroupLoanFacilityHasCharge::class, 'facility_id', 'id');
    }

    public function bank_details()
    {
        return $this->HasOne(GroupLoaFacilityHasBankDetails::class, 'facility_id');
    }

    /**
     * Get all of the comments for the GroupLoanFacilityDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function approvals(): HasMany
    {
        return $this->hasMany(FacilityApproval::class, 'facility_id');
    }

    public function has_cancel()
    {
        return $this->HasOne(FacilityHasCancellation::class, 'facility_id');
    }

    public function has_reminder_letter()
    {
        return $this->hasMany(GroupLoanReminderLetters::class, 'facility_id', 'id');
    }

    /**
     * Get the user that owns the GroupLoanFacilityDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function loan_code()
    {
        return $this->hasOne(GroupLoanLoanCode::class, 'facility_code', 'facility_code');
    }

    /**
     * Get all of the comments for the GroupLoanFacilityDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(GroupLoanPayment::class, 'facility_id');
    }

    public function paid_capital_interests(): HasMany
    {
        return $this->hasMany(PaidCapitalInterest::class, 'facility_id');
    }

    public function payment_transaction_summaries(): HasMany
    {
        return $this->hasMany(PaymentTransactionSummery::class, 'facility_id');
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
    public function getTotalPaidSavingsAttribute(): float
    {
        return $this->paid_capital_interests->where('status', 'paid')->sum('savings') ?? 0.00;
    }

    public function getTotalDueInterestAttribute(): float
    {
        return $this->payment_transaction_summaries->where('status', 'confirm')->where('credit', '0')->sum('interest') ?? 0.00;
    }
    public function getTotalDueAttribute(): float
    {
        return $this->payment_transaction_summaries->whereIn('transaction_category', ['weekly_installment', 'monthly_installment'])->where('payment_type', 'debit')->sum('amount') ?? 0.00;
    }
    public function getTotalDebitNoteAttribute(): float
    {
        return $this->payment_transaction_summaries->whereIn('transaction_category', ['debit_note'])->where('payment_type', 'debit')->sum('amount') ?? 0.00;
    }
    public function getTotalCreditNoteAttribute(): float
    {
        return $this->payment_transaction_summaries->whereIn('transaction_category', ['credit_note'])->sum('amount') ?? 0.00;
    }
    /**
     * Get all of the comments for the GroupLoanFacilityDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function facility_cancel(): HasMany
    {
        return $this->hasMany(FacilityCancel::class, 'facility_id');
    }

    public function mapping()
    {
        return $this->HasOne(GroupMapping::class, 'facility_code', 'facility_code');
    }

    public function getDocumentFeeAttribute()
    {
        return $this->charges()
            ->whereHas('charge_name', function ($query) {
                $query->whereIn('loan_charge', [
                    'Document Charges',
                    'document charges',
                    'Document_Charges',
                    'Document Fee',
                    'Document_Fee',
                    'document_fee',
                    'document fee',
                    'Document'
                ]);
            })
            ->first();
    }
    public function getServiceFeeAttribute()
    {
        return $this->charges()
            ->whereHas('charge_name', function ($query) {
                $query->whereIn('loan_charge', [
                    'Service Charges',
                    'Loan Protection Fund',
                    'service charges',
                    'Service_Charges',
                    'Service Fee',
                    'Service_Fee',
                    'service_fee',
                    'service fee'
                ]);
            })
            ->first();
    }

    public function getInsuranceFeeAttribute()
    {
        return $this->charges()
            ->whereHas('charge_name', function ($query) {
                $query->whereIn('loan_charge', [
                    'Insurance Charges',
                    // 'Loan Protection Fund',
                    'insurance charges',
                    'Insurance_Charges',
                    'Insurance Fee',
                    'Insurance_Fee',
                    'insurance_fee',
                    'insurance fee'
                ]);
            })
            ->first();
    }

    public function hasPeriod()
    {
        return $this->hasOne(GroupLoanProductHasPeriod::class, 'id', 'period_id');
    }

    /**
     * Get the user associated with the GroupLoanFacilityDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function latest_facility_cancel(): HasOne
    {
        return $this->hasOne(FacilityCancel::class, 'facility_id')->latest();
    }

    /**
     * Get the user associated with the GroupLoanFacilityDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */

    public function facility_reject(): HasOne
    {
        return $this->hasOne(FacilityApproval::class, 'facility_id', 'id')->latest();
    }

    public function facility_has_folowups(): HasMany
    {
        return $this->hasMany(CustomerFollwUps::class, 'facility_id', 'id');
    }

    public function latest_facility_followup(): HasOne
    {
        return $this->hasOne(CustomerFollwUps::class, 'facility_id', 'id')->latest();
    }

    public function has_facility_cash_out(){
        return $this->hasOne(FacilityCashOut::class, 'facility_id');
    }
}
