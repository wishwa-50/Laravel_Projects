<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Modules\Customer\app\Models\Customer;

class ValidCustomerCode implements Rule
{
    public function passes($attribute, $value)
    {
        return Customer::where('code', $value)->exists();
    }

    public function message()
    {
        return 'The selected : Customer code is invalid.';
    }
}

