<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Database\factories\FinanceProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Modules\Finance\app\Traits\Auditable;

class FinanceProduct extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_name',
        'product_code',
        'product_type',
        'cost_amount',
        'sales_amount',
        'minimum_qty',
        'unit_type',
        'inventory_gl_id',
        'cogs_gl_id',
        'sales_gl_id',
        'tax_applicable',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $appends = ['remaining_qty', 'cost_prices'];

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }

    public function grns()
    {
        return $this->hasMany(FinanceGoodsReceivedNoteDetail::class, 'item_id');
    }

    public function fixed_assets()
    {
        return $this->hasOne(FinanceFixedAsset::class, 'item_id');
    }

    public static function generateProductCode()
    {
        $lastProduct = self::latest()->first();
        if ($lastProduct) {
            $lastProductCode = $lastProduct->product_code;
            $lastProductCodeNumber = intval(substr($lastProductCode, 1));
            $newProductCodeNumber = $lastProductCodeNumber + 1;
            $newProductCode = 'P' . str_pad($newProductCodeNumber, 5, '0', STR_PAD_LEFT);
            return $newProductCode;
        } else {
            return 'P00001';
        }
    }

    public function stocks()
    {
        return $this->hasMany(FinanceProductStock::class, 'product_id');
    }

    public function getRemainingQtyAttribute($branch_id)
    {
        $branch_id = $branch_id ?? Auth::user()->branch_id;
        return $this->stocks()->where('branch_id', $branch_id)->sum('remaining_qty');
    }

    public function getRemainingQtyBySupplier($supplier_id)
    {
        return $this->stocks()->where('supplier_id', $supplier_id)->sum('remaining_qty');
    }
    
    public function getCostPricesAttribute($branch_id = null)
    {
        $branch_id = $branch_id ?? Auth::user()->branch_id;

        return $this->stocks()
            ->where('branch_id', $branch_id)
            ->get('cost_price')
            ->toArray();
    }

    public function getCostPriceRemainingQty($cost_price, $branch_id = null)
    {
        $branch_id = $branch_id ?? Auth::user()->branch_id;
        return $this->stocks()->where([['branch_id', $branch_id], ['cost_price', $cost_price]])->sum('remaining_qty');
    }
}
