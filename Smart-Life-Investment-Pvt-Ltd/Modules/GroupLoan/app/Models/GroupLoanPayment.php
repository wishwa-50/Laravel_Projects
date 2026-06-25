<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\BranchFilterTrait;

use App\Models\Traits\UserActivityLogger;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\CashRegister;


class GroupLoanPayment extends Model
{
    use UserActivityLogger, HasFactory, BranchFilterTrait;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_id',
        'paid_amount',
        'transaction_category',
        'remark',
        'status',
        'payment_type',
        'cheque_no',
        'cheque_date',
        'bank_id',
        'deposit_bank_id',
        'deposit_date',
        'cash_in_hand_bank_id',
        'recipt_no',
        'reference_no',
        'created_by',
        'updated_by',
        'deleted_by',
        'status_ip',
        'created_ip',
        'updated_ip',
        'data_source',
        'sync_status',
        'account_id',
        'cash_register_id',
    ];
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'group_loan_payments';

    /**
     * Get the user that owns the GroupLoanPayment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id',);
    }

    /**
     * Get the user that owns the GroupLoanPayment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class, 'account_id');
    }

    public function cashRegister(): BelongsTo
    {
        return $this->belongsTo(CashRegister::class, 'cash_register_id');
    }
}
