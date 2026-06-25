<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BusinessLoan\Database\factories\BusinessLoanSingleFacilityActiveFactory;

class BusinessLoanSingleFacilityActive extends Model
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
        'ref_no',
    ];

    protected $table = 'business_loan_single_facility_actives';

    protected static function newFactory(): BusinessLoanSingleFacilityActiveFactory
    {
        //return BusinessLoanSingleFacilityActiveFactory::new();
    }
}
