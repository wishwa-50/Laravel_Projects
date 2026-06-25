<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPayments extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'customer_payments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'date_time',
        'repayment_option',
        'payment_type',
        'collected_account',
        'cheque_no',
        'name_on_the_cheque',
        'cheque_date',
        'cheque_type',
        'cheque_receipt_image_path',
        'payble_installment_amount',
        'paid_for_loan',
        'paid_for_saving',
        'total_paid_amount',
        'paid_other_charges',
        'paid_panalty',
        'paid_interest',
        'paid_capital',
        'paid_payble_saving',
        'paid_seperate_saving',
        'paid_recovery',
        'total_othercharges_balance_after',
        'total_panalty_after',
        'total_interest_balance_after',
        'total_capital_balance_after',
        'total_payble_saving_balance_after',
        'total_paid_saving_balance_after',
        'total_recovery_balance_after',
        'total_pending_balance_after',
        'total_arears_balance_after_pay',
        'arears_paid_amount',
        'normal_paid_amount',
        'over_paid_amount',
        'paid_status_type',
        'payment_processed_status',
        'payment_reversal_status',
        'payment_reversal_reason',
        'payment_reversal_userid',
        'payment_reversal_date_time',
        'image_filepath',
        'center_id',
        'routs_id',
        'company_user_id',
        'customer_loan_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'cheque_date' => 'datetime',
        'payment_reversal_date_time' => 'datetime',
        'payble_installment_amount' => 'decimal:2',
        'paid_for_loan' => 'decimal:2',
        'paid_for_saving' => 'decimal:2',
        'total_paid_amount' => 'decimal:2',
        'paid_other_charges' => 'decimal:2',
        'paid_panalty' => 'decimal:2',
        'paid_interest' => 'decimal:2',
        'paid_capital' => 'decimal:2',
        'paid_payble_saving' => 'decimal:2',
        'paid_seperate_saving' => 'decimal:2',
        'paid_recovery' => 'decimal:2',
        'total_othercharges_balance_after' => 'decimal:2',
        'total_panalty_after' => 'decimal:2',
        'total_interest_balance_after' => 'decimal:2',
        'total_capital_balance_after' => 'decimal:2',
        'total_payble_saving_balance_after' => 'decimal:2',
        'total_paid_saving_balance_after' => 'decimal:2',
        'total_recovery_balance_after' => 'decimal:2',
        'total_pending_balance_after' => 'decimal:2',
        'total_arears_balance_after_pay' => 'decimal:2',
        'arears_paid_amount' => 'decimal:2',
        'normal_paid_amount' => 'decimal:2',
        'over_paid_amount' => 'decimal:2',
    ];

    /**
     * Get the center that owns the payment.
     */
    public function center()
    {
        return $this->belongsTo(Center::class, 'center_id');
    }

    /**
     * Get the route that owns the payment.
     */
    public function route()
    {
        return $this->belongsTo(Route::class, 'routs_id', 'id_route');
    }

    /**
     * Get the company user that owns the payment.
     */
    public function companyUser()
    {
        return $this->belongsTo(User::class, 'company_user_id');
    }

    /**
     * Get the customer loan that owns the payment.
     */
    public function customerLoan()
    {
        return $this->belongsTo(CustomerLoan::class, 'customer_loan_id', 'id');
    }
}
