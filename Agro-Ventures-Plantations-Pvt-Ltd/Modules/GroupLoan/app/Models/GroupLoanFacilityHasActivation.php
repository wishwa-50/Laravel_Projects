<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\GroupLoan\Database\factories\GroupLoanFacilityHasActivationFactory;

class GroupLoanFacilityHasActivation extends Model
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
    ];

    protected static function newFactory(): GroupLoanFacilityHasActivationFactory
    {
        //return GroupLoanFacilityHasActivationFactory::new();
    }
}
