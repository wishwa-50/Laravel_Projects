<?php

namespace Modules\Finance\app\Models;

use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinanceScheduledPayment extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'from_branch_id',
        'supplier_id',
        'payment_amount',
        'status',
        'frequency',
        'start_date',
        'payment_date',
        'expiry_date',
        'is_variable',
        'description',
        'created_by',
        'updated_by',
        'approve_status',
        'approve_comment',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'deleted_by',
    ];

    public function from_branch()
    {
        return $this->belongsTo(Branch::class, 'from_branch_id');
    }

    public function supplier()
    {
        return $this->belongsTo(FinanceSupplier::class, 'supplier_id');
    }

    public function details()
    {
        return $this->hasMany(FinanceScheduledPaymentDetail::class, 'scheduled_payment_id');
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
