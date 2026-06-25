<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceSubCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'finance_sub_categorys';

    protected $fillable = [
        'main_category_id',
        'name',
        'code'
    ];

    public function main_category()
    {
        return $this->belongsTo(FinanceMainCategory::class, 'main_category_id', 'id');
    }

    public function category()
    {
        return $this->hasMany(FinanceCategory::class, 'sub_category_id', 'id');
    }

    public static function subCatCode($main_cat_id)
    {
        $mainCatCode = FinanceMainCategory::find($main_cat_id)->code;
        $count = self::where('main_category_id', $main_cat_id)->count();
        $code = $mainCatCode . str_pad($count + 1, 2, '0', STR_PAD_LEFT);
        return $code;
    }
}
