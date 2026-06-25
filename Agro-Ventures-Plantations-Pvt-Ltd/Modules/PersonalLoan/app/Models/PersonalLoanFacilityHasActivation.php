<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\PersonalLoan\Database\factories\PersonalLoanFacilityHasActivationFactory;

class PersonalLoanFacilityHasActivation extends Model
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
    protected $table = 'personal_loan_facility_has_activations';
}
