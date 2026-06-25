<?php

namespace Modules\Pawning\app\Traits;

use Carbon\Carbon;
use Modules\Pawning\app\Models\PawningCharges;
use Modules\Pawning\app\Models\PawningLoanTransaction;

trait LoanCalculation{
      public function setEarlySettlementFee($loanDta)
    {
        try {
            $dayCount = $loanDta->day_count_early;
            $loan_amount = $loanDta->loan_amount;
            $early_settlement_fee = 0;
            $months = $loanDta->period_value;
            $days = 0;

            // foreach ($loanDta->product->periods as $periods) {
            //     if ($periods->period_id == $loanDta->period) {
            //         $months = $periods->period_name->month;
            //     }
            // }
            $days = $months * 30;
            if ($days > $dayCount) {
                $lastRecord = null;
                foreach ($loanDta->product->early_settlements as $dta) {
                    if ($dta->lower_range <= $loan_amount && $loan_amount <= $dta->upper_range) {
                        $early_settlement_fee = $dta->early_settlement_fee;
                    } else {
                        $lastRecord = $loanDta->product->early_settlements->last();
                        $early_settlement_fee = $lastRecord->early_settlement_fee;
                    }
                }
            }
            $transactions_early_total = PawningLoanTransaction::where('loan_id', $loanDta->id)->sum('early_settlement_fee');
            $early_settlement_fee = $early_settlement_fee - $transactions_early_total;

            if ($early_settlement_fee > 0) {
                return $early_settlement_fee;
            } else {
                return 0;
            }
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function InterestAmount($loanDta)
    {
        try {
            $dayCount = $loanDta->day_count;
            $rate = $rate = $loanDta->product->rates[0]->rate ?? 0;
            $loan_amount = $loanDta->loan_amount;
            $net_intrest = 0;
            $transactions_interest_total = 0;
            $loan_interest_amount = $loanDta->interest_amount;
            $first_ten_days_intrest = 0;
            $interest_amount = 0;
            $actual_day_count = $loanDta->day_count_early;
            if ($actual_day_count == 0) {
                return 0;
            }
            if (count($loanDta->product->rates) > 0) {
                if ($loanDta->loan_amount == $loanDta->capital_balance_amount) {
                    if ($loanDta->product->rates[0]->days_to > $actual_day_count) {
                        $interest_amount = ($loan_amount * $rate) / 100;
                        $transactions_interest_total = PawningLoanTransaction::where('loan_id', $loanDta->id)
                            ->sum('interest_amount');
                        $first_ten_days_intrest = $interest_amount - $transactions_interest_total;
                        $net_intrest = $first_ten_days_intrest;
                    } else {
                        $transactions_interest_total = PawningLoanTransaction::where('loan_id', $loanDta->id)
                            ->sum('interest_amount');
                        $interest_amount = ($loan_amount * $rate) / 100;
                        // foreach ($loanDta->product->periods as $period) {
                        //     if ($period->period_id == $loanDta->period) {
                        //         $loan_interest_amount = $period->interest_rate;
                        //     }
                        // }
                        $first_ten_days_intrest = $interest_amount - $transactions_interest_total;
                        if ($first_ten_days_intrest > 0) {
                            $after_ten_days_cal_days = $actual_day_count - $loanDta->product->rates[0]->days_to;
                            $net_intrest = ($loanDta->capital_balance_amount * $loan_interest_amount / 100) / 30 * $after_ten_days_cal_days + $first_ten_days_intrest;
                        } else {
                            $transactions_interest_total = PawningLoanTransaction::where('loan_id', $loanDta->id)
                                ->sum('interest_amount');

                            $interest_amount = ($loan_amount * $rate) / 100;
                            // foreach ($loanDta->product->periods as $period) {
                            //     if ($period->period_id == $loanDta->period) {
                            //         $loan_interest_amount = $period->interest_rate;
                            //     }
                            // }
                            $net_intrest = (($loanDta->capital_balance_amount * $loan_interest_amount / 100) / 30 * ($actual_day_count - $loanDta->product->rates[0]->days_to)) + $interest_amount - $transactions_interest_total;
                        }
                    }
                } else {
                    // foreach ($loanDta->product->periods as $period) {
                    //     if ($period->period_id == $loanDta->period) {
                    //         $loan_interest_amount = $period->interest_rate;
                    //     }
                    // }
                    // $net_intrest = ($loanDta->capital_balance_amount * $loan_interest_amount / 100) / 30 * $dayCount + $remaining_intrest->remaining_intrest ?? 0;
                    // $net_intrest = $remaining_intrest->remaining_intrest;
                    $today = now()->format('Y-m-d');
                    $last_paymentdate = now()->subDays($dayCount)->format('Y-m-d');
                    if ($last_paymentdate) {
                        $paid_total_interest = PawningLoanTransaction::where('loan_id', $loanDta->id)
                            ->whereBetween('created_at', [
                                $last_paymentdate . ' 23:59:59', // Start of the day
                                $today . ' 23:59:59' // End of today
                            ])
                            ->sum('interest_amount');
                    } else {
                        $paid_total_interest = 0; // No transactions, no interest paid
                    }
                    $net_intrest = ($loanDta->capital_balance_amount * $loan_interest_amount / 100) / 30 * $dayCount - $paid_total_interest;
                }
                if ($net_intrest > 0) {
                    return $net_intrest;
                } else {
                    return 0;
                }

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
        if ($current_amount > 0) {
            return $current_amount;
        } else {
            return 0;
        }
    }
    public function over_due_amount($loanDta)
    {
        try {
            $dayCount = $loanDta->day_count;
            $od_rate = $loanDta->od_rate;
            $od_amount = 0;
            $months = $loanDta->period_value;
            $days = 0;
            $over_due=0;
            // foreach ($loanDta->product->periods as $periods) {
            //     if ($periods->period_id == $loanDta->period) {
            //         $months = $periods->period_name->month;
            //     }
            // }
            $days = $months * 30;
            if ($dayCount > $days) {
                // foreach ($loanDta->product->periods as $periods) {
                //     if ($periods->advance_amount == $loanDta->loan_amount) {
                //         $od_rate = $periods->over_due_rate;
                //     }
                // }
                // foreach ($loanDta->product->periods as $periods) {
                //     if ($periods->period_id == $loanDta->period) {
                //         $od_rate = $periods->over_due_rate;
                //     }
                // }
                $dates = $dayCount - $days;
                $od_amount = ($loanDta->capital_balance_amount * $od_rate / 100) * $dates / $days;
                $total_paid = PawningLoanTransaction::where('loan_id', $loanDta->id)
                    ->whereDate('created_date', '>=', $loanDta->loan_renewal_date)
                    ->sum('od_amount');
                if ($total_paid > 0) {
                    $over_due = $od_amount - $total_paid;
                } else {
                    $over_due = $od_amount;
                }
            }

            return $over_due;
        } catch (\Throwable $th) {
            dd($th);
        }
    }


    public function pawning_loan_charges($id)
    {
        try {
            $latter_charges = PawningCharges::where('loan_id', $id)
                ->where('chatge_type', 1)
                ->sum('amount');
            $other_charges = PawningCharges::where('loan_id', $id)
                ->where('chatge_type', 2)
                ->sum('amount');

            $payment_latter_charge = PawningLoanTransaction::where('loan_id', $id)->sum('latter_charge');
            $payment_other_charges = PawningLoanTransaction::where('loan_id', $id)->sum('other_charge');
            //  $payment_latter_charge=0;
            //  $payment_other_charges=0;
            $total_latter_charge = $latter_charges - $payment_latter_charge;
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

