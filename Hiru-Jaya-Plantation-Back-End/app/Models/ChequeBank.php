<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\ChequeBankFactory;

class ChequeBank extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'branch_id',
        'cashier_id',
        'cheque_in_hand',
        'cheque_bank',
        'banked_time',
        'ref_no',
        'cash_register_id',
    ];

    public function branch(){
        return $this->belongsTo(Branch::class , 'branch_id');
    }

    public function cashier(){
        return $this->belongsTo(Cashier::class , 'cashier_id');
    }

    public function cash_register(){
        return $this->belongsTo(CashRegister::class , 'cash_register_id');
    }

}
