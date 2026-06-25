<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeasingChequeDefine extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'leasing_cheque_defines';

    protected $fillable = [
        'customer_leasing_id',
        'title',
        'total_amount',
        'balance_amount',
    ];

    public function customerLeasing()
    {
        return $this->belongsTo(CustomerLeasing::class, 'customer_leasing_id');
    }

    public function items()
    {
        return $this->hasMany(LeasingChequeDefineItem::class, 'leasing_cheque_define_id');
    }
}
