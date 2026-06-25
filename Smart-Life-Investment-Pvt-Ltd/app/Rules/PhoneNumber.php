<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class PhoneNumber implements Rule
{
    public function passes($attribute, $value)
    {
        return preg_match('/^\+?\d{10,10}$/', $value);
    }

    public function message()
    {
        return 'The :attribute must be a valid phone number containing only numbers (0-9) and may start with "+", with a length between 10 and 15 characters.';
    }
}
