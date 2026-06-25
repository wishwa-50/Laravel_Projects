<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\GroupLoan\Database\factories\GroupLoanDefaultWriteOffFactory;

class GroupLoanDefaultWriteOff extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'total_default',
        'write_off_amount',
        'status',
        'total_areas_amount',
        'date',
        'summery_id',
        'request_user',
        'approved_user',
        'request_remark',
        'approved_remark',
        'request_ip',
        'approved_ip',
    ];

    protected $table = 'group_loan_default_write_offs';

    /**
     * Get the user that owns the GroupLoanDefaultWriteOff
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id');
    }

    public function request_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'request_user');
    }
}
