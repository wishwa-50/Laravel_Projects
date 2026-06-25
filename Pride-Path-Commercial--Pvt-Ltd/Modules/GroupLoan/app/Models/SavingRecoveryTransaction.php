<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Faker\Provider\ar_EG\Payment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\Database\factories\SavingRecoveryTransactionFactory;

class SavingRecoveryTransaction extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'account_id',
        'receipt_id',
        'facility_id',
        'amount_recovered',
        'recovery_date',
        'created_by',
        'updated_by',
    ];


    protected $table = 'saving_recovery_transactions';

    /**
     * Get the user that owns the SavingRecoveryTransaction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    /**
     * Get the user that owns the SavingRecoveryTransaction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(SavingAccount::class, 'account_id', 'id');
    }

    /**
     * Get the user that owns the SavingRecoveryTransaction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(GroupLoanPayment::class, 'receipt_id', 'id');
    }

    /**
     * Get the user that owns the SavingRecoveryTransaction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id', 'id');
    }
}
