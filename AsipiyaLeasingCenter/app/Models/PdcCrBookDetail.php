<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PdcCrBookDetail extends Model
{
    use HasFactory;

    protected $table = 'pdc_cr_book_details';

    protected $fillable = [
        'pdc_security_id',
        'book_date',
        'reference_details'
    ];

    public function pdcSecurity()
    {
        return $this->belongsTo(PdcSecurity::class, 'pdc_security_id');
    }
}
