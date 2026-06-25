<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\GroupLoan\Database\factories\GroupLoanLoanCodeFactory;

class GroupLoanLoanCode extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'facility_code',
        'branch_id',
        'center_id'
    ];
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'group_loan_loan_codes';

    public function center()
    {
        return $this->belongsTo(GroupLoanCenter::class);
    }
}
