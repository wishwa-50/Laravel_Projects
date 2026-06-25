<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\MainProductsFactory;

class MainProducts extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['main_product'];

    protected $table = 'main_products';

//    protected static function newFactory(): MainProductsFactory
//    {
        //return MainProductsFactory::new();
//    }
}
