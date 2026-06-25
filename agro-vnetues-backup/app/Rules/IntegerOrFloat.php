<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class IntegerOrFloat implements Rule
{
    public function passes($attribute, $value)
    {
        return is_numeric($value) || preg_match('/^\d+(\.\d+)?$/', $value);
    }

    public function message()
    {
        return 'This : Field must be an integer or a float.';
    }
}
