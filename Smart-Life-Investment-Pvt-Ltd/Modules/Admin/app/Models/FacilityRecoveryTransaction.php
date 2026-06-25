<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\Database\factories\FacilityRecoveryTransactionFactory;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;

class FacilityRecoveryTransaction extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'amount_recovered',
        'recovery_date',
        'created_by',
        'updated_by',
        'facility_id',
        'status',
        'approved_user',
        'approved_comment',
        'reject_user',
        'reject_comment',
        'request_date',
        'approved_date',
        'reject_date',
    ];
    protected $table = 'facility_recovery_transactions';

    /**
     * Get the user that owns the FacilityRecoveryTransaction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    /**
     * Get the user that owns the FacilityRecoveryTransaction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updated_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
    public function approved_user_name(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_user', 'id');
    }
    public function reject_user_name(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reject_user', 'id');
    }
    /**
     * Get the user that owns the FacilityRecoveryTransaction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id', 'id');
    }
}
