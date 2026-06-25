<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Admin\app\Models\PawningTypes;
use Modules\Customer\app\Models\Customer;
use Modules\Pawning\app\Traits\CalculatesDueInstallment;
use Modules\Pawning\Database\factories\PawningLoanFactory;

class PawningLoan extends Model
{
    use UserActivityLogger, HasFactory , CalculatesDueInstallment;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'code',
        'customer_id',
        'product_id',
        'max_loan_amount',
        'loan_amount',
        'interest_amount',
        'agreed_amount',
        'installment_amount',
        'capital_balance_amount',
        'interest_balance_amount',
        'due_installment',
        'arrears_amount',
        'od_amount',
        'due_date',
        'maturity_date',
        'settled_date',
        'created_date',
        'created_user_id',
        'approved_date',
        'approved_user_id',
        'approved_user_remark',
        'cash_issue_user_remark',
        'cash_issue_date',
        'cash_issue_user_id',
        'loan_status',
        'is_approved',
        'current_loan_amount',
        'period',
        'type_id',
        'loan_renewal_date',
        'cancel_reason',
        'canceled_user',
        'branch_id',
        'cash_register_id',
        'od_rate',
        'period_value',
    ];

    protected $table = 'pawning_loans';
   protected $appends = ['day_count','day_count_early','total_capital_amount','total_interest_amount','total_od_amount','total_early_amount','total_transaction_amount'];
    /**
     * Get all of the comments for the Loan
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function articles(): HasMany
    {
        return $this->hasMany(LoanHasArticle::class, 'loan_id');
    }

    /**
     * Get the user that owns the Loan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function created_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_user_id');
    }
    public function approved_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_user_id');
    }
    public function cash_issue_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cash_issue_user_id');
    }

    /**
     * Get all of the comments for the Loan
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */

    /**
     * Get the user that owns the Loan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(PawningTypes::class, 'type_id');
    }
    public function transactions(): HasMany
    {
        return $this->hasMany(PawningLoanTransaction::class, 'loan_id');
    }

    public function getDefaultAmountSumAttribute()
    {
        return $this->transactions->sum('default_amount');
    }
    public function getDayCountAttribute()
    {
        $createdDate = $this->loan_renewal_date;
        $today = now();
        return $today->diffInDays($createdDate);
    }
    public function getDayCountEarlyAttribute()
    {
        $createdDate = $this->cash_issue_date;
        // $createdDate = $this->created_at;
        $today = now();
        return $today->diffInDays($createdDate);
    }

    /**
     * Get all of the comments for the Loan
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(PawningPayment::class, 'loan_id');
    }

    /**
     * Get the user that owns the Loan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(LoanPeriods::class, 'period');
    }
    public function period_name(): BelongsTo
    {
        return $this->belongsTo(LoanPeriods::class, 'period');
    }

    /**
     * Get all of the comments for the Loan
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function loan_transactions(): HasMany
    {
        return $this->hasMany(PawningLoanTransaction::class, 'loan_id', 'id');
    }
    public function getTotalCapitalAmountAttribute()
    {
        return $this->transactions->sum('capital_amount');
    }
    public function getTotalInterestAmountAttribute()
    {
        return $this->transactions->sum('interest_amount');
    }
    public function getTotalOdAmountAttribute()
    {
        return $this->transactions->sum('od_amount');
    }
    public function getTotalEarlyAmountAttribute()
    {
        return $this->transactions->sum('early_settlement_fee');
    }
    public function getTotalTransactionAmountAttribute()
    {
        return $this->transactions->sum('transaction_amount');
    }
    /**
     * Get the user that owns the Loan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
      public function canceled_user_name(): BelongsTo
    {
        return $this->belongsTo(User::class, 'canceled_user');
    }
    public function cancel_request_user_name(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancel_request_user');
    }
    public function getTotalGrossWeightAttribute()
    {
        return $this->articles->sum('gross_Weight');
    }
    public function getTotalNetWeightAttribute()
    {
        return $this->articles->sum('net_Weight');
    }
    public function getTotalOtherChargeAttribute()
    {
        return $this->transactions->sum('other_charge');
    }
    public function getTotalLatterChargeAttribute()
    {
        return $this->transactions->sum('latter_charge');
    }

    public function save(array $options = [])
    {
        $this->due_installment = $this->calculateDueInstallment($this->cash_issue_date, $this->maturity_date, $this->period,$this);
        return parent::save($options);
    }

}
