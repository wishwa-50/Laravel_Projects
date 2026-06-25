<?php

namespace Modules\PersonalLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\PersonalLoan\Database\factories\PersonalLoanDefaultWriteOffFactory;

class PersonalLoanDefaultWriteOff extends Model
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

    protected $table = 'personal_loan_default_write_offs';

    /**
     * Get the user that owns the GroupLoanDefaultWriteOff
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(PersonalLoanFacilityDetails::class, 'facility_id');
    }

    public function request_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'request_user');
    }
}
