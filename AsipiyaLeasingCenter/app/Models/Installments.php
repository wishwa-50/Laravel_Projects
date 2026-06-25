<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Installments extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'installments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_loan_id',
        'no',
        'type',
        'due_date',
        'collection_date',
        'penalty_date',
        'capital_amount',
        'interest_amount',
        'installment_amount',
        'penalty_amount',
        'saving_amount',
        'additional_charges_amount',
        'total_amount',
        'paid_total',
        'addtional_charge_balance',
        'panalty_balance',
        'saving_balance',
        'interest_balance',
        'capital_balance',
        'total_balance',
        'status',
        'panalty_status',
        'panalty_mode',
        'last_panalty_date',
        'panalty_count',
        'ontime_payment_precentage',
        'arears_day_count_on_settlement',
        'branch_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'due_date' => 'datetime',
        'collection_date' => 'datetime',
        'penalty_date' => 'datetime',
        'last_panalty_date' => 'datetime',
        'capital_amount' => 'decimal:2',
        'interest_amount' => 'decimal:2',
        'installment_amount' => 'decimal:2',
        'penalty_amount' => 'decimal:2',
        'saving_amount' => 'decimal:2',
        'additional_charges_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_total' => 'decimal:2',
        'addtional_charge_balance' => 'decimal:2',
        'panalty_balance' => 'decimal:2',
        'saving_balance' => 'decimal:2',
        'interest_balance' => 'decimal:2',
        'capital_balance' => 'decimal:2',
        'total_balance' => 'decimal:2',
        'ontime_payment_precentage' => 'decimal:2',
        'panalty_count' => 'integer',
        'arears_day_count_on_settlement' => 'integer',
    ];

    /**
     * Get the customer loan that owns the installment.
     */
    public function customerLoan()
    {
        return $this->belongsTo(CustomerLoan::class, 'customer_loan_id');
    }

    /**
     * Get the branch that owns the installment.
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}
