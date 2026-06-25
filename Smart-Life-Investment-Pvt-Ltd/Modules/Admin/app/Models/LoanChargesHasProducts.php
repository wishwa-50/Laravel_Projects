<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Admin\Database\factories\LoanChargesHasProductsFactory;

class LoanChargesHasProducts extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'loan_charges_has_products';
    protected $fillable = [];

    public function main_product(){
        return $this->belongsTo(MainProducts::class,'main_product_id', 'id');
    }

    public function charges_type(){
        return $this->belongsTo(LoanChargesType::class,'main_product_id', 'id');
    }
}
