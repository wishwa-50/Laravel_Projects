<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceGoodsReturnNoteDetail extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'grn_id',
        'item_id',
        'qty',
        'received_qty',
        'amount',
        'tax_amount',
        'serial_no',
        'reason_id',
    ];

    public function goods_return_note_header()
    {
        return $this->belongsTo(FinanceGoodsReturnNoteHeader::class, 'grn_id');
    }

    public function item()
    {
        return $this->belongsTo(FinanceProduct::class, 'item_id');
    }
}
