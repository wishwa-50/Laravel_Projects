<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\Traits\BranchFilterTrait;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\LoanChargesType;
use Modules\GroupLoan\Database\factories\GroupLoanChargesFactory;

class GroupLoanCharges extends Model
{
    use UserActivityLogger, HasFactory,BranchFilterTrait;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_code',
        'facility_id',
        'charges_type',
        'charge_amount',
        'payment_amount',
        'balance_amount',
        'payment_type',
        'cheque_no',
        'cheque_date',
        'reference_no',
        'status',
        'remark',
        'reject_remark',
        'status_by',
        'status_ip',
        'created_by',
        'updated_by',
        'receipt_no',
        'account_id',
        'bank_id',
        'cash_register_id',
    ];
    protected $table = 'group_loan_charges';
    // public function facility()
    // {
    //     return $this->belongsTo(GroupLoanFacilityDetail::class, 'loan_coe', 'facility_code');
    // }

    // public function charges()
    // {
    //     return $this->belongsTo(LoanChargesType::class, 'charges_type', 'id');
    // }

    /**
     * Get the user that owns the GroupLoanCharges
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id');
    }
    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user that owns the GroupLoanCharges
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class, 'account_id', 'id');
    }
}
