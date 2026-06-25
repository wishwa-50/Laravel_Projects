<?php

namespace Modules\Admin\app\Models;

use App\Models\Traits\UserActivityLogger;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Admin\Database\factories\PaymentCollectionChequeFactory;

class PaymentCollectionCheque extends Model
{
    use UserActivityLogger, HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'model_type',
        'facility_id',
        'payment_id',
        'bank_id',
        'cheque_no',
        'cheque_date',
        'amount',
        'status',
        'branch_id',
        'cash_register_id',
        'cashier_id',
    ];
    protected $table = 'payment_collection_cheques';


    /**
     * Get the user that owns the PaymentCollectionCheque
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class, 'bank_id', 'id');
    }
    /**
     * Get the user that owns the PaymentCollectionCheque
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }
    public function getTodayChequeTotal($cashier_id)
    {
        $startDate = Carbon::parse(now()->format('Y-m-d'))->startOfDay();
        $endDate = Carbon::parse(now()->format('Y-m-d'))->endOfDay();
        $totalChequeAmount = PaymentCollectionCheque::where('status', '0')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('cashier_id', $cashier_id)
            ->sum('amount');
        return $totalChequeAmount;
    }
}
