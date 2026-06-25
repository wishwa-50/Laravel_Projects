<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Pawning\Database\factories\ProductHasRateFactory;

class ProductHasRate extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'days_from',
        'days_to',
        'rate',
        'is_bulk',
    ];

    protected static function newFactory()
    {
        //return ProductHasRateFactory::new();
    }
}
