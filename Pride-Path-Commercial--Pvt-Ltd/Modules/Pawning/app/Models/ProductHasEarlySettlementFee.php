<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Pawning\Database\factories\ProductHasEarlySettlementFeeFactory;

class ProductHasEarlySettlementFee extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'lower_range',
        'upper_range',
        'early_settlement_fee',
    ];

    protected static function newFactory()
    {
        //return ProductHasEarlySettlementFeeFactory::new();
    }
}
