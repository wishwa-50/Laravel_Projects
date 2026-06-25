<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Leasings\Database\factories\LeasingSettlementAndRebateFactory;

class LeasingSettlementAndRebate extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'granting_date',
        'due_count',
        'facility_amount',
        'interest_amount',
        'installment_amount',
        'total_paid_amount',
        'total_paid_capital',
        'total_paid_interest',
        'total_paid_default',
        'interest_rate',
        'total_areas',
        'loan_balance_amount',
        'future_interest',
        'loan_status',
        'rebate',
        'deduction_amount',
        'new_loan_balance',
        'status',
        'period',
        'request_ip',
        'approved_ip',
        'request_remark',
        'approved_remark',
        'requested_user_id',
        'approved_user_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $table = 'leasing_settlement_and_rebates';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function request_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_user_id');
    }

    /**
     * Get the user that owns the SettlementAndRebate
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(LeasingFacilityDetail::class, 'facility_id');

    }
}
