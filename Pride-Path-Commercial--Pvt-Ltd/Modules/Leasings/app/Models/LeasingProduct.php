<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeasingProduct extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_name',
        'created_by',
        'updated_by',
        'deleted_by',
        'status',
    ];
    protected $table = 'leasing_products';

    public function periods()
    {
        return $this->hasMany(LeasingProductHasPeriod::class, 'product_id', 'id');
    }

    public function charges()
    {
        return $this->hasMany(LeasingProductHasCharges::class, 'product_id');
    }

    public function glAccounts(): HasMany
    {
        return $this->hasMany(LeasingProductGlMapping::class, 'product_id', 'id');
    }
}
