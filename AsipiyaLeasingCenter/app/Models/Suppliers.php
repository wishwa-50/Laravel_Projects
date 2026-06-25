<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Suppliers extends Model
{
    /** @use HasFactory<\Database\Factories\SuppliersFactory> */
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'nic',
        'name',
        'created_by',
        'longitude',
        'latitude',
        'address',
        'contact_no',
        'occupation',
        'income',
        'name_in_cheque',
    ];

    protected $table = 'suppliers';
}
