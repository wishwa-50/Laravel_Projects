<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
     protected $fillable = [
        'bank_id',
        'bank_code',
        'bank_branch_id',
        'bank_branch_code',
        'account_type',
        'account_number',
    ];

     public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

     public function bankBranch()
    {
        return $this->belongsTo(BankBranch::class, 'bank_branch_id');
    }
}
