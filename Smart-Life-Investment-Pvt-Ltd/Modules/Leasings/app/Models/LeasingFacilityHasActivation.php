<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingFacilityHasActiatonFactory;

class LeasingFacilityHasActivation extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'approved_user_id',
        'ip',
        'date_time',
        'status',
        'payment_type',
        'bank_id',
        'detail_id',
        'reference',
    ];
    protected $table = 'leasing_facility_has_activations';
}
