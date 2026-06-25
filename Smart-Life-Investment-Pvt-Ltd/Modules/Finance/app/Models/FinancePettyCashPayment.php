<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Database\factories\FinancePettyCashPaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\ChequeBookRegistry;
use Modules\Finance\app\Traits\Auditable;

class FinancePettyCashPayment extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'reimburse_header_id',
        'voucher_no',
        'branch_id',
        'bank_id',
        'bank_account_id',
        'gl_id',
        'cheque_id',
        'amount',
        'cheque_print_name',
        'fund_transfer_to',
        'is_cash_cheque_print',
        'is_print_ac_payee',
        'is_print_only_voucher',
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

    public function petty_cash_reimburse_header()
    {
        return $this->belongsTo(FinancePettyCashReimbursementHeader::class, 'petty_cash_reimburse_header_id');
    }

    public function gl_account()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'gl_id');
    }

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
}
