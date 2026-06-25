<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Customer\app\Models\Customer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\Database\factories\GroupLoanRescheduleFactory;

class GroupLoanReschedule extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'customer_id',
        'total_paid',
        'paid_capital',
        'paid_interest',
        'paid_default',
        'areas_amount',
        'balance_amount',
        'future_capital',
        'future_interest',
        'facility_status',
        're_schedule_rate',
        're_schedule_period_id',
        'schedule_facility_amount',
        'schedule_facility_installment',
        'no_of_installments',
        'status',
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

    protected $table = 'group_loan_reschedules';
    /**
     * Get the user that owns the GroupLoanReSchedule
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility()
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function loan_period()
    {
        return $this->belongsTo(LoanPeriods::class, 're_schedule_period_id');
    }
}
