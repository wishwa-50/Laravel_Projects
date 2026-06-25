<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeasingChequeDefineItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'leasing_cheque_define_items';

    protected $fillable = [
        'leasing_cheque_define_id',
        'payee_name',
        'nic_br_no',
        'instructions',
        'payment_amount',
        'bank_name',
        'branch_name',
        'account_number',
    ];

    public function chequeDefine()
    {
        return $this->belongsTo(LeasingChequeDefine::class, 'leasing_cheque_define_id');
    }
}
