<?php

namespace Modules\Pawning\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Pawning\Database\factories\ProductFactory;

class Product extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'charge_status'
    ];


    protected static function newFactory()
    {
        //return ProductFactory::new();
    }

    public function periods(): HasMany
    {
        return $this->hasMany(ProductHasPeriod::class, 'product_id');
    }

    public function early_settlements(): HasMany
    {
        return $this->hasMany(ProductHasEarlySettlementFee::class, 'product_id');
    }
    public function rates(): HasMany
    {
        return $this->hasMany(ProductHasRate::class, 'product_id');
    }

    public function charges(): HasMany
    {
        return $this->hasMany(ProductHasCharge::class, 'product_id');
    }

     public function glAccounts(): HasMany
    {
        return $this->hasMany(PawningProductGLMapping::class, 'product_id', 'id');
    }
}
