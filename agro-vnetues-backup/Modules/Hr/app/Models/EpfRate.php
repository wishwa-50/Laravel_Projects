<?php

namespace Modules\Hr\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Hr\Database\Factories\EpfRateFactory;

class EpfRate extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'type',
        'rate',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

}
