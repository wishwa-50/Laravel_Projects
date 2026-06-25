<?php

namespace Modules\Pawning\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Pawning\Database\factories\PawningLoanChargesFactory;

class PawningLoanCharges extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'charge_id',
        'charges_type',
        'amount',
        'status',
        'cash_register_id',
        'payment_type',
        'created_by'
    ];
    
}
