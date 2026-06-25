<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Customer\app\Models\Customer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingRescheduleFactory;

class LeasingReschedule extends Model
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

    public function facility()
    {
        return $this->belongsTo(LeasingFacilityDetail::class, 'facility_id');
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
