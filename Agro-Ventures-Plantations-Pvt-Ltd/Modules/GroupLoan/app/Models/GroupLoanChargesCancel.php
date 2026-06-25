<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\GroupLoan\Database\factories\GroupLoanChargesCancelFactory;

class GroupLoanChargesCancel extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'charges_id',
        'status',
        'request_user',
        'request_user_remark',
        'approved_user',
        'approved_user_remark',
        'request_date',
        'approved_date',
        'reject_user_remark',
        'reject_user',
    ];
    protected $table = 'group_loan_charges_cancels';
    public function facility(): BelongsTo
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id');
    }
    /**
     * Get the user that owns the FacilityCancel
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function request_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'request_user');
    }
    public function approved_user_name(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_user');
    }
    public function reject_user_name(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reject_user');
    }
    /**
     * Get the user that owns the GroupLoanChargesCancel
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function charges(): BelongsTo
    {
        return $this->belongsTo(GroupLoanCharges::class, 'charges_id');
    }
}
