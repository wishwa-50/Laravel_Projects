<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\GroupLoan\Database\factories\GroupLoanCutomerLoanDetailsFactory;

class GroupLoanCutomerLoanDetails extends Model
{
    use UserActivityLogger, HasFactory;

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
    protected $table = 'group_loan_cutomer_loan_details';
}

