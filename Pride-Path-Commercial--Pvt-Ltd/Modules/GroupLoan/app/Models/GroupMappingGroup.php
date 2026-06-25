<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\GroupLoan\Database\factories\GroupMappingGroupFactory;

class GroupMappingGroup extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'group_code',
        'center_id',
        'status',
        'created_date',
        'member_count',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at'
    ];

    protected $table = 'group_mapping_groups';

    public function center()
    {
        return $this->belongsTo(GroupLoanCenter::class, 'center_id',);
    }

}
