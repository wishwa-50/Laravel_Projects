<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValuationCompany extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'contact_person_1_name',
        'contact_person_2_name',
        'contact_person_1_mobile',
        'contact_person_2_mobile',
        'address',
        'note',
    ];
}
