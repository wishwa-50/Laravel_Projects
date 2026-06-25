<?php

namespace Modules\BusinessLoan\app\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\BusinessLoan\Database\factories\BusinessLoanFacilityWriteOffFactory;

class BusinessLoanFacilityWriteOff extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'total_default',
        'total_areas_amount',
        'write_off_amount',
        'interest_balance',
        'capital_balance',
        'over_payment',
        'status',
        'date',
        'request_user',
        'approved_user',
        'reject_user',
        'request_remark',
        'approved_remark',
        'reject_reason',
        'request_ip',
        'approved_ip',
        'reject_ip',
        'request_date',
        'approved_date',
        'reject_date',
        'write_off_attachment',


    ];

    protected $table = 'business_loan_facility_write_offs';


    public function facility(): BelongsTo
    {
        return $this->belongsTo(BusinessLoanFacilityDetails::class, 'facility_id');
    }

    public function request_user_for_search(): BelongsTo
    {
        return $this->belongsTo(User::class, 'request_user');
    }

    public function approved_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_user');
    }

    public function reject_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reject_user');
    }

}
