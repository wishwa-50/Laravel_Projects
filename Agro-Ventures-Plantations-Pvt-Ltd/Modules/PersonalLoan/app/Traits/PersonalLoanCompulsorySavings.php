<?php

namespace Modules\PersonalLoan\app\Traits;

use Illuminate\Support\Facades\DB;
use Modules\PersonalLoan\app\Models\PersonalLoanDayEnd;
use Modules\PersonalLoan\app\Models\PersonalLoanPaymentTransactionSummery;

trait PersonalLoanCompulsorySavings
{
    public function PersonalLoanCompulsorySavings($facility_data, $paidAmount, $transaction_summery)
    {
        try {
            $compulsory_saving = 0;
            $transaction_summery_balance = 0;
            $transaction_balance = 0;

            // if ($facility_data) {
            //     if ($facility_data->with('products.savings')->first()) {
            //         $data = $facility_data->with('products.savings')->first();
            //         $compulsory_saving = $data->products->savings[0]->amount ?? 0;
            //     }
            // }
                $input = [
                    'facility_code' => $facility_data->facility_code,
                    'amount' => $compulsory_saving,
                    'debit' => $compulsory_saving,
                    'balance' => $transaction_summery ? $transaction_summery->balance + $compulsory_saving : 0 + $compulsory_saving,
                    'compulsory_saving' => $compulsory_saving,
                    'date' => now(),
                    'installment_status' => 'pending',
                    'transaction_category' => 'compulsory_saving',
                    'compulsory_saving_balance' => $transaction_summery ? $transaction_summery->compulsory_saving_balance + $compulsory_saving : 0 + $compulsory_saving,
                    'default_balance' => ($transaction_summery ? $transaction_summery->default_balance ?? 0 : 0),
                    'interest_balance' => ($transaction_summery ? $transaction_summery->interest_balance ?? 0 : 0),
                    'capital_balance' => ($transaction_summery ? $transaction_summery->capital_balance ?? 0 : 0),
                    'facility_id' => $facility_data->id,
                    'created_by' => auth()->user()->id ?? 1,
                ];

                if ($paidAmount > $compulsory_saving) {
                    $transaction_balance = $paidAmount - $compulsory_saving;
                }

            if ($compulsory_saving) {
                $transaction = PersonalLoanPaymentTransactionSummery::create($input);
                return [
                    'compulsory_saving' => $compulsory_saving,
                    'transaction_balance' => $transaction_balance ?? 0,
                    'latest_balance' => $transaction ? $transaction->balance : $transaction_summery_balance,
                    'compulsory_saving_balance' => $transaction->compulsory_saving_balance ?? 0,
                    'default_balance' => $transaction->default_balance ?? 0,
                    'interest_balance' => $transaction->interest_balance ?? 0,
                    'capital_balance' => $transaction->capital_balance ?? 0,
                ];
            }
                return [
                    'compulsory_saving' => 0,
                    'transaction_balance' => $transaction_balance ?? 0,
                    'latest_balance' => $input['balance'] ?? 0,
                    'compulsory_saving_balance' => $input['compulsory_saving_balance'] ?? 0,
                    'default_balance' => $input['default_balance'] ?? 0,
                    'interest_balance' => $input['interest_balance'] ?? 0,
                    'capital_balance' => $input['capital_balance'] ?? 0,
                ];
        } catch (\Throwable $th) {

            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function compulsorySavingsAmount($facility_data)
    {
        try {
            $compulsory_saving = 0;
            // if ($facility_data) {
            //     if ($facility_data->with('products.savings')->first()) {
            //         $data = $facility_data->with('products.savings')->first();
            //         $compulsory_saving = $data->products->savings[0]->amount ?? 0;
            //     }
            // }
            return $compulsory_saving;
        } catch (\Throwable $th) {
            $dayEndData['status'] = 'faild';
            $dayEndData['date'] = now();
            $dayEndData['error_message'] = $th->getMessage();
            PersonalLoanDayEnd::create($dayEndData);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
