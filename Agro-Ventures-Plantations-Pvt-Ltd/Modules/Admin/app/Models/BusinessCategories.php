<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\BusinessCategoriesFactory;

class BusinessCategories extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['category','created_by','updated_by','deleted_by'];
    protected $table = 'business_categories';

    public function sub_categories(){
        return $this->hasMany(BusinessSubCategories::class, 'category', 'id');
    }

//    protected static function newFactory(): BusinessCategoriesFactory
//    {
//        //return BusinessCategoriesFactory::new();
//    }
}
