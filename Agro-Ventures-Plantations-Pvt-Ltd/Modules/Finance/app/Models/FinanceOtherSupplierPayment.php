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
use Modules\Admin\app\Models\ChequeBookRegistry;
use Modules\Finance\app\Traits\Auditable;

class FinanceOtherSupplierPayment extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'voucher_no',
        'from_branch_id',
        'supplier_id',
        'payment_date',
        'payment_method',
        'bank_id',
        'bank_account_id',
        'cheque_id',
        'amount',
        'fund_transfer_to',
        'cheque_print_name',
        'is_cash_cheque_print',
        'is_print_ac_payee',
        'is_print_only_voucher',
        'is_print_voucher',
        'credit_gl_id',
        'description',
        'ref_no',
        'approve_status',
        'approve_comment',
        'created_by',
        'updated_by',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'deleted_by',
    ];

    public function from_branch()
    {
        return $this->belongsTo(Branch::class, 'from_branch_id');
    }

    public function supplier()
    {
        return $this->belongsTo(FinanceSupplier::class, 'supplier_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function bank_account()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function cheque()
    {
        return $this->belongsTo(ChequeBookRegistry::class, 'cheque_id');
    }

    public function credit_gl()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'credit_gl_id');
    }

    public function approved_user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejected_user()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function details()
    {
        return $this->hasMany(FinanceOtherSupplierPaymentDetail::class, 'other_supplier_payment_id');
    }

    public static function generateVoucherNo()
    {
        $last_voucher = self::latest('id')->first();
        if (!$last_voucher) {
            return 'OS-' . date('Y') . '-0001';
        }
        $last_voucher_no = $last_voucher->voucher_no;
        $last_voucher_number = substr($last_voucher_no, -4);
        $new_voucher_number = intval($last_voucher_number) + 1;
        return 'OS-' . date('Y') . '-' . str_pad($new_voucher_number, 4, '0', STR_PAD_LEFT);
    }
    
}
