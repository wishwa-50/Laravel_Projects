<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\PersonalLoan\Database\factories\PersonalLoanCustomerOtherExpensesFactory;

class PersonalLoanCustomerOtherExpenses extends Model
{
    use UserActivityLogger, HasFactory;

    protected $table = 'personal_loan_customer_other_expenses';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'evaluation_id',
        'description',
        'expenses',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
}
