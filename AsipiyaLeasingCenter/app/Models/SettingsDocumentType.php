<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingsDocumentType extends Model
{
    protected $table = 'settings_document_types';

    protected $fillable = [
        'category',
        'type',
        'required_status',
    ];
}
