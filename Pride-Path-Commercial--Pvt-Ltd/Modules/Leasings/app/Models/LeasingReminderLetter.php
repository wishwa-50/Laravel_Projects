<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingReminderLetterFactory;

class LeasingReminderLetter extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'letter_type',
        'issued_by',
        'issue_date',
        'ip',
        'last_pay_date',
        'status',
    ];

    protected static function newFactory(): LeasingReminderLetterFactory
    {
        //return LeasingReminderLetterFactory::new();
    }


    public function facility()
    {
        return $this->belongsTo(LeasingFacilityDetail::class, 'facility_id');
    }
}
