<?php

namespace Modules\Finance\app\Models;
use App\Models\Traits\UserActivityLogger;
use Database\factories\FinancePettyCashReimbursementDetailFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Finance\app\Traits\Auditable;

class FinancePettyCashReimbursementDetail extends Model
{
    use UserActivityLogger, HasFactory, Auditable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'reimburse_header_id',
        'petty_cash_id',
        'voucher_no',
        'amount',
    ];

    public function reimburse_header()
    {
        return $this->belongsTo(FinancePettyCashReimbursementHeader::class, 'reimburse_header_id');
    }

    public function petty_cash()
    {
        return $this->belongsTo(FinancePettyCashHeader::class, 'petty_cash_id');
    }
}
