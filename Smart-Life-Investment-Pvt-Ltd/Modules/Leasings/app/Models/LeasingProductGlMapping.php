<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Leasings\Database\factories\LeasingProductGlMappingFactory;

class LeasingProductGlMapping extends Model
{
    use UserActivityLogger, HasFactory;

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
