<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Admin\Database\factories\PawningCategoryFactory;

class PawningCategory extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['pawning_type', 'code', 'name',];
    protected $table = 'pawning_categories';
    public function pawning_type()
    {
        return $this->belongsTo(PawningTypes::class,'pawning_type', 'id');
    }
//    public function sub_category(): HasMany
//    {
//        return $this->hasMany(PawnigSubCategory::class, 'pawnig_category_id');
//    }

//    protected static function newFactory(): PawningCategoryFactory
//    {
//        //return PawningCategoryFactory::new();
//    }
}
