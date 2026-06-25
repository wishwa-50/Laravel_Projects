<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\Traits\BranchFilterTrait;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\Database\factories\LeasingFacilityDetailFactory;

class LeasingFacilityDetail extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, BranchFilterTrait;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_code',
        'agreed_amount',
        'customer_id',
        'product_id',
        'period_id',
        'period',
        'facility_amount',
        'interest_rate',
        'no_of_installment',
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
        'market_value',
        'vehicle_value',
        'arrears_count',
        'facility_charges_status',
        'facility_status',
        'approved_status',
        'data_sheet_status',
        'down_payment',
        'stamp_duty_applicable',
        'stamp_duty',
        'final_facility_amount',
        'insurance_premium',
        'rmv_charges',
        'introducer_commission_amount',
        'insurance_premium_capitalize',
        'rmv_charges_capitalize',
        'commission_amount_capitalize',
        'cheque_define_status',
        'created_by',
        'updated_by',
        'deleted_by',
        'interest_amount',
        'cash_in_hand_insurance_premium',
        'capitalized_insurance_premium',
        'cash_in_hand_rmv_charges',
        'capitalized_rmv_charge',
        'commission_rate',
        'reminder_type',
        'po_print_status',
        'agreement_status',
        'cr_book_status',
        'valuation_charges',
        'valuation_charges_capitalize',
        'doc_charges',
        'doc_charges_capitalize',
        'staff_commission',
        'staff_commission_capitalize',
    ];

    protected $table = 'leasing_facility_details';

    public function customer()
    {
        return $this->hasOne(Customer::class, 'id', 'customer_id');
    }

    public function products()
    {
        return $this->belongsTo(LeasingProduct::class, 'product_id', 'id');
    }

    public function charges()
    {
        return $this->hasMany(LeasingFacilityHasCharges::class, 'facility_id', 'id');
    }

    public function bank_details()
    {
        return $this->HasOne(LeasingHasBankDetails::class, 'facility_id');
    }

    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function fdo()
    {
        return $this->hasMany(LeasingHasFDOs::class, 'facility_id', 'id');
    }

    public function approvals()
    {
        return $this->hasMany(LeasingFacilityApproval::class, 'facility_id');
    }
    public function payments(): HasMany
    {
        return $this->hasMany(LeasingPayment::class, 'facility_id');
    }
    public function paid_capital_interests(): HasMany
    {
        return $this->hasMany(LeasingPaidCapitalInterest::class, 'facility_id');
    }
    public function payment_transaction_summaries(): HasMany
    {
        return $this->hasMany(LeasingPaymentTransactionSummery::class, 'facility_id');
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

    public function vehicle_detail()
    {
        return $this->hasOne(LeasingVehicleDetail::class, 'id');
    }

    public function facility_cancel()
    {
        return $this->hasMany(LeasingFacilityCancel::class, 'facility_id');
    }

    public function cheque_define()
    {
        return $this->hasOne(LeasingChequeDefine::class, 'facility_id');
    }

    public function insurance_payment()
    {
        return $this->hasMany(LeasingInsurancePremium::class, 'facility_id', 'id');
    }

    public function reminder_letters()
    {
        return $this->hasMany(LeasingReminderLetter::class, 'facility_id', 'id');
    }
    public function getTotalDebitNoteAttribute(): float
    {
        return $this->payment_transaction_summaries->whereIn('transaction_category', ['debit_note'])->where('payment_type', 'debit')->sum('amount') ?? 0.00;
    }
    public function getTotalCreditNoteAttribute(): float
    {
        return $this->payment_transaction_summaries->whereIn('transaction_category', ['credit_note'])->sum('amount') ?? 0.00;
    }
}
