<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanComment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'description',
        'loan_id',
        'user_id',
    ];

    public function loan()
    {
        return $this->belongsTo(CustomerLoan::class, 'loan_id', 'idcustomer_loan');
    }
}
