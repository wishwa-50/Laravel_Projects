<?php

namespace Modules\BusinessLoan\app\Traits;

use Illuminate\Support\Facades\DB;
use Modules\BusinessLoan\app\Models\BusinessLoanDayEnd;
use Modules\BusinessLoan\app\Models\BusinessLoanPaymentTransactionSummery;

trait BusinessLoanCompulsorySavings
{


    public function BusinessLoanCompulsorySavings($facility_data)
    {
        try {
            $compulsory_saving = 0;
            if ($facility_data) {
                if ($facility_data->with('products.savings')->first()) {
                    $data = $facility_data->with('products.savings')->first();
                    $compulsory_saving = $data->products->savings[0]->amount ?? 0;
                }
            }
            return  $compulsory_saving;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
