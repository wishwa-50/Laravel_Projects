<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerSavingAccount extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'account_no',
        'open_date',
        'balance',
        'interest_rate',
        'interest_type',
        'account_status',
        'created_by',
        'customer_id',
    ];

    protected $casts = [
        'open_date' => 'date',
        'balance'   => 'decimal:2',
        'interest_rate' => 'decimal:2',
    ];

    public function logs()
    {
        return $this->hasMany(SavingAccountLog::class, 'customer_saving_account_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
