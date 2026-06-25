<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class ProposalChargeHistory extends Model
{
    protected $fillable = [
        'charge_id',
        'amount_paid',
        'payment_date',
        'payment_method',
        'bank_id',
        'cheque_number',
        'cheque_date',
        'installment_number',
        'status',
        'remarks',
        'cash_register_id',
        'user_id',
    ];

    //relations
    public function proposal_charge()
    {
        return $this->belongsTo(ProposalHasCharges::class, 'charge_id');
    }

    public function cash_register()
    {
        return $this->belongsTo(CashRegister::class, 'cash_register_id');
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }
    public function cheque_details()
    {
        return $this->hasOne(PaymentCollectionCheque::class, 'payment_id');
    }

    //methods
    public function payment_type()
    {
        return ProposalHasCharges::find($this->charge_id)?->payment_type;
    }

    public function getTodayChequeTotal($cashier_id)
    {
        $startDate = Carbon::parse(now()->format('Y-m-d'))->startOfDay();
        $endDate = Carbon::parse(now()->format('Y-m-d'))->endOfDay();
        $totalChequeAmount = $this::where('payment_method', 'cheque')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('cash_register_id', $cashier_id)
            ->sum('amount_paid');
        return $totalChequeAmount;
    }
}
