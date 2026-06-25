<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CashRegister extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'cash_in_hand',
        'user_id',
        'branch_id',
        'date',
        'closing_blance',
        'status',
        'cashier_id',
        'cheque_in_hand',
        'cheque_closing_balance',
    ];
    protected $table = 'cash_registers';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id','id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function cashier()
    {
        return $this->belongsTo(Cashier::class, 'cashier_id', 'id');
    }
}
