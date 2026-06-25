<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Database\factories\FinanceMainCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceMainCategory extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['main_category_type_id', 'name', 'code'];

    public function main_category_type()
    {
        return $this->belongsTo(FinanceMainCategoryType::class, 'main_category_type_id', 'id');
    }

    protected $table = 'finance_main_categorys';

    public function sub_category()
    {
        return $this->hasMany(FinanceSubCategory::class, 'main_category_id', 'id');
    }

    public static function mainCatCode()
    {
        $count = self::count();
        $code = str_pad($count + 1, 2, '0', STR_PAD_LEFT);
        return $code;
    }
}
