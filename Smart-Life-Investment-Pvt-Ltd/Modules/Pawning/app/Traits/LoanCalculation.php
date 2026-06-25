<?php

namespace Modules\Pawning\app\Traits;

use Carbon\Carbon;
use Modules\Pawning\app\Models\PawningLoanTransaction;

trait LoanCalculation
// {
//     public function setEarlySettlementFee($loanDta)
//     {
//         try {
//         $dayCount = $loanDta->day_count_early;
//         $loan_amount = $loanDta->loan_amount;
//         $early_settlement_fee = 0;
//         $months=0;
//         $days=0;

//         foreach ($loanDta->product->periods as $periods) {
//             if ($periods->period_id == $loanDta->period) {
//                 $months=$periods->period_name->month;
//             }
//         }
//         $days=$months*30;
//         if ($days > $dayCount) {
//             foreach ($loanDta->product->early_settlements as $dta) {
//                 if ($dta->lower_range <= $loan_amount &&  $loan_amount <= $dta->upper_range) {
//                     $early_settlement_fee = $dta->early_settlement_fee;
//                 }
//             }
//         }
//         $transactions_early_total=PawningLoanTransaction::where('loan_id',$loanDta->id)->sum('early_settlement_fee');
//         $early_settlement_fee=$early_settlement_fee-$transactions_early_total;
//         return $early_settlement_fee;
//         } catch (\Throwable $th) {
//           dd($th);
//         }
//     }

//     public function InterestAmount($loanDta)
//     {
//         try {
//             $dayCount = $loanDta->day_count;
//             $day_count_early=$loanDta->day_count_early;
//             $rate = 0;
//             $loan_amount = $loanDta->loan_amount;
//             $total_interest_amount = 0;
//             $net_intrest=0;
//             $transactions_interest_total=0;
//             if(count($loanDta->product->rates) > 0){
//                 if ($loanDta->product->rates[0]->days_to > $day_count_early) {
//                     $rate = $loanDta->product->rates[0]->rate;
//                     $interest_amount = ($loan_amount * $rate) / 100;
//                     $total_days_rate = $interest_amount * $loanDta->product->rates[0]->days_to / 30;
//                     $total_interest_amount = $total_days_rate;
//                 }else{
//                     $rate = $loanDta->product->rates[0]->rate;
//                     $interest_amount = ($loan_amount * $rate) / 100;
//                     //first 10 days rate
//                     $total_days_rate = $interest_amount * $loanDta->product->rates[0]->days_to / 30;
//                     $total_interest_amount = $total_days_rate;

//                     $total_days=$dayCount-$loanDta->product->rates[0]->days_to;
//                     $net_intrest=($loanDta->capital_balance_amount*$loanDta->interest_amount/100)/30 * $total_days;

//                 }
//             }
//             $transactions_interest_total=PawningLoanTransaction::where('loan_id',$loanDta->id)->sum('interest_amount');
//             $total_interest_amount=$total_interest_amount + $net_intrest - $transactions_interest_total;

//             return $total_interest_amount;
//         } catch (\Throwable $th) {
//             dd($th);
//         }
//     }
//     public function current_amount($loan_amount, $early_settlement_fee, $interest_amount,$id)
//     {
//         $current_amount = $loan_amount + $early_settlement_fee + $interest_amount;
//         $transactions_capital_total=PawningLoanTransaction::where('loan_id',$id)->sum('capital_amount');
//         $current_amount=$current_amount-$transactions_capital_total;
//         return $current_amount;
//     }
//     public function over_due_amount($loanDta)
//     {
//        try {
//         $dayCount = $loanDta->day_count;
//         $od_rate = 0;
//         $od_amount = 0;
//         $months=0;
//         $days=0;
//         foreach ($loanDta->product->periods as $periods) {
//             if ($periods->period_id == $loanDta->period) {
//                 $months=$periods->period_name->period;
//             }
//         }
//         $days=$months*30;
//         if ($dayCount > $days) {
//             foreach ($loanDta->product->periods as $periods) {
//                 if ($periods->advance_amount == $loanDta->loan_amount) {
//                     $od_rate = $periods->over_due_rate;
//                 }
//             }
//             foreach ($loanDta->product->periods as $periods) {
//                 if ($periods->period_id == $loanDta->period) {
//                     $od_rate = $periods->over_due_rate;
//                 }
//             }
//             $dates = $dayCount - $days;
//             $od_amount = ($loanDta->capital_balance_amount * $od_rate / 100) * $dates / $days;
//         }
//         $transactions_od_total=PawningLoanTransaction::where('loan_id',$loanDta->id)->sum('od_amount');
//         $total =$od_amount-$transactions_od_total;
//         return $total;
//        } catch (\Throwable $th) {
//         dd($th);
//        }
//     }
// }
{
    public function setEarlySettlementFee($loanDta)
    {
        try {
            $dayCount = $loanDta->day_count_early;
            $loan_amount = $loanDta->loan_amount;
            $early_settlement_fee = 0;
            $months = 0;
            $days = 0;

            foreach ($loanDta->product->periods as $periods) {
                if ($periods->period_id == $loanDta->period) {
                    $months = $periods->period_name->month;
                }
            }
            $days = $months * 30;
            if ($days > $dayCount) {
                foreach ($loanDta->product->early_settlements as $dta) {
                    if ($dta->lower_range <= $loan_amount &&  $loan_amount <= $dta->upper_range) {
                        $early_settlement_fee = $dta->early_settlement_fee;
                    }
                }
            }
            $transactions_early_total = PawningLoanTransaction::where('loan_id', $loanDta->id)->sum('early_settlement_fee');
            $early_settlement_fee = $early_settlement_fee - $transactions_early_total;
            return $early_settlement_fee;
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function InterestAmount($loanDta)
    {
        try {
            $dayCount = $loanDta->day_count;
            $day_count_early = $loanDta->day_count_early;
            $rate = 0;
            $loan_amount = $loanDta->loan_amount;
            $total_interest_amount = 0;
            $net_intrest = 0;
            $transactions_interest_total = 0;
            $loan_interest_amount = 0;
            if (count($loanDta->product->rates) > 0) {
                if ($loanDta->product->rates[0]->days_to > $day_count_early) {
                    $rate = $loanDta->product->rates[0]->rate;
                    $interest_amount = ($loan_amount * $rate) / 100;
                    // $total_days_rate = $interest_amount * $loanDta->product->rates[0]->days_to / 30;
                    $total_interest_amount =  $interest_amount;
                } else {
                    $rate = $loanDta->product->rates[0]->rate;
                    $interest_amount = ($loan_amount * $rate) / 100;
                    //first 10 days rate
                    // $total_days_rate = $interest_amount * $loanDta->product->rates[0]->days_to / 30;
                    $total_interest_amount =  $interest_amount;

                    $total_days = $dayCount - $loanDta->product->rates[0]->days_to;
                    foreach ($loanDta->product->periods as $period) {
                        if ($period->period_id == $loanDta->period) {
                            $loan_interest_amount = $period->interest_rate;
                        }
                    }
                    $net_intrest = ($loanDta->capital_balance_amount * $loan_interest_amount / 100) / 30 * $total_days;
                }
            }
            $transactions_interest_total = PawningLoanTransaction::where('loan_id', $loanDta->id)->sum('interest_amount');
            $total_interest_amount = $total_interest_amount + $net_intrest - $transactions_interest_total;

            if ($total_interest_amount > 0) {
                return $total_interest_amount;
            } else {
                return 0;
            }
        } catch (\Throwable $th) {
            dd($th);
        }
    }
    public function current_amount($loan_amount, $early_settlement_fee, $interest_amount, $id)
    {
        $current_amount = $loan_amount + $early_settlement_fee + $interest_amount;
        $transactions_capital_total = PawningLoanTransaction::where('loan_id', $id)->sum('capital_amount');
        $current_amount = $current_amount - $transactions_capital_total;
        return $current_amount;
    }
    public function over_due_amount($loanDta)
    {
        try {
            $dayCount = $loanDta->day_count;
            $od_rate = 0;
            $od_amount = 0;
            $months = 0;
            $days = 0;
            foreach ($loanDta->product->periods as $periods) {
                if ($periods->period_id == $loanDta->period) {
                    $months = $periods->period_name->month;
                }
            }
            $days = $months * 30;
            if ($dayCount > $days) {
                foreach ($loanDta->product->periods as $periods) {
                    if ($periods->advance_amount == $loanDta->loan_amount) {
                        $od_rate = $periods->over_due_rate;
                    }
                }
                foreach ($loanDta->product->periods as $periods) {
                    if ($periods->period_id == $loanDta->period) {
                        $od_rate = $periods->over_due_rate;
                    }
                }
                if ($days != 0) {
                $dates = $dayCount - $days;
                $od_amount = ($loanDta->capital_balance_amount * $od_rate / 100) * $dates / $days;
                }else{
                    $od_amount = 0;
                }
            }
            $transactions_od_total = PawningLoanTransaction::where('loan_id', $loanDta->id)->sum('od_amount');
            $total = $od_amount - $transactions_od_total;
            return $total;
        } catch (\Throwable $th) {
            dd($th);
        }
    }
    public function pawning_loan_charges($id)
    {
        try {
            // $latter_charges = PawningCharges::where('loan_id', $id)
            //     ->where('chatge_type', 1)
            //     ->sum('amount');
            // $other_charges = PawningCharges::where('loan_id', $id)
            //     ->where('chatge_type', 2)
            //     ->sum('amount');
            $latter_charges=0;
            $other_charges=0;
            // $payment_latter_charge = PawningLoanTransaction::where('loan_id', $id)->sum('latter_charge');
            // $payment_other_charges = PawningLoanTransaction::where('loan_id', $id)->sum('other_charge');
            $payment_latter_charge = 0;
            $payment_other_charges = 0;
            $total_other_charges = $other_charges - $payment_other_charges;
            $data = [
                'latter_charges' => $total_latter_charge ?? 0,
                'other_charges' => $total_other_charges ?? 0,
                'total_charges' => ($total_latter_charge ?? 0) + ($total_other_charges ?? 0)
            ];
            return $data;
        } catch (\Throwable $th) {
            dd($th);
        }
    }
}
