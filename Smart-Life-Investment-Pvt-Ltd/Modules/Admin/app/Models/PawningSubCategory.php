<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\PawningSubCategoryFactory;

class PawningSubCategory extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'pawning_category_id',
        'code',
        'name',
    ];

    protected $table = 'pawning_sub_categories';

    public function pawning_category()
    {
        return $this->belongsTo(PawningCategory::class,'pawning_category_id', 'id');
    }
//    protected static function newFactory(): PawningSubCategoryFactory
//    {
//        //return PawningSubCategoryFactory::new();
//    }
}
