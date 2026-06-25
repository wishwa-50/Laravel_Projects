<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceCustomerReceiptDetail extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    protected $table = 'finance_customer_receipt_details';

    protected $fillable = [
        'receipt_id',
        'invoice_id',
        'due_amount',
        'paid_amount',
        'balance_amount',
        'description',
    ];

    public function receipt()
    {
        return $this->belongsTo(FinanceCustomerReceipt::class, 'receipt_id');
    }

    public function invoice()
    {
        return $this->belongsTo(FinanceInvoice::class, 'invoice_id');
    }
}
