<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class CommonRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        //
    }

    public static function commonMessages(array $fields): array
    {
        $messages = [];

        foreach ($fields as $field) {
            $fieldDisplay = Str::replace('_', ' ', $field);
            $fieldDisplay = Str::replace(' id', '', $fieldDisplay);

            $messages["{$field}.required"] = "The {$fieldDisplay} field is required.";
            $messages["{$field}.string"] = "The {$fieldDisplay} must be a valid string.";
            $messages["{$field}.max"] = "The {$fieldDisplay} may not be greater than :max characters.";
            $messages["{$field}.min"] = "The {$fieldDisplay} must be at least :min characters.";
            $messages["{$field}.date"] = "The {$fieldDisplay} is not a valid date.";
            $messages["{$field}.email"] = "The {$fieldDisplay} must be a valid email address.";
            $messages["{$field}.exists"] = "The selected {$fieldDisplay} does not exist.";
            $messages["{$field}.not_in"] = "The selected {$fieldDisplay} is invalid.";
            $messages["{$field}.regex"] = "The {$fieldDisplay} format is invalid.";
        }

        return $messages;
    }
}
