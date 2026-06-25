<?php

namespace Modules\Leasings\app\Models;
use App\Models\Traits\UserActivityLogger;

use App\Models\Traits\BranchFilterTrait;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeasingPayment extends Model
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
        'receipt_no',
        'reference_no',
        'created_by',
        'updated_by',
        'deleted_by',
        'status_ip',
        'created_ip',
        'updated_ip',
        'cash_register_id',
    ];
    protected $table = 'leasing_payments';

    public function facility(): BelongsTo
    {
        return $this->belongsTo(LeasingFacilityDetail::class, 'facility_id',);
    }

    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
