<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Traits\Auditable;

class FinanceCustomerReceipt extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    protected $table = 'finance_customer_receipts';

    protected $fillable = [
        'branch_id',
        'receipt_no',
        'date',
        'customer_id',
        'payment_method',
        'bank_id',
        'bank_account_id',
        'outstanding_amount',
        'invoice_paid_amount',
        'paid_amount',
        'balance_amount',
        'other_charges_amount',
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

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function details()
    {
        return $this->hasMany(FinanceCustomerReceiptDetail::class, 'receipt_id');
    }

    public function other_charges()
    {
        return $this->hasMany(FinanceCutomerReceiptOtherChargeDetail::class, 'receipt_id');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public static function generateReceiptNo()
    {
        $last_receipt = self::latest()->first();
        if (!$last_receipt) {
            return 'RCT-000001';
        }
        $last_receipt_no = $last_receipt->receipt_no;
        $last_receipt_number = substr($last_receipt_no, 4);
        $new_receipt_number = intval($last_receipt_number) + 1;
        return 'RCT-' . str_pad($new_receipt_number, 6, '0', STR_PAD_LEFT);
    }
}
