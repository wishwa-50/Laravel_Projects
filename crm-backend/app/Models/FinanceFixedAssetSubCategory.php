<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceFixedAssetSubCategory extends Model
{
    use HasFactory, SoftDeletes;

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
