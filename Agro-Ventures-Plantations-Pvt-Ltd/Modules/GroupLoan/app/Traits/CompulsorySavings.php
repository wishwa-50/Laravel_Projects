<?php

namespace Modules\GroupLoan\app\Traits;

use Illuminate\Support\Facades\DB;
use Modules\GroupLoan\app\Models\GroupLoanDayEnd;
use Modules\GroupLoan\app\Models\PaymentTransactionSummery;

trait CompulsorySavings
{


    public function compulsorySavings($facility_data)
    {
        try {
            $compulsory_saving = 0;
            if ($facility_data) {
                if ($facility_data->with('products.savings')->first()) {
                    $data = $facility_data->with('products.savings')->first();
                    $compulsory_saving = $data->products->savings[0]->amount ?? 0;
                }
            }
            return  round($compulsory_saving,2,PHP_ROUND_HALF_UP);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
