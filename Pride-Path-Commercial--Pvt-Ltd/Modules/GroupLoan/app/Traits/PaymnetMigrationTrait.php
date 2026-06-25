<?php

namespace Modules\GroupLoan\app\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Modules\GroupLoan\app\Models\GroupLoanDayEnd;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Models\GroupLoanOverPayment;
use Modules\GroupLoan\app\Models\GroupLoanPayment;
use Modules\GroupLoan\app\Models\PaidCapitalInterest;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;

trait PaymnetMigrationTrait
{
    use AmortizationScheduleTrait, DefaultCalculationTrait, PaymnetCalaculation, FinanceGlTransactionTrait, GroupLoanRepaymnetTrait;
    function SyncPaymentMigration($data, $due_date, $i)
    {
        DB::beginTransaction();
        try {
            $facility_period = $data->period;
            $current_period = $i;
            $facility = GroupLoanFacilityDetail::find($data->id);
            $paymentQuery = GroupLoanPayment::where('facility_id', $data->id)
                ->where('status', 'confirm')
                ->where('sync_status', '0');
            if ($current_period == 1) {
                $paymentQuery->whereBetween('created_at', [$data->grunting_date, $due_date]);
                $paymentMigrations = $paymentQuery->get();
            } else {
                $paymentQuery->whereBetween('created_at', [$data->due_date, $due_date]);
                $paymentMigrations = $paymentQuery->get();
            }
            foreach ($paymentMigrations as $payment) {
                $this->group_loan_repayment($payment, $facility);
                $payment->update(['sync_status' => '1']);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }

    function calculate_late_payments($data)
    {
        DB::beginTransaction();
        try {
            $facility = GroupLoanFacilityDetail::find($data->id);
            $paymentQuery = GroupLoanPayment::where('facility_id', $data->id)
                ->where('status', 'confirm')
                ->where('sync_status', '0')
                ->get();
            foreach ($paymentQuery as $payment) {
                $this->group_loan_repayment($payment, $facility);
                $payment->update(['sync_status' => '1']);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }
}
