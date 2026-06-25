<?php

namespace Modules\GroupLoan\app\Rules;

use Illuminate\Contracts\Validation\Rule;

class MatchTotalAmounts implements Rule
{
    public function __construct()
    {
        // Initialization if needed
    }
    public function passes($attribute, $value)
    {
        $total_selected_amount = request()->input('total_selected_amount');
        return $value == $total_selected_amount;
    }
    public function message()
    {
        return 'The total entered cashier amount must match the total selected amount.';

    }
}

