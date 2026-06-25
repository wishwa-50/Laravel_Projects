<?php

namespace Modules\BusinessLoan\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\BusinessLoan\Database\factories\BusinessLoanAgreementFactory;

class BusinessLoanAgreement extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];
    
    protected static function newFactory(): BusinessLoanAgreementFactory
    {
        //return BusinessLoanAgreementFactory::new();
    }
}
