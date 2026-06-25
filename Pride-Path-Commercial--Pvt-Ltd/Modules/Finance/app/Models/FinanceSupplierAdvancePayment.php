<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinanceSupplierAdvancePaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\ChequeBookRegistry;
use Modules\Finance\app\Traits\Auditable;

class FinanceSupplierAdvancePayment extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'finance_advance_payment';

    protected $fillable = [
        'voucher_no',
        'branch_id',
        'bank_id',
        'bank_account_id',
        'supplier_id',
        'cheque_id',
        'cheque_print_name',
        'fund_transfer_to',
        'amount',
        'remaining_balance',
        'payment_method',
        'is_cash_cheque_print',
        'is_print_ac_payee',
        'is_print_voucher',
        'ref_no',
        'description',
        'created_by',
        'created_date',
        'updated_by',
        'updated_date',
        'approved_by',
        'approved_date',
        'rejected_by',
        'rejected_date',
        'deleted_by',
    ];

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function bank_account()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function supplier()
    {
        return $this->belongsTo(FinanceSupplier::class, 'supplier_id');
    }

    public function cheque()
    {
        return $this->belongsTo(ChequeBookRegistry::class, 'cheque_id');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function return()
    {
        return $this->hasOne(FinancePaymentReturn::class, 'reference_no', 'ref_no');
    }

    public static function generateVoucherNo()
    {
        $lastVoucher = self::latest()->first();
        $lastVoucherNo = $lastVoucher ? $lastVoucher->voucher_no : null;
        $voucherNo = 'AP-' . date('Y') . '-' . str_pad(($lastVoucherNo ? intval(substr($lastVoucherNo, -4)) + 1 : 1), 4, '0', STR_PAD_LEFT);
        return $voucherNo;
    }
}
