<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\GroupLoan\Database\factories\GroupLoanFacilityWriteOffFactory;

class GroupLoanFacilityWriteOff extends Model
{
    use UserActivityLogger, HasFactory;

    protected $table = 'group_loan_facility_write_offs';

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
        'request_remark',
        'approved_remark',
        'request_ip',
        'approved_ip',
        'write_off_attachment',
    ];

    public function facility(): BelongsTo
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id');
    }

    public function request_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'request_user');
    }

    public function approved_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_user');
    }
}
