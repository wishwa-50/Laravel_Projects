<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BusinessLoan\Database\factories\BusinessLoanCustomerOtherIncomeFactory;

class BusinessLoanCustomerOtherIncome extends Model
{
    use UserActivityLogger, HasFactory;

    protected $table = 'business_loan_customer_other_incomes';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'evaluation_id',
        'description',
        'amount',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

}
