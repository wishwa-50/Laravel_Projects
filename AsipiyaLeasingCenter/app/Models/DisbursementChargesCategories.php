<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisbursementChargesCategories extends Model
{
    protected $table = 'disbursement_charges_categories';
    
    protected $fillable = [
        'code',
        'account_name',
        'charge_category',
    ];
}
