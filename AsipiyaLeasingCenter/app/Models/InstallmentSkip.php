<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstallmentSkip extends Model
{
    protected $fillable = [
        'customer_loan_id',
        'installments_id',
        'due_skip_id',
        'old_installment_date',
        'new_installment_date',
        'old_collection_date',
        'new_collection_date',
        'old_penalty_date',
        'new_penalty_date',
    ];

    public function dueSkip()
    {
        return $this->belongsTo(DueSkip::class);
    }
}
