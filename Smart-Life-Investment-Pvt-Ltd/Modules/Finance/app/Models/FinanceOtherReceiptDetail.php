<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceOtherReceiptDetail extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'receipt_id',
        'gl_id',
        'due_amount',
        'paid_amount',
        'balance_amount',
        'description',
    ];

    public function receipt()
    {
        return $this->belongsTo(FinanceOtherReceipt::class, 'receipt_id');
    }

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }
}
