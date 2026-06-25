<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceEntryPostingCategory extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'main_category_id',
        'sub_category_id',
        'category_id',
        'is_npl',
        'use_products',
    ];

    public function main_category()
    {
        return $this->belongsTo(FinanceMainCategory::class, 'main_category_id');
    }

    public function sub_category()
    {
        return $this->belongsTo(FinanceSubCategory::class, 'sub_category_id');
    }

    public function category()
    {
        return $this->belongsTo(FinanceCategory::class, 'category_id');
    }
}
