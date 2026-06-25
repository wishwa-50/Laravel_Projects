<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BusinessLoan\Database\factories\BusinessLoanCompulsorySavingFactory;

class BusinessLoanCompulsorySaving extends Model
{
    use UserActivityLogger, HasFactory;

    protected $table = 'business_loan_compulsory_savings';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'amount',
    ];
}
