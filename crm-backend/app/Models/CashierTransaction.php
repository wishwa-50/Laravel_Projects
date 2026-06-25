<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CashierTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'branch_id',
        'cashier_id',
        'cash_register_id',
        'user_id',
        'amount',
        'type',
        'description',
        'account_id',
        'gl_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'date',
        'ref_no',
    ];
    protected $table='cashier_transactions';

    public function cashier()
    {
        return $this->belongsTo(Cashier::class, 'cashier_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function account()
    {
        return $this->belongsTo(BankAccount::class, 'account_id', 'id');
    }
}
