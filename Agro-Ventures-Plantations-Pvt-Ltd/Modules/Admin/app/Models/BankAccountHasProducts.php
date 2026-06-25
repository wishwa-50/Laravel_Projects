<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\Database\factories\BankAccountHasProductsFactory;

class BankAccountHasProducts extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['bank_account_id','main_product_id'];
    protected $table = 'bank_account_has_products';

//    protected static function newFactory(): BankAccountHasProductsFactory
//    {
//        //return BankAccountHasProductsFactory::new();
//    }
/**
 * Get the main_product that owns the BankAccountHasProducts
 *
 * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
 */
public function main_products(): BelongsTo
{
    return $this->belongsTo(MainProducts::class, 'main_product_id');
}
}
