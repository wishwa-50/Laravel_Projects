<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\GroupLoan\Database\factories\GroupLoanFacilitySingleFacilityActiveFactory;

class GroupLoanFacilitySingleFacilityActive extends Model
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

    protected $table = 'group_loan_facility_single_facility_actives';

    protected static function newFactory(): GroupLoanFacilitySingleFacilityActiveFactory
    {
        //return GroupLoanFacilitySingleFacilityActiveFactory::new();
    }
}
