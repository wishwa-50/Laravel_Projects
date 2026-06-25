<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class NIC implements Rule
{
    public function passes($attribute, $value)
    {
        return preg_match('/^\d{9}[VvXx]?$|^\d{12}$/', $value);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The :attribute must be a valid NIC, containing exactly 9 digits followed by an optional "V", "v", "X", or "x".';
    }
}
