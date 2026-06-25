<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\PersonalLoan\Database\factories\PersonalLoanFacilityHasChargeFactory;

class PersonalLoanFacilityHasCharge extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'charge_id',
        'value',
        'value_type',
    ];

    protected $table = 'personal_loan_facility_has_charges';

    public function charge_name(): BelongsTo
    {
        return $this->belongsTo(LoanChargesType::class, 'charge_id');
    }
}
