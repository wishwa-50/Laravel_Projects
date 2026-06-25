<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FacilityApproval extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'approved_user_id',
        'ip',
        'date_time',
        'comment',
        'approved_status'
    ];

    protected $table = 'facility_approvals';

    // public function getApprovedStatusAttribute($value)
    // {
    //     switch ($value) {
    //         case 'pm-approve':
    //             return 'head-office-approve';
    //         case 'hoo-approve':
    //             return 'final-approve';
    //         default:
    //             return $value;
    //     }
    // }

    public function facility_detail()
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id', 'id');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class,'approved_user_id','id');
    }
}
