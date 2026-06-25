<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerDraft extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nic',
        'name',
        'created_by',
        'longitude',
        'latitude',
        'address',
        'contact_no',
        'created_date_time',
        'updated_date_time',
    ];

    protected $table = 'customer_drafts';
}
