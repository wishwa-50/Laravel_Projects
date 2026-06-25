<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\Database\factories\CompulsorySavingRefundFactory;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;

class CompulsorySavingRefund extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'customer_id',
        'refund_amount',
        'refund_date',
        'created_by',
        'updated_by',
        'status',
        'approved_user',
        'approved_comment',
        'reject_user',
        'reject_comment',
        'payment_type',
        'request_comment',
        'request_date',
        'approved_date',
        'reject_date',
    ];
    protected $table = 'compulsory_saving_refunds';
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

    public function facility(): BelongsTo
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id', 'id');
    }
    public function approved_user_name(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_user', 'id');
    }
    public function reject_user_name(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reject_user', 'id');
    }



}
