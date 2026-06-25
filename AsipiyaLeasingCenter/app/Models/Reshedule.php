<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reshedule extends Model
{
    protected $table = 'reshedule';

    protected $fillable = [
        'loan_id',
    ];

    public function loan()
    {
        return $this->belongsTo(CustomerLoan::class, 'loan_id', 'id');
    }
}
