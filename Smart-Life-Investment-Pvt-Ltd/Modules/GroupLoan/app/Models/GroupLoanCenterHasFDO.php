<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\GroupLoan\Database\factories\GroupLoanCenterHasFDOFactory;

class GroupLoanCenterHasFDO extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'center_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'fdo_id',
        'fdo_status',
        'active_date',
        'inactive_date'
    ];

    protected $table = 'group_loan_center_has_f_d_os';

    public function center()
    {
        return $this->hasOne(GroupLoanCenter::class, 'id', 'center_id');
    }

    public function fdo()
    {
        return $this->belongsTo(User::class, 'fdo_id', 'id');
    }
}
