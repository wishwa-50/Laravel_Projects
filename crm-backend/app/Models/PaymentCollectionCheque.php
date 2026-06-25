<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class PaymentCollectionCheque extends Model
{
    protected $fillable = [
        'payment_id',
        'bank_id',
        'cheque_number',
        'cheque_date',
        'amount',
        'cash_register_id',
        'status',
    ];

    //relations
    public function payment()
    {
        return $this->belongsTo(ProposalChargeHistory::class, 'payment_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    //methods
    public function getTodayChequeTotal($cash_register_id)
    {
        $startDate = Carbon::parse(now()->format('Y-m-d'))->startOfDay();
        $endDate = Carbon::parse(now()->format('Y-m-d'))->endOfDay();
        $totalChequeAmount = $this::whereBetween('created_at', [$startDate, $endDate])
            ->where('cash_register_id', $cash_register_id)
            ->sum('amount');
        return $totalChequeAmount;
    }
}
