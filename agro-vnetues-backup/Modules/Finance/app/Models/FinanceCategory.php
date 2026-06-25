<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Database\factories\FinanceCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceCategory extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['sub_category_id', 'name', 'code'];

    public function sub_category()
    {
        return $this->belongsTo(FinanceSubCategory::class, 'sub_category_id', 'id');
    }

    public function notes()
    {
        return $this->hasMany(FinanceNoteGlAccount::class, 'category_id', 'id');
    }

    public static function catCode($sub_cat_id)
    {
        $subCatCode = FinanceSubCategory::find($sub_cat_id)->code;
        $count = self::where('sub_category_id', $sub_cat_id)->count();
        $code = $subCatCode . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        return $code;
    }
}
