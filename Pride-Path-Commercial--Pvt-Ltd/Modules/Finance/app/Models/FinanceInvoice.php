<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinanceInvoice extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    protected $table = 'finance_invoices';

    protected $fillable = [
        'branch_id',
        'invoice_no',
        'invoice_date',
        'due_date',
        'customer_id',
        'total_fee',
        'tax',
        'shipping_fee',
        'total_qty',
        'total_amount',
        'description',
        'tax_gl_id',
        'shipping_gl_id',
        'description',
        'ref_no',
        'created_by',
        'updated_by',
        'deleted_by',
        'approve_status',
        'approve_comment',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function customer()
    {
        return $this->belongsTo(FinanceCustomer::class, 'customer_id');
    }

    public function details()
    {
        return $this->hasMany(FinanceInvoiceDetail::class, 'invoice_id');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public static function generateInvoiceNumber()
    {
        $lastInvoice = FinanceInvoice::orderBy('id', 'desc')->first();
        $lastInvoiceNumber = $lastInvoice ? $lastInvoice->invoice_no : 'INV-000000';
        $lastInvoiceNumber = str_replace('INV-', '', $lastInvoiceNumber);
        $lastInvoiceNumber = intval($lastInvoiceNumber) + 1;
        return 'INV-' . str_pad($lastInvoiceNumber, 6, '0', STR_PAD_LEFT);
    }
}
