<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\app\Models\Branch;
use Modules\Customer\app\Models\Customer;
use Modules\PersonalLoan\Database\factories\PersonalLoanLoanCodeFactory;

class PersonalLoanLoanCode extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'facility_code',
        'branch_id',
    ];

    protected $table = 'personal_loan_loan_codes';

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
    /**
     * Get the customer that owns the BusinessLoanLoanCode
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
