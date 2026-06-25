<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\PersonalLoan\Database\factories\PersonalLoanFacilitySingleFacilityActiveFactory;

class PersonalLoanFacilitySingleFacilityActive extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'reference',
        'payment_type',
        'bank_id',
        'detail_id',
        'active_by',
    ];

    protected $table = 'personal_loan_facility_single_facility_actives';



    protected static function newFactory(): PersonalLoanFacilitySingleFacilityActiveFactory
    {
        //return PersonalLoanFacilitySingleFacilityActiveFactory::new();
    }
}
