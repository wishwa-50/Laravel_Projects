<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\Traits\BranchFilterTrait;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Leasings\Database\factories\LeasingFacilityChargeFactory;

class LeasingFacilityCharge extends Model
{
    use UserActivityLogger, HasFactory,BranchFilterTrait;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_code',
        'facility_id',
        'charges_type',
        'charge_amount',
        'payment_amount',
        'balance_amount',
        'payment_type',
        'cheque_no',
        'cheque_date',
        'reference_no',
        'status',
        'remark',
        'reject_remark',
        'status_by',
        'status_ip',
        'created_by',
        'updated_by',
        'receipt_no',
        'cash_register_id',
    ];
    protected $table = 'leasing_facility_charges';

    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    /**
     * Get the user that owns the BusinessLoanFacilityCharge
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(LeasingFacilityDetail::class, 'facility_id', 'id');
    }
}
