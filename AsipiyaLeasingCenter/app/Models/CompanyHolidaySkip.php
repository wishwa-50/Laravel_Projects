<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyHolidaySkip extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $fillable = [
        'date',
        'reason',
        'created_by',
        'status',
    ];
}
