<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinanceGoodsReceivedNoteHeaderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinanceGoodsReceivedNoteHeader extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'finance_goods_received_note_header';

    protected $fillable = [
        'branch_id',
        'grn_no',
        'grn_date',
        'supplier_id',
        'gl_id',
        'bill_no',
        'po_id',
        'tax_rate',
        'reference',
        'total_cost',
        'shipping_cost',
        'tax',
        'tax_gl_id',
        'shipping_gl_id',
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

    public function goods_received_note_details()
    {
        return $this->hasMany(FinanceGoodsReceivedNoteDetail::class, 'grn_id', 'id');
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

    public function po()
    {
        return $this->belongsTo(FinancePurchaseOrderHeader::class, 'po_id');
    }

    public function return_note()
    {
        return $this->hasOne(FinanceGoodsReturnNoteHeader::class, 'grn_should_return');
    }

    public function payment_details()
    {
        return $this->hasMany(FinanceSupplierPaymentDetail::class, 'grn_id', 'id');
    }

    public static function generateGrnNo()
    {
        $last_grn = self::latest()->first();
        if (!$last_grn) {
            return 'GRN-000001';
        }
        $last_grn_no = $last_grn->grn_no;
        $last_grn_number = substr($last_grn_no, 4);
        $new_grn_number = intval($last_grn_number) + 1;
        return 'GRN-' . str_pad($new_grn_number, 6, '0', STR_PAD_LEFT);
    }
}
