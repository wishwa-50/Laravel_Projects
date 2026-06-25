<?php

namespace Modules\Finance\app\Models;

use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceModuleGlMapping extends Model
{
    use HasFactory, UserActivityLogger, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'module',
        'type',
        'main_category_ids',
        'sub_category_ids',
        'category_ids',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'main_category_ids' => 'array',
        'sub_category_ids' => 'array',
        'category_ids' => 'array',
    ];
    
}
