<?php

namespace Modules\Admin\app\Models;
use App\Models\Traits\UserActivityLogger;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\Database\factories\ChargesTypeAllocateAmountFactory;
use Modules\Pawning\app\Models\Product;

class ChargesTypeAllocateAmount extends Model
{
    use UserActivityLogger, HasFactory, softDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];
    protected $table = 'charges_type_allocate_amounts';
    protected static function newFactory(): ChargesTypeAllocateAmountFactory
    {
        //return ChargesTypeAllocateAmountFactory::new();
    }

    public function product(){
        return $this->belongsTo(MainProducts::class, 'product','id');
    }

    public function charges_type(){
        return $this->belongsTo(LoanChargesType::class, 'charges_type','id');
    }
}
