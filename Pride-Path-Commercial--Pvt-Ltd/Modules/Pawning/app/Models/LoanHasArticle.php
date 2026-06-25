<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Admin\app\Models\PawningCategory;
use Modules\Admin\app\Models\PawningKT;
use Modules\Admin\app\Models\PawningSubCategory;
use Modules\Admin\app\Models\PawningTypes;
use Modules\Pawning\Database\factories\LoanHasArticleFactory;

class LoanHasArticle extends Model
{
    use UserActivityLogger, HasFactory;
    protected $fillable = [
        'loan_id',
        'category_id',
        'gross_Weight',
        'net_Weight',
        'actual_ct_id',
        'densimeter_ct_id',
        'max_value',
        'created_date',
        'created_user_id',
        'article_status',
        'remark',
        'sub_category_id',
    ];
    /**
     * Get all of the comments for the LoanHasArticle
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function conditions(): HasMany
    {
        return $this->hasMany(LoanArticleHasCondition::class, 'article_id');
    }
    /**
     * Get the user that owns the LoanHasArticle
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(PawningTypes::class,'type_id');
    }
    public function category(): BelongsTo
    {
        return $this->belongsTo(PawningCategory::class,'category_id');
    }
    public function sub_category(): BelongsTo
    {
        return $this->belongsTo(PawningSubCategory::class,'sub_category_id');
    }
    public function actual_ct(): BelongsTo
    {
        return $this->belongsTo(PawningKT::class,'actual_ct_id');
    }
    public function densimeter_ct(): BelongsTo
    {
        return $this->belongsTo(PawningKT::class,'densimeter_ct_id');
    }
}
