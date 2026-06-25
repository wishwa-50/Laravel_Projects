<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\PersonalLoan\Database\factories\PersonalLoanCustomerLoanDetailFactory;

class PersonalLoanCustomerLoanDetail extends Model
{
    use UserActivityLogger, HasFactory;

    protected $table = 'personal_loan_customer_loan_details';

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
