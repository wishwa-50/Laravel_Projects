<?php

namespace Modules\Finance\app\Models;

use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinanceScheduledPaymentDetail extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'scheduled_payment_id',
        'to_branch_id',
        'debit_gl_id',
        'amount',
        'reference',
    ];

    public function scheduled_payment()
    {
        return $this->belongsTo(FinanceScheduledPayment::class, 'scheduled_payment_id');
    }

    public function to_branch()
    {
        return $this->belongsTo(Branch::class, 'to_branch_id');
    }

    public function debit_gl()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'debit_gl_id');
    }

}
