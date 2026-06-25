<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Database\factories\FinanceStockAdjustInDetailFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceStockAdjustInDetail extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'stock_adjust_in_id',
        'item_id',
        'qty',
        'amount',
        'serial_no',
    ];

    public function stock_adjust_in_header()
    {
        return $this->belongsTo(FinanceStockAdjustInHeader::class, 'stock_adjust_in_id');
    }

    public function item()
    {
        return $this->belongsTo(FinanceProduct::class, 'item_id');
    }
}
