<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingSkipDueDateFactory;

class LeasingSkipDueDate extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_code',
        'facility_id',
        'facility_amount',
        'current_due_date',
        'next_due_date',
        'reason',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_ip',
        'updated_ip',
    ];


    protected $table = 'leasing_skip_due_dates';

    public function facility()
    {
        return $this->belongsTo(LeasingFacilityDetail::class,'facility_id');
    }

}
