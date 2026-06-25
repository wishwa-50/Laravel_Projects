<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BusinessLoan\Database\factories\BusinessLoanCustomerCreditCardDetailFactory;

class BusinessLoanCustomerCreditCardDetail extends Model
{
    use UserActivityLogger, HasFactory;

    protected $table = 'business_loan_customer_credit_card_details';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'evaluation_id',
        'bank_name',
        'credit_limit',
        'status',
        'monthly_commitment',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

}
