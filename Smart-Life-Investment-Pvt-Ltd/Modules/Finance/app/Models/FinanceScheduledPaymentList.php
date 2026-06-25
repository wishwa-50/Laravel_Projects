<?php

namespace Modules\Finance\app\Models;

use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\ChequeBookRegistry;
use Modules\Finance\app\Traits\Auditable;

class FinanceScheduledPaymentList extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'scheduled_payment_id',
        'voucher_no',
        'payment_amount',
        'paid_amount',
        'scheduled_date',
        'payment_date',
        'payment_status',
        'payment_method',
        'credit_gl_id',
        'bank_id',
        'bank_account_id',
        'cheque_id',
        'fund_transfer_to',
        'cheque_print_name',
        'is_cash_cheque_print',
        'is_print_ac_payee',
        'is_print_only_voucher',
        'is_print_voucher',
        'ref_no',
        'description',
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

    public function scheduled_payment()
    {
        return $this->belongsTo(FinanceScheduledPayment::class, 'scheduled_payment_id');
    }

    public function credit_gl()
    {
        return $this->belongsTo(FinanceChartOfAccount::class, 'credit_gl_id');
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
        return $this->hasMany(FinanceScheduledPaymentListDetail::class, 'scheduled_payment_list_id');
    }
    
}
