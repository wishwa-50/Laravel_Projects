<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleYards extends Model
{
    /** @use HasFactory<\Database\Factories\VehicleYardsFactory> */
    use HasFactory;

    protected $fillable = [
        'yard_name',
        'address',
        'province',
        'district',
        'dsd',
        'yard_contact_no',
        'contact_person',
        'mobile_no',
        'status',
    ];
}
