<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldStructureActivity extends Model
{
    use HasFactory;

    protected $table = 'field_structure_activities';

    protected $fillable = [
        'user_id',
        'user_name',
        'branch_id',
        'action',
        'entity_type',
        'entity_id',
        'entity_name',
        'details',
        'ip_address',
    ];

    protected $casts = [
        'details' => 'array',
    ];
}
