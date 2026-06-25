<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\Pawning\Database\factories\ProductHasChargeFactory;

class ProductHasCharge extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'charge_id',
        'amount',
        'charges_type',
        'cash_register_id',
        'value_type',
    ];

    protected $table = 'product_has_charges';

    protected static function newFactory()
    {
        //return ProductHasChargeFactory::new();
    }
    /**
     * Get the user that owns the ProductHasCharge
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function charge(): BelongsTo
    {
        return $this->belongsTo(LoanChargesType::class, 'charge_id');
    }


}
