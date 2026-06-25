<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PdcDeedDetail extends Model
{
    use HasFactory;

    protected $table = 'pdc_deed_details';

    protected $fillable = [
        'pdc_security_id',
        'reference_details'
    ];

    public function pdcSecurity()
    {
        return $this->belongsTo(PdcSecurity::class, 'pdc_security_id');
    }
}
