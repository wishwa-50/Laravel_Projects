<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\Database\factories\LoanPeriodHasProductsFactory;

class LoanPeriodHasProducts extends Model
{
    use UserActivityLogger, HasFactory, softDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['period_id','main_product_id','created_by','updated_by'];
    protected $table = 'loan_period_has_products';

    public function main_product(){
        return $this->belongsTo(MainProducts::class,'main_product_id', 'id');
    }

//    protected static function newFactory(): LoanPeriodHasProductsFactory
//    {
//        //return LoanPeriodHasProductsFactory::new();
//    }
}
