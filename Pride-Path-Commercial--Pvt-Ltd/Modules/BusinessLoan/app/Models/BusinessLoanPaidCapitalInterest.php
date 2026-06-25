<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BusinessLoan\Database\factories\BusinessLoanPaidCapitalInterestFactory;

class BusinessLoanPaidCapitalInterest extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'paid_capital',
        'paid_interest',
        'over_payment',
        'paid_default',
        'paid_debit',
        'date_time',
        'status',
        'savings',
        'created_by',
        'updated_by',
        'deleted_by',
        'receipt_no',
        'balance'
    ];

    protected $table = 'business_loan_paid_capital_interests';
}
