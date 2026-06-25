<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinanceBranchToBranchGlAccountFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinanceBranchToBranchGlAccount extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'from_branch_id',
        'to_branch_id',
        'gl_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function from_branch()
    {
        return $this->belongsTo(Branch::class, 'from_branch_id');
    }

    public function to_branch()
    {
        return $this->belongsTo(Branch::class, 'to_branch_id');
    }

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }

    public function created_user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
