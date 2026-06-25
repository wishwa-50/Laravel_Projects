<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Database\factories\FinanceGoodsTransferNoteDetailFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceGoodsTransferNoteDetail extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'gtn_id',
        'item_id',
        'available_qty',
        'qty',
        'unit_price',
        'amount',
        'serial_no',
    ];

    public function goods_transfer_note_header()
    {
        return $this->belongsTo(FinanceGoodsTransferNoteHeader::class, 'gtn_id');
    }

    public function item()
    {
        return $this->belongsTo(FinanceProduct::class, 'item_id');
    }
}
