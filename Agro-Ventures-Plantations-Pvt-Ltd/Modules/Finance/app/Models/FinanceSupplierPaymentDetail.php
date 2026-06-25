<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceSupplierPaymentDetail extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    protected $table = 'finance_supplier_payment_details';

    protected $fillable = [
        'payment_id',
        'grn_id',
        'due_amount',
        'paid_amount',
        'balance_amount',
        'description',
    ];

    public function payment()
    {
        return $this->belongsTo(FinanceSupplierPayment::class, 'payment_id', 'id');
    }

    public function grn()
    {
        return $this->belongsTo(FinanceGoodsReceivedNoteHeader::class, 'grn_id', 'id');
    }
}
