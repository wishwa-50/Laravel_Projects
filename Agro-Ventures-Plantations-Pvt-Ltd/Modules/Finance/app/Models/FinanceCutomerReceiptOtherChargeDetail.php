<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinanceCutomerReceiptOtherChargeDetail extends Model
{
    use UserActivityLogger, HasFactory, SoftDeletes, Auditable;

    protected $table = 'finance_cutomer_receipt_other_charge_details';

    protected $fillable = [
        'receipt_id',
        'other_charge_id',
        'amount',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function receipt()
    {
        return $this->belongsTo(FinanceCustomerReceipt::class, 'receipt_id');
    }

    public function otherCharge()
    {
        return $this->belongsTo(FinanceOtherCharge::class, 'other_charge_id');
    }
}
