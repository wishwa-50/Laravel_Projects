<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\TodayGoldPriceFactory;

class TodayGoldPrice extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['price', 'is_active'];
    protected $table = 'today_gold_prices';

//    protected static function newFactory(): TodayGoldPriceFactory
//    {
//        //return TodayGoldPriceFactory::new();
//    }
}
