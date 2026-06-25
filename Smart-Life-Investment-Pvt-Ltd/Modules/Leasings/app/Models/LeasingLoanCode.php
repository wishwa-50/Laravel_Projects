<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Customer\app\Models\Customer;
use Modules\Leasings\Database\factories\LeasingLoanCodeFactory;

class LeasingLoanCode extends Model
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

    protected $table = 'leasing_loan_codes';
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', );
    }
}
