<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrDocsHasDoc extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'cr_docs_has_docs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'customer_leasing_loan_has_cr_doc_id',
        'document_type',
        'document_name',
        'document_url',
        'uploaded_by',
        'updated_by',
    ];

    /**
     * Relationship
     */
    public function crDocRecord()
    {
        return $this->belongsTo(CustomerLeasingLoanHasCrDoc::class, 'customer_leasing_loan_has_cr_doc_id');
    }
}
