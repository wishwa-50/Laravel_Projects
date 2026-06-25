<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinancePurchaseOrderHeader extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */

    protected $table = 'finance_purchase_orders_header';

    protected $fillable = [
        'branch_id',
        'po_no',
        'po_date',
        'supplier_id',
        'gl_id',
        'delivery_address',
        'delivery_date',
        'terms_of_payment_id',
        'currency',
        'shipping_method_id',
        'tax_rate',
        'total_cost',
        'shipping_cost',
        'shipping_cost_blns',
        'tax',
        'total_qty',
        'total_amount',
        'ref_no',
        'created_by',
        'created_date',
        'updated_by',
        'updated_date',
        'approve_status',
        'approved_by',
        'approved_date',
        'rejected_by',
        'rejected_date',
        'deleted_by',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function supplier()
    {
        return $this->belongsTo(FinanceSupplier::class, 'supplier_id');
    }

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }

    public function purchase_order_detail()
    {
        return $this->hasMany(FinancePurchaseOrderDetail::class, 'purchase_order_id', 'id');
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleted_by()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public static function poNumberGenerate()
    {
        $po_count = self::count();
        $po_no = 'PO-' . str_pad($po_count + 1, 6, '0', STR_PAD_LEFT);
        return $po_no;
    }

    public function grns()
    {
        return $this->hasMany(FinanceGoodsReceivedNoteHeader::class, 'po_id');
    }
}
