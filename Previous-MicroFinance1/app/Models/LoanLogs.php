<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanLogs extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = 'loan_logs';

    protected $fillable = [
        'customer_loan_id',
        'date_time',
        'type',
        'type_id',
        'description',
        'amount',
        'paid_other_charges',
        'paid_panalty',
        'paid_interest',
        'paid_capital',
        'paid_saving',
        'paid_recovery',
        'other_charge_balance',
        'panalty_balance',
        'interest_balance',
        'capital_balance',
        'pending_saving_balance',
        'collected_saving_balance',
        'total_pending_balance',
        'note',
    ];

    public function customerLoan()
    {
        return $this->belongsTo(CustomerLoan::class, 'customer_loan_id', 'id');
    }
}
