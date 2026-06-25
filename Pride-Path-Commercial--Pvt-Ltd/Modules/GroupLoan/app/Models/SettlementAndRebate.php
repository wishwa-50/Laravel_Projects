<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo as RelationsBelongsTo;
use Modules\GroupLoan\Database\factories\SettlementAndRebateFactory;
use Yajra\DataTables\Html\Editor\Fields\BelongsTo;

class SettlementAndRebate extends Model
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
        'intrest_rate',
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
    protected $table = 'group_loan_settlement_and_rebates';

    /**
     * Get the user that owns the SettlementAndRebate
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): RelationsBelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function request_user(): RelationsBelongsTo
    {
        return $this->belongsTo(User::class, 'requested_user_id');
    }
    /**
     * Get the user that owns the SettlementAndRebate
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): RelationsBelongsTo
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id');

    }
}
