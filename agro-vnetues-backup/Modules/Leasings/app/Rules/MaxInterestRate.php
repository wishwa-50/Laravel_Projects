<?php

namespace Modules\Leasings\app\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;


use Illuminate\Contracts\Validation\Rule;
use Modules\Leasings\app\Models\LeasingProductHasPeriod;

class MaxInterestRate implements Rule
{
    protected $productId;
    protected $periodId;
    protected $maxInterestRate;

    public function __construct($productId, $periodId)
    {
        $this->productId = $productId;
        $this->periodId = $periodId;
    }

    public function passes($attribute, $value)
    {
        $productPeriod = LeasingProductHasPeriod::with('period_data')
            ->where('product_id', $this->productId)
            ->where('period_id', $this->periodId)
            ->first();

        if ($productPeriod) {
            $this->maxInterestRate = $productPeriod->interest_rate;
            return $value <= $this->maxInterestRate;
        }

        return false;
    }

    public function message()
    {
        return 'The :attribute must not be greater than the maximum allowed interest rate of ' . $this->maxInterestRate . '%.';
    }
}
