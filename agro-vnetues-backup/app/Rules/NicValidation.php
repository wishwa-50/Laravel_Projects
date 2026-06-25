<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class NicValidation implements Rule
{
    public function passes($attribute, $value)
    {
        return preg_match('/^([0-9]{9}[vVxX]|[0-9]{12})$/', $value);
    }

    public function message()
    {
        return 'The NIC number must be a valid old (871234567V or 871234567VX) or new (199012345678) format.';
    }
}
