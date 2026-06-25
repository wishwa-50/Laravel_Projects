<?php

namespace Modules\BusinessLoan\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BusinessLoanProductGlMapping extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'entry_posting_id',
        'gl_category_id',
        'gl_id',
        'is_npl',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    
}
