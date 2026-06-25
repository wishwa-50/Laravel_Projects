<?php

namespace Modules\GroupLoan\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\Traits\BranchFilterTrait;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransactionSummery extends Model
{
    use UserActivityLogger, HasFactory, BranchFilterTrait;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'facility_code',
        'facility_id',
        'amount',
        'capital',
        'interest',
        'debit',
        'credit',
        'default_amount',
        'compulsory_saving',
        'receipt_no',
        'receipt_no_id',
        'payment_type',
        'transaction_category',
        'cheque_no',
        'balance',
        'status',
        'remark',
        'date',
        'installment_status',
        'default_balance',
        'interest_balance',
        'capital_balance',
        'compulsory_saving_balance',
        'ref_no',
        'status_by',
        'created_by',
        'updated_by',
        'created_ip',
        'updated_ip',
        'line_default_balance',
        'line_compulsory_saving_balance',
        'line_interest_balance',
        'line_capital_balance',
    ];
    protected $table = 'payment_transaction_summaries';

    /**
     * Get the user that owns the PaymentTransactionSummery
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */

    public function facility(): BelongsTo
    {
        return $this->belongsTo(GroupLoanFacilityDetail::class, 'facility_id');
    }

    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Get the user that owns the PaymentTransactionSummery
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(GroupLoanPayment::class, 'receipt_no_id');
    }
}
