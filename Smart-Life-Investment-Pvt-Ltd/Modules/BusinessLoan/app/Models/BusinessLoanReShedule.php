<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\BusinessLoan\Database\factories\BusinessLoanReSheduleFactory;
use Modules\Customer\app\Models\Customer;

class BusinessLoanReShedule extends Model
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
        'facility_ststus',
        're_schedule_rate',
        're_schedule_period_id',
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

    protected $table = 'business_loan_re_shedules';

    /**
     * Get the user that owns the BusinessLoanReShedule
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(BusinessLoanFacilityDetails::class, 'facility_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function loan_period(): BelongsTo
    {
        return $this->belongsTo(LoanPeriods::class, 're_schedule_period_id');
    }


}
