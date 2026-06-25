<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Database\factories\FinanceProductStockHistoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceProductStockHistory extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_stock_id',
        'branch_id',
        'gl_id',
        'supplier_id',
        'product_id',
        'type',
        'type_id',
        'qty',
        'remaining_qty',
        'update_by',
    ];

    public function product_stock()
    {
        return $this->belongsTo(FinanceProductStock::class, 'product_stock_id');
    }
}
