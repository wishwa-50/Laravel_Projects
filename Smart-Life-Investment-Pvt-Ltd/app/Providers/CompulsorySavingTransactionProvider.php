<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Admin\app\Models\CompulsorySaving;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;

class CompulsorySavingTransactionProvider extends ServiceProvider
{

    public function boot()
    {

        PaymentTransactionSummery::created(function ($paymentTransaction) {
            if (in_array($paymentTransaction->payment_type,['cash', 'cheque', 'transfer'])) {
                $compulsorySavingAmount = $paymentTransaction->compulsory_saving;
                $customer=GroupLoanFacilityDetail::with('customer')->find($paymentTransaction->facility_id);
                $balance= CompulsorySaving::where('customer_id',$customer->customer->id)->sum('balance');
                if($compulsorySavingAmount > 0){
                    CompulsorySaving::create([
                        'date' => now(),
                        'type' => 'CR',
                        'transaction_id' => $paymentTransaction->id,
                        'customer_id'=> $customer->customer->id,
                        'facility_id' => $paymentTransaction->facility_id,
                        'amount' => $compulsorySavingAmount,
                        'balance' => $balance + $compulsorySavingAmount,
                    ]);
                }
            }
        });
    }
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        //
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
