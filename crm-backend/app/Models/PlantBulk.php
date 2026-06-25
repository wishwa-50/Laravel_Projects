<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlantBulk extends Model
{
    protected $fillable = [
        'name_prefix',
        'count'
    ];
}
