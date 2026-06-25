<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sub_category_id',
        'name',
        'code'
    ];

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
