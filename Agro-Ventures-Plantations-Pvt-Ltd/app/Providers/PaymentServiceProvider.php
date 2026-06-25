<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Modules\Admin\app\Models\CashRegister;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityCharge;
use Modules\BusinessLoan\app\Models\BusinessLoanPayment;
use Modules\GroupLoan\app\Models\GroupLoanCharges;
use Modules\GroupLoan\app\Models\GroupLoanPayment;
use Modules\Leasings\app\Models\LeasingFacilityCharge;
use Modules\Leasings\app\Models\LeasingPayment;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityCharge;
use Modules\PersonalLoan\app\Models\PersonalLoanPayment;

class PaymentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerPaymentEvent(GroupLoanPayment::class);
        $this->registerPaymentEvent(BusinessLoanPayment::class);
        $this->registerPaymentEvent(LeasingPayment::class);
        $this->registerPaymentEvent(PersonalLoanPayment::class);
        $this->registerPaymentEvent(GroupLoanCharges::class);
        $this->registerPaymentEvent(BusinessLoanFacilityCharge::class);
        $this->registerPaymentEvent(PersonalLoanFacilityCharge::class);
        $this->registerPaymentEvent(LeasingFacilityCharge::class);
    }
    private function registerPaymentEvent($model)
    {
        $model::created(function ($payment) {
            if ($payment->payment_type === 'cheque') {
               
                if ($payment->cash_register_id) {
                    $cash_registerr_id = CashRegister::find($payment->cash_register_id);
                }
                DB::table('payment_collection_cheques')->insert([
                    'branch_id' => auth()->user()->branch_id,
                    'facility_id' => $payment->facility_id,
                    'payment_id' => $payment->id,
                    'bank_id' => $payment->bank_id,
                    'model_type' => get_class($payment),
                    'cheque_no' => $payment->cheque_no,
                    'amount' => $payment->paid_amount ?? $payment->charge_amount,
                    'cheque_date' => $payment->cheque_date,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'cash_register_id' => $payment->cash_register_id,
                    'cashier_id' => $cash_registerr_id ? $cash_registerr_id->cashier_id : null,
                ]);
            }
        });
    }
}
