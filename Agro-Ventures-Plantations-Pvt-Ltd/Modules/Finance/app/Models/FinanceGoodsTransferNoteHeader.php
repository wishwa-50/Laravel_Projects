<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinanceGoodsTransferNoteHeaderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceGoodsTransferNoteDetail;
use Modules\Finance\app\Traits\Auditable;

class FinanceGoodsTransferNoteHeader extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'finance_goods_transfer_note_header';

    protected $fillable = [
        'from_branch_id',
        'to_branch_id',
        'supplier_id',
        'total_qty',
        'total_amount',
        'created_by',
        'created_date',
        'updated_by',
        'updated_date',
        'approve_status',
        'approve_comment',
        'approved_by',
        'approved_date',
        'rejected_by',
        'rejected_date',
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

    public function supplier()
    {
        return $this->belongsTo(Branch::class, 'supplier_id');
    }

    public function goods_transfer_note_details()
    {
        return $this->hasMany(FinanceGoodsTransferNoteDetail::class, 'gtn_id', 'id');
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleted_by()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }
}
