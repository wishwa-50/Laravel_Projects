<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PdcSecurity extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pdc_security';

    /**
     * The attributes that are mass assignable.
     * 
     * @var array
     */
    protected $fillable = [
        'customer_leasing_loan_id',
        'pdc_security_type'
    ];

    /**
     * Relationship with CustomerLeasing
     */
    public function leasingLoan()
    {
        return $this->belongsTo(CustomerLeasing::class, 'customer_leasing_loan_id');
    }

    /**
     * Relationship with Cheque Details
     */
    public function chequeDetails()
    {
        return $this->hasMany(PdcChequeDetail::class, 'pdc_security_id');
    }

    /**
     * Relationship with CR Book Details
     */
    public function crBookDetails()
    {
        return $this->hasMany(PdcCrBookDetail::class, 'pdc_security_id');
    }

    /**
     * Relationship with Deed Details
     */
    public function deedDetails()
    {
        return $this->hasMany(PdcDeedDetail::class, 'pdc_security_id');
    }
}
