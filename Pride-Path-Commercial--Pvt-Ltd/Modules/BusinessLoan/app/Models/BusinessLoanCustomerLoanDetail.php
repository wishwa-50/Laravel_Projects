<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BusinessLoan\Database\factories\BusinessLoanCustomerLoanDetailFactory;

class BusinessLoanCustomerLoanDetail extends Model
{
    use UserActivityLogger, HasFactory;

    protected $table = 'business_loan_customer_loan_details';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'evaluation_id',
        'company',
        'amount',
        'status',
        'installment',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

}
