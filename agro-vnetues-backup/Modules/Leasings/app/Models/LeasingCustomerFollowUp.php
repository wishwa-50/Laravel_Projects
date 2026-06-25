<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Leasings\Database\factories\LeasingCustomerFollowUpFactory;

class LeasingCustomerFollowUp extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'reminder_date',
        'comment',
        'created_by',
        'updated_by',
        'next_follw_date',
    ];
    protected $table = 'leasing_customer_follow_ups';

    /**
     * Get the user that owns the LeasingCustomerFollowUp
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user that owns the LeasingCustomerFollowUp
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(LeasingFacilityDetail::class, 'facility_id', 'id');
    }
}
