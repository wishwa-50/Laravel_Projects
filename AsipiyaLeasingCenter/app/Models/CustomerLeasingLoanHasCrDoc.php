<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerLeasingLoanHasCrDoc extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'customer_leasing_loan_has_cr_docs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'customer_leasing_loan_id',
    ];

    /**
     * Relationship
     */
    public function docs()
    {
        return $this->hasMany(CrDocsHasDoc::class, 'customer_leasing_loan_has_cr_doc_id');
    }

    /**
     * Relationship
     */
    public function leasingLoan()
    {
        return $this->belongsTo(CustomerLeasing::class, 'customer_leasing_loan_id');
    }
}
