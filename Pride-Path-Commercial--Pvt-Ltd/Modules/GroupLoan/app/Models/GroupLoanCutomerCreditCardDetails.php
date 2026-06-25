<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\GroupLoan\Database\factories\GroupLoanCutomerCreditCardDetailsFactory;

class GroupLoanCutomerCreditCardDetails extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'evaluation_id',
        'bank_name',
        'credit_limit',
        'status',
        'monthly_comitment',
        'created_by',
        'updated_by',
        'deleted_by',
    ];


    protected $table = 'group_loan_cutomer_credit_card_details';
}
