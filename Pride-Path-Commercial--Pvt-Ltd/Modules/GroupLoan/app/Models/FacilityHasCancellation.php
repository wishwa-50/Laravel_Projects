<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class FacilityHasCancellation extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'request_remark',
        'request_user_id',
        'approved_user_id',
        'approved_remark',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function facility()
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id', 'id');
    }

    public function request_user()
    {
        return $this->belongsTo(User::class, 'request_user_id', 'id');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_user_id', 'id');
    }
}
