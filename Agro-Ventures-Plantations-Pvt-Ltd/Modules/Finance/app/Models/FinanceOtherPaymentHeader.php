<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinanceOtherPaymentHeaderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\ChequeBookRegistry;
use Modules\Finance\app\Traits\Auditable;

class FinanceOtherPaymentHeader extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'voucher_no',
        'from_branch_id',
        'bank_id',
        'bank_account_id',
        'cheque_id',
        'amount',
        'payment_method',
        'fund_transfer_to',
        'cheque_print_name',
        'is_cash_cheque_print',
        'is_print_ac_payee',
        'is_print_only_voucher',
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

    public function from_branch()
    {
        return $this->belongsTo(Branch::class, 'from_branch_id');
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
        return $this->hasOne(FinancePaymentReturn::class, 'ref_no', 'ref_no');
    }

    public function other_payment_details()
    {
        return $this->hasMany(FinanceOtherPaymentDetail::class, 'other_payment_header_id');
    }

    protected static function generateVoucherNo()
    {
        $last_voucher = self::latest('id')->first();
        if (!$last_voucher) {
            return 'OP-' . date('Y') . '-0001';
        }
        $last_voucher_no = $last_voucher->voucher_no;
        $last_voucher_number = substr($last_voucher_no, -4);
        $new_voucher_number = intval($last_voucher_number) + 1;
        return 'OP-' . date('Y') . '-' . str_pad($new_voucher_number, 4, '0', STR_PAD_LEFT);
    }
}
