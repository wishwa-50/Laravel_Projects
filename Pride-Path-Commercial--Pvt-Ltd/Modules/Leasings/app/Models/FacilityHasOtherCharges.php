<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\FacilityHasOtherChargesFactory;

class FacilityHasOtherCharges extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'charges_type',
        'facility_id',
        'amount',
        'charges_status',
    ];

    protected $table = 'facility_has_other_charges';
    protected static function newFactory(): FacilityHasOtherChargesFactory
    {
        //return FacilityHasOtherChargesFactory::new();
    }
}
