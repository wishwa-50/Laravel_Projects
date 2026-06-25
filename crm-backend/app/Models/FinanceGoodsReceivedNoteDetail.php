<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceGoodsReceivedNoteDetail extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'grn_id',
        'item_id',
        'request_qty',
        'qty',
        'unit_price',
        'available_qty',
        'discount',
        'amount',
        'tax_amount',
        'ora',
        'ula',
    ];

    public function goods_received_note_header()
    {
        return $this->belongsTo(FinanceGoodsReceivedNoteHeader::class, 'grn_id');
    }

    public function item()
    {
        return $this->belongsTo(FinanceProduct::class, 'item_id');
    }

    public function fixed_asset()
    {
        return $this->hasOne(FinanceFixedAsset::class, 'grn_item_id');
    }
}
