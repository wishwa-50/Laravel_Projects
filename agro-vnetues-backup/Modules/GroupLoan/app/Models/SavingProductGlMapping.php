<?php

namespace Modules\GroupLoan\app\Models;

use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceEntryPostingCategory;

class SavingProductGlMapping extends Model
{
    use HasFactory, SoftDeletes, UserActivityLogger;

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

    public function product()
    {
        return $this->belongsTo(SavingProduct::class, 'product_id');
    }

    public function entry_posting()
    {
        return $this->belongsTo(FinanceEntryPostingCategory::class, 'entry_posting_id');
    }

    public function gl_category()
    {
        return $this->belongsTo(FinanceCategory::class, 'gl_category_id');
    }

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }
    
}
