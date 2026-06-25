<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtraCharger extends Model
{
    protected $table = 'extra_charger';

    protected $primaryKey = 'id_extra_charger';

    protected $fillable = [
        'branch_id',
        'loan_id',
        'amount',
        'balance',
    ];

    public function loan()
    {
        return $this->belongsTo(CustomerLoan::class, 'loan_id', 'id');
    }
}
