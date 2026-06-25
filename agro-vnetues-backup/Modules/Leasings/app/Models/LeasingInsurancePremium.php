<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingInsurancePremiumFactory;

class LeasingInsurancePremium extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'vehicle_detail_id',
        'insurance_company_id',
        'insurance_amount',
        'insurance_premium',
        'starting_date',
        'expiry_date',
    ];

    protected $table = 'leasing_insurance_premia';
}
