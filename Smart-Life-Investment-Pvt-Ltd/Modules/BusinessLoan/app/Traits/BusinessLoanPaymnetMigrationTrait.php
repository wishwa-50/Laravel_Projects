<?php

namespace Modules\BusinessLoan\app\Traits;


use Illuminate\Support\Facades\DB;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityDetails;
use Modules\BusinessLoan\app\Models\BusinessLoanPayment;
use Modules\BusinessLoan\app\Traits\BusinessLoanRepayment;
trait BusinessLoanPaymnetMigrationTrait
{
    use BusinessLoanRepayment;
    function BusinessLoanSyncPaymentMigration($data, $due_date, $i)
    {
        DB::beginTransaction();
        try {
            $facility_period = $data->period;
            $current_period = $i;
            $facility = BusinessLoanFacilityDetails::find($data->id);
            $paymentQuery = BusinessLoanPayment::where('facility_id', $data->id)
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
                $this->business_loan_repayment($payment, $facility);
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
            $facility = BusinessLoanFacilityDetails::find($data->id);
            $paymentQuery = BusinessLoanPayment::where('facility_id', $data->id)
                ->where('status', 'confirm')
                ->where('sync_status', '0')
                ->get();
            foreach ($paymentQuery as $payment) {
                $this->business_loan_repayment($payment, $facility);
                $payment->update(['sync_status' => '1']);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => 'server error ' . $th->getMessage(), 'status' => false], 500);
        }
    }
}
