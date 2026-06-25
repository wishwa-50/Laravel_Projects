<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Villages;
use Modules\Customer\app\Models\Customer;

class GroupLoanCenter extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'center_name',
        'center_code',
        'contact_no',
        'center_time',
        'center_day',
        'lan',
        'long',
        'village_id',
        'created_date',
        'fdo_id',
        'leader_id',
        'branch_id',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
protected $table = 'group_loan_centers';
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function village()
    {
        return $this->belongsTo(Villages::class, 'village_id', 'id');
    }

    public function has_fdo()
    {
        return $this->hasMany(GroupLoanCenterHasFDO::class, 'center_id', 'id');
    }

    public function leader()
    {
        return $this->belongsTo(Customer::class, 'leader_id', 'id');
    }

    /**
     * Get the user that owns the GroupLoanCenter
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function fdo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'fdo_id', 'id');
    }
}
