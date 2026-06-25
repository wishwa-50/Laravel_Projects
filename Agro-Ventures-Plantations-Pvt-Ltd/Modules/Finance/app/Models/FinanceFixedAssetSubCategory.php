<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Database\factories\FinanceFixedAssetSubCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceFixedAssetSubCategory extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'finance_fixed_asset_sub';

    protected $fillable = [
        'name',
        'main_category',
        'created_by',
        'created_date',
        'deleted_by',
    ];

    public function fa_main_category()
    {
        return $this->belongsTo(FinanceFixedAssetMainCategory::class, 'main_category');
    }
}
