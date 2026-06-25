<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanOtherCharges extends Model
{
    use SoftDeletes;

    protected $table = 'loan_other_charges';

    protected $fillable = [
        'customer_loan_id',
        'type',
        'description',
        'deducton_type',
        'amount',
        'date_time',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function customerLoan()
    {
        return $this->belongsTo(CustomerLoan::class);
    }
}
