<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PdcChequeDetail extends Model
{
    use HasFactory;

    protected $table = 'pdc_cheque_details';

    protected $fillable = [
        'pdc_security_id',
        'cheque_status',
        'bank_id',
        'cheque_date',
        'cheque_no',
        'ownership',
        'reference_details'
    ];

    public function pdcSecurity()
    {
        return $this->belongsTo(PdcSecurity::class, 'pdc_security_id');
    }
}
