<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Database\factories\FinancePurchaseOrderDetailFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinancePurchaseOrderDetail extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'finance_purchase_orders_details';

    protected $fillable = [
        'purchase_order_id',
        'item_id',
        'description',
        'qty',
        'grn_blns',
        'unit_price',
        'amount',
        'tax_amount',
    ];

    public function purchase_order_header()
    {
        return $this->belongsTo(FinancePurchaseOrderHeader::class, 'purchase_order_id');
    }

    public function item()
    {
        return $this->belongsTo(FinanceProduct::class, 'item_id');
    }
}
