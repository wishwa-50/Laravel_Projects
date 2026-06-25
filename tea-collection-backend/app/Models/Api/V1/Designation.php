<?php

namespace App\Models\Api\V1;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $fillable = ['name', 'code','description'];
}
