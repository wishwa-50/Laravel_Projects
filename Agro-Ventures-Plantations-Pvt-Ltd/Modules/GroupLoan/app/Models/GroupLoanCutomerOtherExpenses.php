<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\GroupLoan\Database\factories\GroupLoanCutomerOtherExpensesFactory;

class GroupLoanCutomerOtherExpenses extends Model
{
    use UserActivityLogger, HasFactory;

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
    protected $table = 'group_loan_cutomer_other_expenses';

}
