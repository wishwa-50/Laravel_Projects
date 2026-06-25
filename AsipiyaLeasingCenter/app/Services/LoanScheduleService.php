<?php

namespace App\Services;

use App\Models\Product;
use Carbon\Carbon;

class LoanScheduleService
{
    /**
     * Generate the loan installment schedule.
     *
     * @param float $loanAmount
     * @param float $interestRate
     * @param float $loanPeriod Months
     * @param int $collectionPeriod Installment count
     * @param string|null $startDateStr
     * @param int $productId
     * @param int|null $productItemId
     * @return array
     */
    public function generate(
        float $loanAmount,
        float $interestRate,
        float $loanPeriod,
        int $collectionPeriod,
        ?string $startDateStr,
        int $productId,
        ?int $productItemId = null
    ): array {
        $product = Product::find($productId);

        if (!$product) {
            return []; // Or throw exception
        }

        // Interest Normalization
        $unitDays = [
            'days' => 1,
            'per_day' => 1,
            'per_days' => 1,
            'weeks' => 7.5,
            'per_week' => 7.5,
            'months' => 30,
            'per_month' => 30,
            'per_months' => 30,
            'year' => 360,
            'per_year' => 360,
        ];

        $loanUnitDays = $unitDays[$product->loan_period_type ?? 'months'] ?? 30;
        $interestUnitDays = $unitDays[$product->interest_period_type ?? 'per_month'] ?? 30;

        $totalInterestRate = $interestRate * ($loanUnitDays / $interestUnitDays);

        $isReducing = ($product->interest_method === 'Reducing Balance' || $product->interest_method === 'reducing_balance');
        $outstandingBalance = $loanAmount;
        $periodicRate = 0;
        $emi = 0;

        if ($isReducing) {
            if ($collectionPeriod > 0) {
                $periodicRate = ($totalInterestRate * $loanPeriod) / (100 * $collectionPeriod);
                if ($periodicRate > 0) {
                    $emi = ($loanAmount * $periodicRate * pow(1 + $periodicRate, $collectionPeriod)) / (pow(1 + $periodicRate, $collectionPeriod) - 1);
                } else {
                    $emi = $loanAmount / $collectionPeriod;
                }
            }
            $totalInterest = ($emi * $collectionPeriod) - $loanAmount;
        } else {
            // Flat Rate logic
            $totalInterest = $loanAmount * ($totalInterestRate / 100) * $loanPeriod;
        }

        if ($collectionPeriod <= 0) {
            return [];
        }

        $totalPayable = $loanAmount + $totalInterest;

        // Per Installment Allocations (Standard for Flat)
        if (!$isReducing) {
            $capitalPerMainInst = $loanAmount / $collectionPeriod;
            $interestPerMainInst = $totalInterest / $collectionPeriod;
        }

        // Savings Calculation
        $savingPerInstallment = 0;
        $totalSavingsForLoan = 0;
        $savingCollectionType = $product->saving_collection_type;

        if (
            $product->saving_account_status === 'active' &&
            ($savingCollectionType === 'deduct_from_installment' || $savingCollectionType === 'as_first_installment')
        ) {

            $savingVal = (float)$product->saving_amount;
            $isPercentage = ($product->saving_amount_type === 'percentage');

            if ($productItemId) {
                $item = $product->product_has_items->where('id', $productItemId)->first();
                if ($item) {
                    $savingVal = (float)$item->saving_amount;
                }
            }

            if ($isPercentage) {
                $baseSaving = $loanAmount * ($savingVal / 100);
            } else {
                $baseSaving = $savingVal;
            }

            if ($savingCollectionType === 'as_first_installment') {
                $totalSavingsForLoan = $baseSaving * $collectionPeriod;
                $savingPerInstallment = 0;
            } else {
                $savingPerInstallment = $baseSaving;
            }
        }

        // Charges
        $perInstCharges = 0;
        $firstInstCharges = 0;
        if ($product->additional_charges) {
            foreach ($product->additional_charges as $charge) {
                $deductionType = strtolower($charge->deduction_type);

                $amount = 0;
                if (strtolower($charge->value_type) === 'percentage') {
                    $amount = $loanAmount * ((float)$charge->value / 100);
                } else {
                    $amount = (float)$charge->value;
                }

                if (str_contains($deductionType, 'first') && str_contains($deductionType, 'installment')) {
                    $firstInstCharges += $amount;
                } elseif (str_contains($deductionType, 'installment')) {
                    $perInstCharges += $amount;
                }
            }
        }

        // Determine if there should be an additional Setup Row (0 Capital/Interest)
        $isSetupInstallment = ($savingCollectionType === 'as_first_installment' || $firstInstCharges > 0);
        $totalInstallmentCount = $isSetupInstallment ? ($collectionPeriod + 1) : $collectionPeriod;

        // Capital and interest are always spread over the requested collectionPeriod
        $capitalPerMainInst = $loanAmount / $collectionPeriod;
        $interestPerMainInst = $totalInterest / $collectionPeriod;

        $schedule = [];
        $currentDate = $startDateStr ? Carbon::parse($startDateStr) : Carbon::now();
        $pType = strtolower($product->collection_period_type);

        for ($i = 1; $i <= $totalInstallmentCount; $i++) {
            if ($i > 1) {
                switch ($pType) {
                    case 'daily':
                        $currentDate->addDay();
                        break;
                    case 'weekly':
                    case 'by_weekly':
                        $currentDate->addWeek();
                        break;
                    case 'monthly':
                    case 'first_of_month':
                    case 'end_of_month':
                    case 'last_of_month':
                    case 'on_selected_date':
                        $currentDate->addMonth();
                        break;
                    default:
                        if (str_contains($pType, 'week')) {
                            $currentDate->addWeek();
                        } elseif (str_contains($pType, 'month')) {
                            $currentDate->addMonth();
                        } elseif (str_contains($pType, 'day')) {
                            $currentDate->addDay();
                        } else {
                            $currentDate->addWeek();
                        }
                        break;
                }
            }

            // Determine specific amounts for this installment
            $currentSaving = ($i === 1 && $savingCollectionType === 'as_first_installment')
                ? $totalSavingsForLoan
                : $savingPerInstallment;

            $currentCharges = ($i === 1)
                ? ($perInstCharges + $firstInstCharges)
                : $perInstCharges;

            // Resolve Capital & Interest
            if ($isSetupInstallment && $i === 1) {
                $currentCapital = 0;
                $currentInterest = 0;
            } else {
                if ($isReducing) {
                    $currentInterest = $outstandingBalance * $periodicRate;
                    $currentCapital = $emi - $currentInterest;

                    // Accuracy adjustment for the last installment
                    if ($i === $totalInstallmentCount) {
                        $currentCapital = $outstandingBalance;
                    }
                    $outstandingBalance -= $currentCapital;
                } else {
                    $currentCapital = $capitalPerMainInst;
                    $currentInterest = $interestPerMainInst;
                }
            }

            $totalDue = $currentCapital + $currentInterest + $currentSaving + $currentCharges;

            $schedule[] = [
                'no' => $i,
                'due_date' => $currentDate->format('Y-m-d'),
                'collection_date' => $currentDate->format('Y-m-d'),
                'capital' => number_format($currentCapital, 2, '.', ''),
                'interest' => number_format($currentInterest, 2, '.', ''),
                'saving' => number_format($currentSaving, 2, '.', ''),
                'charges' => number_format($currentCharges, 2, '.', ''),
                'total_due' => number_format($totalDue, 2, '.', '')
            ];
        }

        return $schedule;
    }
}
