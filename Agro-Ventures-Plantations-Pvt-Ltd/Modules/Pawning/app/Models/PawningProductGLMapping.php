<?php

namespace Modules\Pawning\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Pawning\Database\factories\PawningProductGLMappingFactory;

class PawningProductGLMapping extends Model
{
    use SoftDeletes;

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
