<?php

namespace App\Traits;

use Carbon\Carbon;

trait ArrearsCalculations
{
    public function interestArrears($facility)
    {
        try {
            if ($facility->facility_status !== 'settled') {
                $totalInterest = $facility->total_paid_interest;

                $sum_of_interest = $facility->payment_transaction_summaries->where('payment_type', 'debit')
                    ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                    ->sum('interest');
                $interestArrears = $sum_of_interest - $totalInterest;
                return $interestArrears;
            }
            return 0;
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function capitalArrears($facility)
    {
        try {
            if ($facility->facility_status !== 'settled') {
                $totalPaidCapital = $facility->total_paid_capital;
                $sum_of_capital = $facility->payment_transaction_summaries->where('facility_code', $facility->facility_code)->where('payment_type', 'debit')
                    ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                    ->sum('capital');
                $capitalArrears = $sum_of_capital - $totalPaidCapital;
                // dd($sum_of_capital, $totalPaidCapital, $capitalArrears);
                return $capitalArrears;
            }
            return 0;
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function calculateArrearsStart($facility)
    {
        if ($facility) {
            if ($facility->facility_status !== 'settled') {
                $lastPayments = $facility->payment_transaction_summaries()
                    ->whereIn('transaction_category', [
                        'weekly_installment',
                        'by_weekly_installment',
                        'monthly_installment',
                        'daily_installment'
                    ])->where('installment_status', 'pending')
                    ->orderBy('date', 'asc')
                    ->first();
                if ($lastPayments) {
                    $daysDifference = Carbon::parse($lastPayments->date)->diffInDays(Carbon::now());
                    return $daysDifference;
                }
                return 0;
            }
        }
        return 0;
    }

    public function calculateFutureInterest($facility)
    {
        try {
            if ($facility->facility_status !== 'settled') {
                $sum_of_interest = $facility->payment_transaction_summaries->where('payment_type', 'debit')
                    ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                    ->sum('interest');
                $future_interest = ($facility->agreed_amount - $facility->facility_amount) - $sum_of_interest;
                return $future_interest ? $future_interest : 0;
            }
            return 0;
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function calculateFutureCapital($facility)
    {
        try {
            if ($facility->facility_status !== 'settled') {
                $sum_of_capital = $facility->payment_transaction_summaries->where('facility_code', $facility->facility_code)->where('payment_type', 'debit')
                    ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                    ->sum('capital');
                $future_capital = $facility->facility_amount - $sum_of_capital;
                // dd($future_capital);
                return $future_capital ? $future_capital : 0;
            }
            return 0;
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function calculateGrossOutstanding($facility)
    {
        try {
            if ($facility->facility_status !== 'settled') {
                $outstanding = (($this->calculateFutureCapital($facility) + $this->capitalArrears($facility)) + ($this->calculateFutureInterest($facility) + $this->interestArrears($facility)))- ($facility->over_payment);
                return $outstanding;
            }
            return 0;
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function calculatePortfolioCapital($facility)
    {
        try {
            if ($facility->facility_status !== 'settled') {
                $advanceAmount = $facility->over_payment;
                $portfolioCapital = ($this->calculateFutureCapital($facility) + $this->capitalArrears($facility)) - $advanceAmount;
                return $portfolioCapital;
            }
            return 0;
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }
    public function calculatePortfolioInterest($facility)
    {
        try {
            if ($facility->facility_status !== 'settled') {
                $portfolioInterest = ($this->calculatePortfolioCapital($facility) + $this->interestArrears($facility));
                return $portfolioInterest;
            }
            return 0;
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }
}
