<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Admin\Database\factories\CompulsorySavingFactory;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;

class CompulsorySaving extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'date',
        'type',
        'transaction_id',
        'customer_id',
        'facility_id',
        'amount',
        'balance',
    ];

    protected $table = 'compulsory_savings';

    /**
     * Get all of the comments for the CompulsorySaving
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransactionSummery::class, 'transaction_id', 'id');
    }

    /**
     * Get all of the comments for the CompulsorySaving
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function facilities(): HasMany
    {
        return $this->hasMany(GroupLoanFacilityDetail::class, 'facility_id', 'id');
    }

}
