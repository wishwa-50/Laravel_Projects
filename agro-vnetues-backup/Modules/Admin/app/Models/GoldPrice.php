<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\GoldPriceFactory;

class GoldPrice extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['price', 'is_active'];
    protected $table = 'gold_prices';

//    protected static function newFactory(): GoldPriceFactory
//    {
        //return GoldPriceFactory::new();
//    }
}
