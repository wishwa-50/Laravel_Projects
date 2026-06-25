<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerLeasing extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'customer_leasing';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'customer_leasing_loan_no',
        'customer_id',
        'introducer_id',
        'leasing_loan_code',
        'status',
        'current_progress_data',
        'branch'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'current_progress_data' => 'array',
    ];

    /**
     * Get the customer associated with the leasing loan.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Get the introducer associated with the leasing loan.
     */
    public function introducer()
    {
        return $this->belongsTo(Introducers::class, 'introducer_id');
    }

    public function vehicle()
    {
        return $this->hasOne(LeasingVehicle::class, 'customer_leasing_id');
    }

    public function loan()
    {
        return $this->hasOne(LeasingLoan::class, 'customer_leasing_id');
    }

    public function guarantors()
    {
        return $this->hasMany(LeasingGuarantor::class, 'customer_leasing_id');
    }

    public function pdcSecurity()
    {
        return $this->hasOne(PdcSecurity::class, 'customer_leasing_loan_id');
    }

    public function chequeDefine()
    {
        return $this->hasOne(LeasingChequeDefine::class, 'customer_leasing_id');
    }

    public function crDocs()
    {
        return $this->hasOne(CustomerLeasingLoanHasCrDoc::class, 'customer_leasing_loan_id');
    }
}
