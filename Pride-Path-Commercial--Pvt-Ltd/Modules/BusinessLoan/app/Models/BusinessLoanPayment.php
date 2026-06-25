<?php

namespace Modules\BusinessLoan\app\Models; use App\Models\Traits\UserActivityLogger;

use App\Models\Traits\BranchFilterTrait;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\app\Models\CashRegister;
use Modules\BusinessLoan\Database\factories\BusinessLoanPaymentFactory;

class BusinessLoanPayment extends Model
{
    use UserActivityLogger, HasFactory,BranchFilterTrait;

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
        'cash_register_id',
    ];

    protected $table = 'business_loan_payments';
    public function facility(): BelongsTo
    {
        return $this->belongsTo(BusinessLoanFacilityDetails::class, 'facility_id',);
    }
  public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function cashRegister(): BelongsTo
    {
        return $this->belongsTo(CashRegister::class, 'cash_register_id');
    }
}
