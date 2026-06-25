<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Base64Image implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  string $attribute
     * @param  mixed $value
     * @param  Closure(string): \Illuminate\Translation\PotentiallyTranslatedString $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match('/^data:image\/(jpg|jpeg|png);base64,/', $value)) {
            $fail("The $attribute must be a valid image of type jpg, jpeg, or png.");
            return;
        }

        $base64Data = preg_replace('/^data:image\/\w+;base64,/', '', $value);

        if (base64_decode($base64Data, true) === false) {
            $fail("The $attribute contains an invalid Base64 encoding.");
            return;
        }
    }
}

