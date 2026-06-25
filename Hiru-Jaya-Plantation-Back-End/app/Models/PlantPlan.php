<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlantPlan extends Model
{
    protected $fillable = [
        'name',
        'price_per_plant',
    ];
}
