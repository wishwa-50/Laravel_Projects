<?php

namespace Modules\Hr\app\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Hr\Database\Factories\LeaveApprovalFactory;

class LeaveApproval extends Model
{
    use HasFactory, SoftDeletes;
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'leave_application_id',
        'status',
        'status_by',
        'reason',
    ];

    public function leaveApplication()
    {
        return $this->belongsTo(LeaveApplication::class, 'leave_application_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'status_by');
    }
}
