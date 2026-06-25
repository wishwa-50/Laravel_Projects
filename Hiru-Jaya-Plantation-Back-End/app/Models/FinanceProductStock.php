<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceProductStock extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'branch_id',
        'gl_id',
        'supplier_id',
        'product_id',
        'type_id',
        'remaining_qty',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }

    public function supplier()
    {
        return $this->belongsTo(FinanceSupplier::class, 'supplier_id');
    }

    public function product()
    {
        return $this->belongsTo(FinanceProduct::class, 'product_id');
    }
}
