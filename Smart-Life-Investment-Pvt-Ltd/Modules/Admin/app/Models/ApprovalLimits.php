<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\ApprovalLimitsFactory;
use Spatie\Permission\Models\Role;

class ApprovalLimits extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['role_id', 'approve_limit','created_at'];

    public function role()
    {
        return $this->hasOne(Role::class, 'id','role_id');
    }
}
